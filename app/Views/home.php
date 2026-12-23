<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('css\style.css')?>">
    <style>
        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            line-height: 1.4;
            word-break: break-word;
            box-sizing: border-box;
            width: 100%;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
            flex: 1;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .close-btn {
            cursor: pointer;
            font-weight: bold;
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
        }

        @media (max-width: 480px) {
            .alert {
                padding: 10px 12px;
                font-size: 13px;
            }
            .close-btn {
                font-size: 18px;
            }
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 40px;
            box-sizing: border-box;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            padding: 0;
            margin: 0;
            width: auto;
            cursor: pointer;
            color: #666;
            display: flex;
            align-items: center;
        }

        .toggle-password:hover {
            color: #333;
            background: none;
        }
    </style>
</head>
<body>
    <div class="nav">
    <div class="left">
        EMPLOYEE RECORDS
    </div>
    <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <span><?= esc(session()->getFlashdata('success')) ?></span>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <span><?= esc(session()->getFlashdata('error')) ?></span>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <span class="close-btn" onclick="this.parentElement.remove()">&times;</span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-msg">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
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