<?php
require_once 'config.php';
$errors = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM employees WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
$values = $record ?: array_fill_keys(['employee_number', 'full_name', 'email', 'department', 'shift_number'], '');
if (!$record) $errors[] = 'Record not found.';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $data = [];
    foreach (['employee_number', 'full_name', 'email', 'department', 'shift_number'] as $field) { $data[$field] = trim($_POST[$field] ?? ''); $values[$field] = $data[$field]; }
    
    foreach (['employee_number', 'full_name', 'email', 'department', 'shift_number'] as $field) {
        if ($data[$field] === '') $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
    }
    if (!$errors) {
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!in_array($data['shift_number'], ['1','2','3','4'], true)) $errors[] = 'Shift number must be from 1 to 4.';
    }

    if (!$errors) {
        $data['id'] = $id;
        $update = $pdo->prepare("UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id = :id");
        $update->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Record</title></head><body>
<h1>Edit Employee Information System Record</h1>
<?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<?php if ($record): ?><form method="post"><input type="hidden" name="id" value="<?= (int)$id ?>">
<p><label>Employee Number<br><input type="text" name="employee_number" value="<?= htmlspecialchars((string)($values['employee_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="30" required></label></p>
<p><label>Full Name<br><input type="text" name="full_name" value="<?= htmlspecialchars((string)($values['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Email<br><input type="email" name="email" value="<?= htmlspecialchars((string)($values['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Department<br><input type="text" name="department" value="<?= htmlspecialchars((string)($values['department'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Shift Number<br><select name="shift_number" required><?php foreach (['1','2','3','4'] as $option): ?>
<option value="<?= $option ?>" <?= ($values['shift_number'] ?? '') === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></label></p><button type="submit">Update</button></form><?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
