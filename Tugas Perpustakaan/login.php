<!DOCTYPE html>
<!--
   Nama: Afrizal Nur Ditya
   NIM: 250202097
    Kelas: TI 2D
-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <h1>Form Login</h1>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" maxlength="50" autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" maxlength="50" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>