<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('css\style.css')?>">
</head>
<body>
    <div class="nav">
    <div class="left">
        EMPLOYEE RECORDS
    </div>
    <div class="right">
        <a href="<?= site_url('addEmployee') ?>">ADD EMPLOYEE</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>
</div>
<div class="table">
    
<table border="2" cellpadding="9px">
    <tr>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>PHONE</th>
        <th>DESIGNATION</th>
        <th>SALARY</th>
        <th>ACCESS LEVEL</th>
        <th>STATUS</th>
        <th>CREATED AT</th>
        <th>ACTION</th>
    </tr>
    <?php if (!empty($employees)): ?>
        <?php foreach ($employees as $employee): ?>
            <tr>
                <td><?= esc($employee['name']) ?></td>
                <td><?= esc($employee['email']) ?></td>
                <td><?= esc($employee['phone']) ?></td>
                <td><?= esc($employee['designation']) ?></td>
                <td><?= esc($employee['salary']) ?></td>
                <td><?= esc($employee['access_level']) ?></td>
                <td><?= esc($employee['status']) ?></td>
                <td><?= esc($employee['created_at']) ?></td>
                <td>
                    <a href="<?= site_url('edit/' . $employee['id']) ?>">EDIT</a> |
                    <form action="<?= site_url('delete/' . $employee['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                        <?= csrf_field() ?>
                        <button type="submit">DELETE</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="9">No employees found</td>
        </tr>
    <?php endif; ?>
</table>

</div>
</body>
</html>