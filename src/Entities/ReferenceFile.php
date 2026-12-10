<?php
/**
 * ReferenceFile.php
 * Package: Entity
 *
 * One file attached by the client to a request (logo, sample, brief).
 */
class ReferenceFile
{
    private int $fileId = 0;
    private int $requestId;
    private string $originalName;
    private string $storedPath;
    private int $fileSize;

    public function __construct(int $requestId, string $originalName, string $storedPath, int $fileSize)
    {
        $this->requestId    = $requestId;
        $this->originalName = $originalName;
        $this->storedPath   = $storedPath;
        $this->fileSize     = $fileSize;
    }

    /** Stores the file record in the database. */
    public function save(): void
    {
        $db = Database::getInstance();
        $db->execute(
            'INSERT INTO reference_files (request_id, original_name, stored_path, file_size) VALUES (?, ?, ?, ?)',
            [$this->requestId, $this->originalName, $this->storedPath, $this->fileSize]
        );
        $this->fileId = $db->lastInsertId();
    }

    /** Returns the files of one request. */
    public static function findByRequest(int $requestId): array
    {
        $rows = Database::getInstance()->query(
            'SELECT * FROM reference_files WHERE request_id = ? ORDER BY file_id', [$requestId]
        );
        $list = [];
        foreach ($rows as $r) {
            $f = new ReferenceFile((int) $r['request_id'], $r['original_name'], $r['stored_path'], (int) $r['file_size']);
            $f->fileId = (int) $r['file_id'];
            $list[] = $f;
        }
        return $list;
    }

    public function getOriginalName(): string { return $this->originalName; }
    public function getStoredPath(): string   { return $this->storedPath; }
    public function getFileSize(): int        { return $this->fileSize; }
}