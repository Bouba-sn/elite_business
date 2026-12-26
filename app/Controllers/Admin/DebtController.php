<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Debt;

class DebtController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status');
        $search = $request->query('search');
        $overdue = $request->query('overdue') === '1';

        $filters = [];
        if (!empty($status) && in_array($status, ['unpaid', 'partial', 'paid'], true)) {
            $filters['status'] = $status;
        }
        if (!empty($search)) {
            $filters['search'] = trim((string) $search);
        }
        if ($overdue) {
            $filters['overdue'] = true;
        }

        $debts = Debt::filter($filters);
        $stats = Debt::stats();

        return $this->view('admin/debts/index', [
            'metaTitle' => 'Gestion des Créances & Dettes Clients | Elite Business Admin',
            'debts' => $debts,
            'stats' => $stats,
            'currentStatus' => $status,
            'currentSearch' => $search,
            'isOverdue' => $overdue
        ], 'layouts/admin');
    }

    public function create(Request $request): Response
    {
        return $this->view('admin/debts/create', [
            'metaTitle' => 'Enregistrer une Créance / Dette Client | Elite Business Admin',
            'debtNumber' => Debt::generateDebtNumber()
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:50',
            'customer_address' => 'nullable|string|max:255',
            'description' => 'required|string',
            'total_amount' => 'required|numeric|min:1',
            'initial_payment' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:wave,orange_money,cash,card,transfer',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        $totalAmount = (float) $data['total_amount'];
        $initialPayment = max(0.0, (float) ($data['initial_payment'] ?? 0));
        if ($initialPayment > $totalAmount) {
            $this->error("L'acompte initial ne peut pas dépasser le montant total de la créance.");
            return $this->redirect(route('admin.debts.create'));
        }
        $remaining = max(0.0, $totalAmount - $initialPayment);
        $status = $remaining <= 0.01 ? 'paid' : ($initialPayment > 0 ? 'partial' : 'unpaid');
        $debtNumber = Debt::generateDebtNumber();

        $debtId = Database::transaction(function () use ($data, $debtNumber, $totalAmount, $initialPayment, $remaining, $status) {
            $id = Database::insert('debts', [
                'debt_number' => $debtNumber,
                'customer_name' => trim($data['customer_name']),
                'customer_phone' => trim($data['customer_phone']),
                'customer_address' => !empty($data['customer_address']) ? trim($data['customer_address']) : null,
                'description' => trim($data['description']),
                'total_amount' => $totalAmount,
                'paid_amount' => $initialPayment,
                'remaining_amount' => $remaining,
                'due_date' => !empty($data['due_date']) ? $data['due_date'] : null,
                'status' => $status,
                'notes' => !empty($data['notes']) ? trim($data['notes']) : null
            ]);

            if ($initialPayment > 0) {
                Database::insert('debt_payments', [
                    'debt_id' => $id,
                    'amount' => $initialPayment,
                    'payment_method' => $data['payment_method'] ?? 'wave',
                    'payment_date' => date('Y-m-d'),
                    'notes' => 'Acompte initial à la création de la créance'
                ]);
            }

            return $id;
        });

        $this->success("Créance n° {$debtNumber} enregistrée avec succès !");
        return $this->redirect(route('admin.debts.show', ['id' => $debtId]));
    }

    public function show(Request $request, int|string $id): Response
    {
        $debt = Debt::findWithPayments((int) $id);
        if (!$debt) {
            $this->error('Créance introuvable.');
            return $this->redirect(route('admin.debts'));
        }

        // Generate WhatsApp Reminder Text
        $cleanPhone = preg_replace('/\D/', '', $debt['customer_phone']);
        if (!str_starts_with($cleanPhone, '221') && strlen($cleanPhone) === 9) {
            $cleanPhone = '221' . $cleanPhone;
        }

        $reminderText = "Bonjour {$debt['customer_name']},\n"
            . "Petit rappel amical de la part d'Elite Business concernant votre créance n° {$debt['debt_number']} "
            . "({$debt['description']}).\n"
            . "Reste à payer : " . format_price($debt['remaining_amount']) . ".\n";
        if (!empty($debt['due_date'])) {
            $reminderText .= "Date d'échéance : " . date('d/m/Y', strtotime($debt['due_date'])) . ".\n";
        }
        $reminderText .= "Vous pouvez régler directement via notre lien Wave officiel : " . wave_payment_url() . "\n"
            . "Merci pour votre confiance !";

        $whatsappLink = "https://wa.me/{$cleanPhone}?text=" . urlencode($reminderText);

        return $this->view('admin/debts/show', [
            'metaTitle' => "Détail Créance {$debt['debt_number']} | Elite Business Admin",
            'debt' => $debt,
            'whatsappLink' => $whatsappLink
        ], 'layouts/admin');
    }

    public function addPayment(Request $request, int|string $id): Response
    {
        $debtId = (int) $id;
        $debt = Debt::findWithPayments($debtId);
        if (!$debt) {
            $this->error('Créance introuvable.');
            return $this->redirect(route('admin.debts'));
        }

        $data = $this->validate($request, [
            'amount' => 'required|numeric',
            'payment_method' => 'required|string|max:50',
            'payment_date' => 'required|string',
            'notes' => 'string|max:255'
        ]);

        $amount = (float) $data['amount'];
        if ($amount <= 0) {
            $this->error('Le montant du versement doit être supérieur à 0.');
            return $this->redirect(route('admin.debts.show', ['id' => $debtId]));
        }

        if ($amount > (float) $debt['remaining_amount']) {
            $this->error('Le versement ne peut pas dépasser le reste à payer (' . format_price($debt['remaining_amount']) . ').');
            return $this->redirect(route('admin.debts.show', ['id' => $debtId]));
        }

        Debt::addPayment(
            $debtId,
            $amount,
            $data['payment_method'],
            $data['payment_date'],
            !empty($data['notes']) ? trim($data['notes']) : null
        );

        $this->success("Versement de " . format_price($amount) . " enregistré avec succès !");
        return $this->redirect(route('admin.debts.show', ['id' => $debtId]));
    }

    public function destroy(Request $request, int|string $id): Response
    {
        Debt::delete((int) $id);
        $this->success('Créance supprimée avec succès.');
        return $this->redirect(route('admin.debts'));
    }
}
