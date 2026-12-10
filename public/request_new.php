<?php
require_once __DIR__ . '/../src/bootstrap.php';

$auth = new AuthController();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}
if (!$auth->hasRole('Client')) {
    header('Location: ' . AuthController::homeFor($_SESSION['role']));
    exit;
}

$controller    = new RequestController((int) $_SESSION['user_id']);
$serviceTypes  = $controller->getServiceTypes();
$errors        = [];
$requestNumber = '';
$old = ['service_type_id' => '', 'title' => '', 'description' => '', 'deadline' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $errors[] = 'The uploaded data is too large. Please choose smaller files.';
    } else {
        foreach ($old as $key => $unused) {
            $old[$key] = trim($_POST[$key] ?? '');
        }
        $result = $controller->submitRequest($_POST, $_FILES['files'] ?? []);
        if ($result['success']) {
            $requestNumber = $result['requestNumber'];
            $old = ['service_type_id' => '', 'title' => '', 'description' => '', 'deadline' => ''];
        } else {
            $errors = $result['errors'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Request - Media Services</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="card wide">
    <h1>New Service Request</h1>

    <?php if ($requestNumber !== ''): ?>
        <p class="success">Your request was submitted. Request number: <strong><?= htmlspecialchars($requestNumber) ?></strong></p>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="error">
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="request_new.php" enctype="multipart/form-data" novalidate>
        <label for="service_type_id">Service type</label>
        <select id="service_type_id" name="service_type_id">
            <option value="">-- Select --</option>
            <?php foreach ($serviceTypes as $t): ?>
                <option value="<?= $t->getServiceTypeId() ?>"
                    <?= (string) $t->getServiceTypeId() === $old['service_type_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t->getName()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title']) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description']) ?></textarea>

        <label for="deadline">Deadline</label>
        <input type="date" id="deadline" name="deadline" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($old['deadline']) ?>">

        <label for="files">Reference files (optional, max 20 MB each)</label>
        <input type="file" id="files" name="files[]" multiple>

        <button type="submit">Submit</button>
    </form>
    <p><a href="client_home.php">Back to home</a></p>
</div>
</body>
</html>