<?php

/**
 * Validator
 * Small helper for validating and sanitizing user input (defence-in-depth
 * alongside prepared statements, which handle SQL injection).
 */
class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function clean(string $key): string
    {
        $val = trim($this->data[$key] ?? '');
        return htmlspecialchars(strip_tags($val), ENT_QUOTES, 'UTF-8');
    }

    public function raw(string $key)
    {
        return $this->data[$key] ?? null;
    }

    public function required(string $key, string $label): self
    {
        if (trim((string)($this->data[$key] ?? '')) === '') {
            $this->errors[] = "$label is required.";
        }
        return $this;
    }

    public function email(string $key, string $label = 'Email'): self
    {
        if (!empty($this->data[$key]) && !filter_var($this->data[$key], FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "$label must be a valid email address.";
        }
        return $this;
    }

    public function minLength(string $key, int $len, string $label): self
    {
        if (!empty($this->data[$key]) && strlen($this->data[$key]) < $len) {
            $this->errors[] = "$label must be at least $len characters.";
        }
        return $this;
    }

    public function in(string $key, array $allowed, string $label): self
    {
        if (!empty($this->data[$key]) && !in_array($this->data[$key], $allowed, true)) {
            $this->errors[] = "$label is invalid.";
        }
        return $this;
    }

    public function matches(string $key, string $otherKey, string $label): self
    {
        if (($this->data[$key] ?? null) !== ($this->data[$otherKey] ?? null)) {
            $this->errors[] = "$label does not match.";
        }
        return $this;
    }

    public function fails(): bool
    {
        return count($this->errors) > 0;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors[0] ?? null;
    }
}
