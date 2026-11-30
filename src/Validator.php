<?php
declare(strict_types=1);

class Validator
{
    private array $errors = [];

    public function __construct(
        private array $data,
        private ?PDO $db = null
    ) {
        if ($this->db === null) {
            $this->db = Database::getInstance()->getConnection();
        }
    }

    /**
     * Jalankan serangkaian aturan validasi
     * Contoh aturan: ['judul' => 'required|min:3|max:200', 'email' => 'required|email']
     */
    public function validate(array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleList = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($ruleList as $ruleItem) {
                $params = [];
                if (str_contains($ruleItem, ':')) {
                    [$ruleName, $paramStr] = explode(':', $ruleItem, 2);
                    $params = explode(',', $paramStr);
                } else {
                    $ruleName = $ruleItem;
                }

                $this->applyRule($field, $value, $ruleName, $params);
            }
        }

        return empty($this->errors);
    }

    private function applyRule(string $field, mixed $value, string $rule, array $params): void
    {
        $label = ucfirst(str_replace('_', ' ', $field));

        switch ($rule) {
            case 'required':
                if ($value === null || trim((string)$value) === '') {
                    $this->addError($field, "{$label} wajib diisi.");
                }
                break;

            case 'numeric':
                if ($value !== null && $value !== '' && !is_numeric($value)) {
                    $this->addError($field, "{$label} harus berupa angka.");
                }
                break;

            case 'integer':
                if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->addError($field, "{$label} harus berupa bilangan bulat.");
                }
                break;

            case 'email':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "Format {$label} tidak valid.");
                }
                break;

            case 'min':
                $min = (int)($params[0] ?? 0);
                if (is_numeric($value)) {
                    if ((float)$value < $min) {
                        $this->addError($field, "{$label} minimal bernilai {$min}.");
                    }
                } elseif (is_string($value) && mb_strlen($value) < $min) {
                    $this->addError($field, "{$label} minimal terdiri dari {$min} karakter.");
                }
                break;

            case 'max':
                $max = (int)($params[0] ?? 0);
                if (is_numeric($value)) {
                    if ((float)$value > $max) {
                        $this->addError($field, "{$label} maksimal bernilai {$max}.");
                    }
                } elseif (is_string($value) && mb_strlen($value) > $max) {
                    $this->addError($field, "{$label} maksimal terdiri dari {$max} karakter.");
                }
                break;

            case 'in':
                if ($value !== null && $value !== '' && !in_array((string)$value, $params, true)) {
                    $allowed = implode(', ', $params);
                    $this->addError($field, "{$label} harus salah satu dari: {$allowed}.");
                }
                break;

            case 'unique':
                // unique:table,column[,ignoreId,idColumn]
                if ($value !== null && $value !== '' && $this->db !== null) {
                    $table = DB_PREFIX . $params[0];
                    $column = $params[1];
                    $ignoreId = $params[2] ?? null;
                    $idColumn = $params[3] ?? 'id';

                    $query = "SELECT COUNT(*) FROM {$table} WHERE {$column} = :val";
                    $binds = ['val' => $value];

                    if ($ignoreId !== null) {
                        $query .= " AND {$idColumn} != :ignore_id";
                        $binds['ignore_id'] = $ignoreId;
                    }

                    $stmt = $this->db->prepare($query);
                    $stmt->execute($binds);
                    $count = (int)$stmt->fetchColumn();

                    if ($count > 0) {
                        $this->addError($field, "{$label} '{$value}' sudah terdaftar dalam sistem.");
                    }
                }
                break;
        }
    }

    public function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFirstError(): ?string
    {
        if (empty($this->errors)) {
            return null;
        }
        return reset($this->errors);
    }
}
