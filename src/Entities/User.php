<?php
/**
 * User.php
 * Package: Entity
 *
 * One registered person who can log in (Client, Media Specialist or Agency Manager).
 * The data is read from the table "users".
 */
class User
{
    private int $userId;
    private string $fullName;
    private string $email;
    private string $passwordHash;
    private string $role;
    private bool $isActive;

    /** Builds a User object from one row of the table "users". */
    public function __construct(array $row)
    {
        $this->userId       = (int) $row['user_id'];
        $this->fullName     = $row['full_name'];
        $this->email        = $row['email'];
        $this->passwordHash = $row['password_hash'];
        $this->role         = $row['role'];
        $this->isActive     = (bool) $row['is_active'];
    }

    /** Returns the user that has this email, or null if there is none. */
    public static function findByEmail(string $email): ?User
    {
        $rows = Database::getInstance()->query('SELECT * FROM users WHERE email = ?', [$email]);
        return $rows ? new User($rows[0]) : null;
    }

    /** Compares the typed password with the stored hash. */
    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->passwordHash);
    }

    public function getUserId(): int      { return $this->userId; }
    public function getFullName(): string { return $this->fullName; }
    public function getEmail(): string    { return $this->email; }
    public function getRole(): string     { return $this->role; }
    public function isActive(): bool      { return $this->isActive; }
}