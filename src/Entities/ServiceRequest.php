<?php
/**
 * ServiceRequest.php
 * Package: Entity
 *
 * One request for a media service that a client sends to the agency.
 */
class ServiceRequest
{
    private int $requestId = 0;
    private string $requestNumber = '';
    private int $clientId;
    private int $serviceTypeId;
    private string $title;
    private string $description;
    private string $deadline;
    private string $status = 'Submitted';

    public function __construct(int $clientId, int $serviceTypeId, string $title, string $description, string $deadline)
    {
        $this->clientId      = $clientId;
        $this->serviceTypeId = $serviceTypeId;
        $this->title         = $title;
        $this->description   = $description;
        $this->deadline      = $deadline;
    }

    /**
     * Stores a new request (status Submitted), gives it a readable number such as MS-2026-0001,
     * and records the first status update.
     */
    public function save(): void
    {
        $db = Database::getInstance();

        // temporary unique number, replaced as soon as the id is known
        $db->execute(
            'INSERT INTO service_requests (request_number, client_id, service_type_id, title, description, deadline, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            ['TMP-' . bin2hex(random_bytes(6)), $this->clientId, $this->serviceTypeId,
             $this->title, $this->description, $this->deadline, $this->status]
        );
        $this->requestId     = $db->lastInsertId();
        $this->requestNumber = sprintf('MS-%s-%04d', date('Y'), $this->requestId);
        $db->execute(
            'UPDATE service_requests SET request_number = ? WHERE request_id = ?',
            [$this->requestNumber, $this->requestId]
        );

        (new StatusUpdate($this->requestId, null, $this->status))->save();
    }

    public function getRequestId(): int      { return $this->requestId; }
    public function getRequestNumber(): string { return $this->requestNumber; }
    public function getStatus(): string      { return $this->status; }
}