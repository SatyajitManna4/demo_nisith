<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup</title>
    <style>
form {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

label {display: block;}

input[type=text]{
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
    <h1>SIGNUP PAGE</h1>
    <form action="<?= site_url('register/')?>" method="post">
        <?= csrf_field()?>
        <label for="">NAME</label>
        <input type="name" name="name" placeholder="jon doe" required id="">
        <br><br>

        <label for="">EMAIL</label>
        <input type="email" name="email" placeholder="xyz@gmail.com" required id="">
        <br><br>

        <label for="">PASSWORD</label>
        <input type="password" name="password" placeholder="password" required id="">
        <br><br>
        <button type="submit">SIGNUP</button>
    </form>
</body>
</html>