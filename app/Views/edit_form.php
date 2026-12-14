<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
</head>
<body>

    <h2>Edit Employee</h2>

    <?php if (isset($validation)): ?>
        <div style="color: red;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('edit/' . $employee['id']) ?>" method="post">
        <?= csrf_field() ?>

        <label>Name:</label>
        <input type="text" name="name" value="<?= esc($employee['name'])?>" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= esc($employee['email'])?>" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= esc($employee['phone'])?>" required>
        <br><br>

        <label>Designation:</label>
        <input type="text" name="designation" value="<?= esc($employee['designation'])?>" required>
        <br><br>

        <label>Salary:</label>
        <input type="number" name="salary" step="0.01" value="<?= esc($employee['salary'])?>" required>
        <br><br>

        <label>Access Level:</label>
        <?php $selectedAccess = $employee['access_level']; ?>
        <select name="access_level" required>
            <option value="">Select Access Level</option>
            <option value="ADMIN" <?= $selectedAccess === 'ADMIN' ? 'selected' : '' ?>>ADMIN</option>
            <option value="MANAGER" <?= $selectedAccess === 'MANAGER' ? 'selected' : '' ?>>MANAGER</option>
            <option value="EMPLOYEE" <?= $selectedAccess === 'EMPLOYEE' ? 'selected' : '' ?>>EMPLOYEE</option>
        </select>
        <br><br>

        <label>Status:</label>
        <?php $selectedStatus = $employee['status']; ?>
        <select name="status" required>
            <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>ACTIVE</option>
            <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>INACTIVE</option>
        </select>
        <br><br>

        <button type="submit">UPDATE</button>
    </form>

</body>
</html>
