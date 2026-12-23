<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #333;
            font-size: 22px;
            text-align: center;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 11px 12px;
            margin-bottom: 18px;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            color: #333;
            background-color: #fafafa;
            transition: border-color 0.2s, background-color 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #4CAF50;
            background-color: #ffffff;
            outline: none;
        }

        button[type="submit"] {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 13px;
            margin-top: 6px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        button[type="submit"]:hover {
            background-color: #43a047;
        }

        .alert {
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            margin-left: 15px;
        }

        .validation-errors {
            background-color: #fdecea;
            color: #b71c1c;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .validation-errors ul {
            margin: 0;
            padding-left: 18px;
        }
    </style>
</head>

<body>

    


    <form action="<?= site_url('store/') ?>" method="post">
        <?= csrf_field() ?>

        <h2>Add Employee</h2>

        <?php if (isset($validation)): ?>
        <div class="validation-errors">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

        <label>NAME</label>
        <input type="text" name="name" placeholder="Enter full name" required>

        <label>EMAIL</label>
        <input type="email" name="email" placeholder="name@gmail.com" required>

        <label>PHONE</label>
        <input type="text" name="phone" pattern="[0-9]{10}" placeholder="10-digit mobile number" required>

        <label>DESIGNATION</label>
        <!-- <input type="text" name="designation" placeholder="Software Developer" required> -->
        <select name="designation" required>
            <option value="">Select A Designation</option>
            <option value="tester">Software Tester</option>
            <option value="developer">Software Developer</option>
            <option value="lead">Lead</option>
        </select>


        <label>SALARY</label>
        <input type="text" name="salary" step="0.01" placeholder="e.g. 50000.00" required>

        <label>ACCESS LEVEL</label>
        <select name="access_level" required>
            <option value="">Select Access Level</option>
            <option value="ADMIN">ADMIN</option>
            <option value="MANAGER">MANAGER</option>
            <option value="EMPLOYEE">EMPLOYEE</option>
        </select>

        <label>STATUS</label>
        <select name="status" required>
            <option value="active">ACTIVE</option>
            <option value="inactive">INACTIVE</option>
        </select>

        <button type="submit">SAVE DATA</button>
    </form>

</body>

</html>