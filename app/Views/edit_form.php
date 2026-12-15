<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <style>
form {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

label {display: block;}

input[type=text],input[type=email],input[type=email],input[type=select]{
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #4CAF50;
  color: white;
  padding: 14px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #45a049;
}
</style>
</head>
<body>

    <h2>EDIT EMPLOYEE</h2>

    <?php if (isset($validation)): ?>
        <div style="color: red;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('edit/' . $employee['id']) ?>" method="post">
        <?= csrf_field() ?>

        <label>NAME:</label>
        <input type="text" name="name" value="<?= esc($employee['name'])?>" required>
        <br><br>

        <label>EMAIL:</label>
        <input type="email" name="email" value="<?= esc($employee['email'])?>" required>
        <br><br>

        <label>PHONE:</label>
        <input type="text" name="phone" value="<?= esc($employee['phone'])?>" required>
        <br><br>

        <label>DESIGNATION:</label>
        <input type="text" name="designation" value="<?= esc($employee['designation'])?>" required>
        <br><br>

        <label>SALARY:</label>
        <input type="number" name="salary" step="0.01" value="<?= esc($employee['salary'])?>" required>
        <br><br>

        <label>ACCESS LEVEL:</label>
        <?php $selectedAccess = $employee['access_level']; ?>
        <select name="access_level" required>
            <option value="">Select Access Level</option>
            <option value="ADMIN" <?= $selectedAccess === 'ADMIN' ? 'selected' : '' ?>>ADMIN</option>
            <option value="MANAGER" <?= $selectedAccess === 'MANAGER' ? 'selected' : '' ?>>MANAGER</option>
            <option value="EMPLOYEE" <?= $selectedAccess === 'EMPLOYEE' ? 'selected' : '' ?>>EMPLOYEE</option>
        </select>
        <br><br>

        <label>STATUS:</label>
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
