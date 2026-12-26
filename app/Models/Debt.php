<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Debt extends Model
{
    protected static string $table = 'debts';

    public static function generateDebtNumber(): string
    {
        $year = date('Y');
        $count = (int) Database::value("SELECT COUNT(*) FROM debts WHERE debt_number LIKE 'CR-{$year}-%'");
        $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
        return "CR-{$year}-{$sequence}";
    }

    public static function filter(array $filters = []): array
    {
        $sql = "SELECT d.*, 
                       (SELECT COUNT(*) FROM debt_payments WHERE debt_id = d.id) as payments_count,
                       CASE 
                           WHEN d.due_date IS NOT NULL AND d.due_date < CURDATE() AND d.status != 'paid' THEN 1 
                           ELSE 0 
                       END as is_overdue
                FROM debts d";
        $where = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = "d.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['overdue'])) {
            $where[] = "d.due_date IS NOT NULL AND d.due_date < CURDATE() AND d.status != 'paid'";
        }

        if (!empty($filters['search'])) {
            $where[] = "(d.customer_name LIKE :search OR d.customer_phone LIKE :search OR d.debt_number LIKE :search OR d.description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY d.id DESC";

        return Database::fetchAll($sql, $params);
    }

    public static function findWithPayments(int $id): ?array
    {
        $debt = Database::fetch(
            "SELECT d.*,
                    CASE 
                        WHEN d.due_date IS NOT NULL AND d.due_date < CURDATE() AND d.status != 'paid' THEN 1 
                        ELSE 0 
                    END as is_overdue
             FROM debts d WHERE d.id = :id",
            ['id' => $id]
        );

        if (!$debt) {
            return null;
        }

        $debt['payments'] = Database::fetchAll(
            "SELECT * FROM debt_payments WHERE debt_id = :id ORDER BY payment_date DESC, id DESC",
            ['id' => $id]
        );

        return $debt;
    }

    public static function stats(): array
    {
        $totalDebts = (float) (Database::value("SELECT SUM(total_amount) FROM debts") ?: 0);
        $totalPaid = (float) (Database::value("SELECT SUM(paid_amount) FROM debts") ?: 0);
        $totalRemaining = (float) (Database::value("SELECT SUM(remaining_amount) FROM debts WHERE status != 'paid'") ?: 0);
        
        $countTotal = (int) Database::value("SELECT COUNT(*) FROM debts");
        $countUnpaid = (int) Database::value("SELECT COUNT(*) FROM debts WHERE status = 'unpaid'");
        $countPartial = (int) Database::value("SELECT COUNT(*) FROM debts WHERE status = 'partial'");
        $countPaid = (int) Database::value("SELECT COUNT(*) FROM debts WHERE status = 'paid'");
        $countOverdue = (int) Database::value(
            "SELECT COUNT(*) FROM debts WHERE due_date IS NOT NULL AND due_date < CURDATE() AND status != 'paid'"
        );

        return [
            'total_debts' => $totalDebts,
            'total_paid' => $totalPaid,
            'total_remaining' => $totalRemaining,
            'recovery_rate' => $totalDebts > 0 ? round(($totalPaid / $totalDebts) * 100, 1) : 0,
            'count_total' => $countTotal,
            'count_unpaid' => $countUnpaid,
            'count_partial' => $countPartial,
            'count_paid' => $countPaid,
            'count_overdue' => $countOverdue,
        ];
    }

    public static function addPayment(int $debtId, float $amount, string $method, string $date, ?string $notes = null): bool
    {
        $debt = Database::fetch("SELECT * FROM debts WHERE id = :id", ['id' => $debtId]);
        if (!$debt || $amount <= 0) {
            return false;
        }

        return Database::transaction(function () use ($debt, $debtId, $amount, $method, $date, $notes) {
            // 1. Insert payment record
            Database::insert('debt_payments', [
                'debt_id' => $debtId,
                'amount' => $amount,
                'payment_method' => $method,
                'payment_date' => $date,
                'notes' => $notes
            ]);

            // 2. Re-compute totals
            $newPaid = (float) $debt['paid_amount'] + $amount;
            $newRemaining = max(0.0, (float) $debt['total_amount'] - $newPaid);
            $newStatus = $newRemaining <= 0.01 ? 'paid' : 'partial';

            Database::update('debts', [
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $debtId]);

            return true;
        });
    }
}
