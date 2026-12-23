<?php

namespace Classes;

/**
 * Allows five attempts per email and visitor in 15 minutes
 */
class AttemptLimit
{
    private const MAX_ATTEMPTS = 5;

    private string $key;

    public function __construct(private Database $db, string $action, string $email)
    {
        // Hashed, so neither the email nor the address can be read from the table
        $address = $_SERVER['REMOTE_ADDR'] ?? '';
        $this->key = hash('sha256', $action . '|' . mb_strtolower($email) . '|' . $address);
    }

    public function isReached(): bool
    {
        return $this->db->countAttempts($this->key) >= self::MAX_ATTEMPTS;
    }

    public function record(): void
    {
        $this->db->addAttempt($this->key);
    }

    public function clear(): void
    {
        $this->db->clearAttempts($this->key);
    }
}
