<?php
/**
 * ServiceType.php
 * Package: Entity
 *
 * One kind of service offered by the agency (Multimedia Production, Video Editing, Branding).
 */
class ServiceType
{
    private int $serviceTypeId;
    private string $name;
    private ?string $description;

    public function __construct(array $row)
    {
        $this->serviceTypeId = (int) $row['service_type_id'];
        $this->name          = $row['name'];
        $this->description   = $row['description'];
    }

    /** Returns all service types. */
    public static function getAll(): array
    {
        $rows = Database::getInstance()->query('SELECT * FROM service_types ORDER BY service_type_id');
        return array_map(fn(array $r) => new ServiceType($r), $rows);
    }

    /** Returns one service type, or null if it does not exist. */
    public static function findById(int $id): ?ServiceType
    {
        $rows = Database::getInstance()->query('SELECT * FROM service_types WHERE service_type_id = ?', [$id]);
        return $rows ? new ServiceType($rows[0]) : null;
    }

    public function getServiceTypeId(): int { return $this->serviceTypeId; }
    public function getName(): string       { return $this->name; }
    public function getDescription(): ?string { return $this->description; }
}