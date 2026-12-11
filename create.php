<?php
require_once 'config.php';
$values = array_fill_keys(['employee_number', 'full_name', 'email', 'department', 'shift_number'], '');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $stmt = $pdo->prepare("INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES (:employee_number, :full_name, :email, :department, :shift_number)");
        $stmt->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Add Record</title></head><body>
<h1>Add Employee Information System Record</h1>
<?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<form method="post"><p><label>Employee Number<br><input type="text" name="employee_number" value="<?= htmlspecialchars((string)($values['employee_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="30" required></label></p>
<p><label>Full Name<br><input type="text" name="full_name" value="<?= htmlspecialchars((string)($values['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Email<br><input type="email" name="email" value="<?= htmlspecialchars((string)($values['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Department<br><input type="text" name="department" value="<?= htmlspecialchars((string)($values['department'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Shift Number<br><select name="shift_number" required><?php foreach (['1','2','3','4'] as $option): ?>
<option value="<?= $option ?>" <?= ($values['shift_number'] ?? '') === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></label></p><button type="submit">Save</button></form>
<p><a href="index.php">Cancel</a></p></body></html>
