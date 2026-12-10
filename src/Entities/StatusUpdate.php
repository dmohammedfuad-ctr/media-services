<?php
/**
 * StatusUpdate.php
 * Package: Entity
 *
 * One record of a change in the status of a request (the history of the request).
 */
class StatusUpdate
{
    private int $updateId = 0;
    private int $requestId;
    private ?string $oldStatus;
    private string $newStatus;
    private string $changedAt = '';

    public function __construct(int $requestId, ?string $oldStatus, string $newStatus)
    {
        $this->requestId = $requestId;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /** Stores the record in the database. */
    public function save(): void
    {
        $db = Database::getInstance();
        $db->execute(
            'INSERT INTO status_updates (request_id, old_status, new_status) VALUES (?, ?, ?)',
            [$this->requestId, $this->oldStatus, $this->newStatus]
        );
        $this->updateId = $db->lastInsertId();
    }

    /** Returns the history of one request (oldest first). */
    public static function findByRequest(int $requestId): array
    {
        $rows = Database::getInstance()->query(
            'SELECT * FROM status_updates WHERE request_id = ? ORDER BY update_id', [$requestId]
        );
        $list = [];
        foreach ($rows as $r) {
            $u = new StatusUpdate((int) $r['request_id'], $r['old_status'], $r['new_status']);
            $u->updateId  = (int) $r['update_id'];
            $u->changedAt = $r['changed_at'];
            $list[] = $u;
        }
        return $list;
    }

    public function getOldStatus(): ?string { return $this->oldStatus; }
    public function getNewStatus(): string  { return $this->newStatus; }
    public function getChangedAt(): string  { return $this->changedAt; }
}