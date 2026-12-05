<?php
declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    private function value(string $field): string
    {
        $v = $this->data[$field] ?? '';
        return is_string($v) ? $v : '';
    }

    private function isBlank(string $field): bool
    {
        return trim($this->value($field)) === '';
    }

    public function addError(string $field, string $message): static
    {
        $this->errors[$field] ??= $message;
        return $this;
    }

    public function required(string $field, string $label): static
    {
        if ($this->isBlank($field)) {
            $this->addError($field, "$label can't be empty.");
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label): static
    {
        if (!$this->isBlank($field) && mb_strlen($this->value($field)) < $min) {
            $this->addError($field, "$label must be at least $min characters.");
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): static
    {
        if (mb_strlen($this->value($field)) > $max) {
            $this->addError($field, "$label must be $max characters or fewer.");
        }
        return $this;
    }

    public function email(string $field, string $label = 'Email'): static
    {
        if (!$this->isBlank($field) && !filter_var($this->value($field), FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "Enter a valid $label address.");
        }
        return $this;
    }

    public function url(string $field, string $label): static
    {
        $v = $this->value($field);
        if ($v !== '') {
            $scheme = strtolower((string) parse_url($v, PHP_URL_SCHEME));
            if (!filter_var($v, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                $this->addError($field, "$label must be a web link starting with http:// or https://.");
            }
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label): static
    {
        if (!in_array($this->value($field), $allowed, true)) {
            $this->addError($field, "Choose a valid $label.");
        }
        return $this;
    }

    public function numberBetween(string $field, float $min, float $max, string $label): static
    {
        $v = $this->value($field);
        if ($v !== '' && (!is_numeric($v) || (float) $v < $min || (float) $v > $max)) {
            $this->addError($field, "$label must be a number between $min and $max.");
        }
        return $this;
    }

    public function matches(string $field, string $other, string $message): static
    {
        if ($this->value($field) !== $this->value($other)) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function check(string $field, bool $isValid, string $message): static
    {
        if (!$isValid) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
