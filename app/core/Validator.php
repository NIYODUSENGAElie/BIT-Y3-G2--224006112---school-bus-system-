<?php
declare(strict_types=1);

/**
 * Lightweight validator.
 * Usage:
 *   $v = new Validator($_POST);
 *   $v->required('full_name')->max('full_name', 120);
 *   $v->email('email')->required('email');
 *   $v->min('password', 8)->matches('password', 'password_confirm');
 *   if ($v->fails()) { ... $v->errors() ... }
 */
final class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    private function value(string $field): mixed
    {
        $v = $this->data[$field] ?? null;
        return is_string($v) ? trim($v) : $v;
    }

    public function required(string $field, string $label = null): self
    {
        $label = $label ?? $field;
        $v = $this->value($field);
        if ($v === null || $v === '') {
            $this->errors[$field][] = "$label is required.";
        }
        return $this;
    }

    public function email(string $field, string $label = null): self
    {
        $label = $label ?? $field;
        $v = $this->value($field);
        if ($v !== null && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "$label must be a valid email address.";
        }
        return $this;
    }

    public function min(string $field, int $len, string $label = null): self
    {
        $label = $label ?? $field;
        $v = $this->value($field);
        if (is_string($v) && mb_strlen($v) < $len) {
            $this->errors[$field][] = "$label must be at least $len characters.";
        }
        return $this;
    }

    public function max(string $field, int $len, string $label = null): self
    {
        $label = $label ?? $field;
        $v = $this->value($field);
        if (is_string($v) && mb_strlen($v) > $len) {
            $this->errors[$field][] = "$label must be at most $len characters.";
        }
        return $this;
    }

    public function matches(string $field, string $other, string $label = null): self
    {
        $label = $label ?? $field;
        if (($this->value($field) ?? '') !== ($this->value($other) ?? '')) {
            $this->errors[$field][] = "$label does not match.";
        }
        return $this;
    }

    public function regex(string $field, string $pattern, string $message, string $label = null): self
    {
        $v = $this->value($field);
        if (is_string($v) && $v !== '' && !preg_match($pattern, $v)) {
            $this->errors[$field][] = $message;
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $messages) {
            return $messages[0] ?? null;
        }
        return null;
    }
}