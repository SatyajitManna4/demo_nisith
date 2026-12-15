<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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

<form action="<?= site_url('store/')?>" method="post">
    <?= csrf_field()?>

    <label>NAME:</label>
    <input type="text" name="name" id="" required>
    <br><br>

    <label>EMAIL:</label>
    <input type="email" name="email" id=""  required>
    <br><br>


    <label>PHONE:</label>
    <input type="text" name="phone" pattern="[0-9]{10}" id=""  required>
    <br><br>

    <label>DESIGNATION:</label>
    <input type="text" name="designation" id=""  required>
    <br><br>

    <label>SALARY:</label>
    <input type="text" name="salary" step="0.01" id=""  required>
    <br><br>

    <label>ACCESS LEVEL:</label>
    <select name="access_level" id=""  required>
        <option value="">Select Access Level</option>
        <option value="ADMIN">ADMIN</option>
        <option value="MANAGER">MANAGER</option>
        <option value="EMPLOYEE">EMPLOYEE</option>
    </select>
    <br><br>

    <label>STATUS:</label>
    <select name="status" id=""  required>
        <option value="active">ACTIVE</option>
        <option value="inactive">INACTIVE</option>
    </select>
    <br><br>

    <button type="submit">SAVE DATA</button>
</form>
    
</body>
</html>