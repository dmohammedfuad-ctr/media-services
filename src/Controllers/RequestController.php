<?php
/**
 * RequestController.php
 * Package: Control
 *
 * Runs the Submit Service Request use case: gets the service types, validates the data and the
 * files, and saves the request with its reference files.
 */
class RequestController
{
    private int $currentClientId;

    public function __construct(int $clientId)
    {
        $this->currentClientId = $clientId;
    }

    /** Included use case: Select Service Type. */
    public function getServiceTypes(): array
    {
        return ServiceType::getAll();
    }

    /** Turns $_FILES['files'] (name[], tmp_name[], ...) into a simple list; empty slots are skipped. */
    private function normalizeFiles(array $filesField): array
    {
        $list = [];
        if (!isset($filesField['name']) || !is_array($filesField['name'])) {
            return $list;
        }
        foreach ($filesField['name'] as $i => $name) {
            if (($filesField['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;   // the client did not choose a file in this slot
            }
            $list[] = [
                'name'     => basename((string) $name),
                'tmp_name' => $filesField['tmp_name'][$i],
                'size'     => (int) $filesField['size'][$i],
                'error'    => (int) $filesField['error'][$i],
            ];
        }
        return $list;
    }

    /** Checks that the real content of the file matches its extension. */
    private function mimeMatches(string $tmpName, string $ext): bool
    {
        if (!class_exists('finfo')) {
            return true;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);
        $allowed = [
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
            'pdf'  => ['application/pdf'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
            'zip'  => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
            'mp4'  => ['video/mp4', 'video/x-m4v', 'application/octet-stream'],
        ];
        return in_array($mime, $allowed[$ext] ?? [], true);
    }

    /** Returns a list of error messages (an empty list means the data is valid). */
    public function validateRequest(array $data, array $files): array
    {
        $config = require __DIR__ . '/../../config/config.php';
        $errors = [];

        $typeId = (int) ($data['service_type_id'] ?? 0);
        if ($typeId === 0 || ServiceType::findById($typeId) === null) {
            $errors[] = 'Please select a service type';
        }

        $title = trim($data['title'] ?? '');
        if ($title === '') {
            $errors[] = 'Title is required';
        } elseif (mb_strlen($title) > 150) {
            $errors[] = 'Title must be 150 characters or less';
        }

        if (trim($data['description'] ?? '') === '') {
            $errors[] = 'Description is required';
        }

        $deadline = trim($data['deadline'] ?? '');
        if ($deadline === '') {
            $errors[] = 'Deadline is required';
        } else {
            $d = DateTime::createFromFormat('Y-m-d', $deadline);
            if (!$d || $d->format('Y-m-d') !== $deadline) {
                $errors[] = 'Deadline is not a valid date';
            } elseif ($deadline < date('Y-m-d')) {
                $errors[] = 'Deadline must be today or later';
            }
        }

        // Alternative flow 2: a rejected file
        foreach ($files as $f) {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
                $errors[] = 'File "' . $f['name'] . '" is too large (maximum 20 MB)';
            } elseif ($f['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'File "' . $f['name'] . '" could not be uploaded';
            } elseif (!in_array($ext, $config['allowed_types'], true)) {
                $errors[] = 'File "' . $f['name'] . '" has a type that is not allowed (allowed: ' . implode(', ', $config['allowed_types']) . ')';
            } elseif ($f['size'] > $config['max_file_size']) {
                $errors[] = 'File "' . $f['name'] . '" is too large (maximum 20 MB)';
            } elseif (!$this->mimeMatches($f['tmp_name'], $ext)) {
                $errors[] = 'File "' . $f['name'] . '" does not match its file type';
            }
        }

        return $errors;
    }

    /** Returns ['success' => bool, 'errors' => array, 'requestNumber' => string]. */
    public function submitRequest(array $data, array $filesField): array
    {
        $files  = $this->normalizeFiles($filesField);
        $errors = $this->validateRequest($data, $files);
        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'requestNumber' => ''];   // nothing is saved
        }

        $uploadDir = __DIR__ . '/../../storage/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $db     = Database::getInstance();
        $stored = [];   // files moved to the disk, deleted again if something fails
        try {
            $db->beginTransaction();

            $request = new ServiceRequest(
                $this->currentClientId,
                (int) $data['service_type_id'],
                trim($data['title']),
                trim($data['description']),
                trim($data['deadline'])
            );
            $request->save();

            // Extending use case: Attach Reference Files
            foreach ($files as $f) {
                $ext        = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                $storedName = bin2hex(random_bytes(16)) . '.' . $ext;   // safe random name
                if (!move_uploaded_file($f['tmp_name'], $uploadDir . $storedName)) {
                    throw new RuntimeException('Could not store the file');
                }
                $stored[] = $uploadDir . $storedName;
                (new ReferenceFile($request->getRequestId(), $f['name'], 'storage/uploads/' . $storedName, $f['size']))->save();
            }

            $db->commit();
            return ['success' => true, 'errors' => [], 'requestNumber' => $request->getRequestNumber()];
        } catch (Throwable $e) {
            if ($db->getConnection()->inTransaction()) {
                $db->rollback();
            }
            foreach ($stored as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }
            return ['success' => false, 'errors' => ['The request could not be saved. Please try again.'], 'requestNumber' => ''];
        }
    }
}