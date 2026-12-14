<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="<?= site_url('store/')?>" method="post">
    <?= csrf_field()?>

    <label>Name:</label>
    <input type="text" name="name" id="" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" id=""  required>
    <br><br>


    <label>Phone:</label>
    <input type="text" name="phone" id=""  required>
    <br><br>

    <label>Designation:</label>
    <input type="text" name="designation" id=""  required>
    <br><br>

    <label>Salary:</label>
    <input type="text" name="salary" step="0.01" id=""  required>
    <br><br>

    <label>Access Level:</label>
    <select name="access_level" id=""  required>
        <option value="">Select Access Level</option>
        <option value="ADMIN">ADMIN</option>
        <option value="MANAGER">MANAGER</option>
        <option value="EMPLOYEE">EMPLOYEE</option>
    </select>
    <br><br>

    <label>Status:</label>
    <select name="status" id=""  required>
        <option value="active">ACTIVE</option>
        <option value="inactive">INACTIVE</option>
    </select>
    <br><br>

    <button type="submit">SAVE</button>
</form>
    
</body>
</html>