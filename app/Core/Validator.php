<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Server-side validation.
 *
 * Rules: required, nullable, string, email, phone, numeric, integer, min:n, max:n,
 * between:a,b, in:a,b, confirmed, same:field, unique:table,column[,ignoreId],
 * exists:table,column, date, url, regex:/pattern/, boolean, array, accepted, slug.
 */
final class Validator
{
    private array $errors = [];
    private array $validated = [];

    private const MESSAGES = [
        'required' => 'Le champ :field est obligatoire.',
        'email' => 'Le champ :field doit être une adresse email valide.',
        'phone' => 'Le champ :field doit être un numéro de téléphone valide.',
        'numeric' => 'Le champ :field doit être un nombre.',
        'integer' => 'Le champ :field doit être un nombre entier.',
        'min' => 'Le champ :field doit contenir au moins :arg caractères.',
        'min_num' => 'Le champ :field doit être supérieur ou égal à :arg.',
        'max' => 'Le champ :field ne doit pas dépasser :arg caractères.',
        'max_num' => 'Le champ :field doit être inférieur ou égal à :arg.',
        'between' => 'Le champ :field doit être compris entre :arg.',
        'in' => 'La valeur du champ :field est invalide.',
        'confirmed' => 'La confirmation du champ :field ne correspond pas.',
        'same' => 'Le champ :field doit correspondre.',
        'unique' => 'Cette valeur de :field est déjà utilisée.',
        'exists' => 'La valeur sélectionnée pour :field est invalide.',
        'date' => 'Le champ :field doit être une date valide.',
        'url' => 'Le champ :field doit être une URL valide.',
        'regex' => 'Le format du champ :field est invalide.',
        'boolean' => 'Le champ :field doit être vrai ou faux.',
        'array' => 'Le champ :field doit être une liste.',
        'accepted' => 'Vous devez accepter :field.',
        'slug' => 'Le champ :field ne doit contenir que des lettres minuscules, chiffres et tirets.',
        'string' => 'Le champ :field doit être un texte.',
        'password' => 'Le mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre.',
    ];

    public function __construct(private array $data, private array $rules, private array $labels = [])
    {
    }

    public static function make(array $data, array $rules, array $labels = []): self
    {
        $v = new self($data, $rules, $labels);
        $v->run();
        return $v;
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleSet) {
            $rules = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            $value = $this->data[$field] ?? null;
            if (is_string($value)) {
                $value = trim($value);
            }
            $isEmpty = $value === null || $value === '' || $value === [];

            if (in_array('nullable', $rules, true) && $isEmpty) {
                $this->validated[$field] = null;
                continue;
            }

            $numericContext = in_array('numeric', $rules, true) || in_array('integer', $rules, true);

            foreach ($rules as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                if ($name === 'nullable') {
                    continue;
                }
                if ($name !== 'required' && $name !== 'accepted' && $isEmpty) {
                    continue;
                }
                if (!$this->check($name, $arg, $field, $value, $numericContext)) {
                    $key = $name;
                    if (in_array($name, ['min', 'max'], true) && $numericContext) {
                        $key .= '_num';
                    }
                    $this->addError($field, $key, (string) $arg);
                    break;
                }
            }
            if (!isset($this->errors[$field])) {
                $this->validated[$field] = $value;
            }
        }
    }

    private function check(string $rule, ?string $arg, string $field, mixed $value, bool $numeric): bool
    {
        return match ($rule) {
            'required' => !($value === null || $value === '' || $value === []),
            'string' => is_string($value),
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false && mb_strlen((string) $value) <= 190,
            'phone' => (bool) preg_match('/^\+?[0-9 ().-]{7,20}$/', (string) $value),
            'numeric' => is_numeric($value),
            'integer' => filter_var($value, FILTER_VALIDATE_INT) !== false,
            'min' => $numeric ? (float) $value >= (float) $arg : mb_strlen((string) $value) >= (int) $arg,
            'max' => $numeric ? (float) $value <= (float) $arg : mb_strlen((string) $value) <= (int) $arg,
            'between' => (function () use ($value, $arg) {
                [$a, $b] = explode(',', (string) $arg);
                return (float) $value >= (float) $a && (float) $value <= (float) $b;
            })(),
            'in' => in_array((string) $value, explode(',', (string) $arg), true),
            'confirmed' => $value === ($this->data[$field . '_confirmation'] ?? null),
            'same' => $value === ($this->data[$arg] ?? null),
            'unique' => $this->unique((string) $arg, $value),
            'exists' => $this->exists((string) $arg, $value),
            'date' => strtotime((string) $value) !== false,
            'url' => filter_var($value, FILTER_VALIDATE_URL) !== false,
            'regex' => (bool) preg_match((string) $arg, (string) $value),
            'boolean' => in_array($value, [true, false, 0, 1, '0', '1', 'on', 'off', 'true', 'false'], true),
            'array' => is_array($value),
            'accepted' => in_array($value, ['1', 1, true, 'on', 'yes', 'true'], true),
            'slug' => (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $value),
            'password' => mb_strlen((string) $value) >= 8 && preg_match('/[A-Za-z]/', (string) $value) && preg_match('/\d/', (string) $value),
            default => throw new \InvalidArgumentException("Règle de validation inconnue: $rule"),
        };
    }

    private function unique(string $arg, mixed $value): bool
    {
        $parts = explode(',', $arg);
        $table = $this->safeIdentifier($parts[0]);
        $column = $this->safeIdentifier($parts[1] ?? 'id');
        $ignore = $parts[2] ?? null;
        $sql = "SELECT COUNT(*) FROM `$table` WHERE `$column` = :v";
        $params = ['v' => $value];
        if ($ignore !== null && $ignore !== '') {
            $sql .= ' AND id <> :ignore';
            $params['ignore'] = (int) $ignore;
        }
        return (int) Database::value($sql, $params) === 0;
    }

    private function exists(string $arg, mixed $value): bool
    {
        $parts = explode(',', $arg);
        $table = $this->safeIdentifier($parts[0]);
        $column = $this->safeIdentifier($parts[1] ?? 'id');
        return (int) Database::value("SELECT COUNT(*) FROM `$table` WHERE `$column` = :v", ['v' => $value]) > 0;
    }

    private function safeIdentifier(string $name): string
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
            throw new \InvalidArgumentException('Identifiant SQL invalide.');
        }
        return $name;
    }

    private function addError(string $field, string $rule, string $arg): void
    {
        $label = $this->labels[$field] ?? str_replace('_', ' ', $field);
        $msg = str_replace([':field', ':arg'], [$label, str_replace(',', ' et ', $arg)], self::MESSAGES[$rule] ?? 'Le champ :field est invalide.');
        $this->errors[$field] = $msg;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validated(): array
    {
        return $this->validated;
    }
}
