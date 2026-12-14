<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="nav">
        <P>EMPLOYEE RECORDS</P>
        <a href="<?= site_url('addEmployee/') ?>?>">ADD EMPLOYEE</a>
</div>

<table border="2" cellpadding="9px">
    <tr>
        <td>NAME</td>
        <td>EMAIL</td>
        <td>PHONE</td>
        <td>DESIGNATION</td>
        <td>SALARY</td>
        <td>ACCESS LEVEL</td>
        <td>STATUS</td>
        <td>CREATED AT</td>
        <td>ACTION</td>
    </tr>
    

    <tr>
        <?php if(!empty($employees)):?>
        <?php foreach ($employees as $employee):?>
        <td><?= esc($employee['name'])?></td>
        <td><?= esc($employee['email'])?></td>
        <td><?= esc($employee['phone'])?></td>
        <td><?= esc($employee['designation'])?></td>
        <td><?= esc($employee['salary']) ?></td>
        <td><?= esc($employee['access_level'])?></td>
        <td><?= esc($employee['status']) ?></td>
        <td><?= esc($employee['created_at']) ?></td>
        <td>EDIT | 
            <form action="<?= site_url('delete/'.$employee['id'])?>" method="post" onsubmit="return confirm('Are you sure you want to delete this record?');">
                <?= csrf_field()?>
                <button type="submit">
            DELETE</button>
            </form>
        </td>
    </tr>
    <?php endforeach;?>
    <?php else:?>
        <tr>
            <td>No employees found</td>
        </tr>
        <?php endif;?>
</table>
</body>
</html>

