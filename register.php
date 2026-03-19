<?php
include 'includes/db.php';
session_start(); 

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $mysqli->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $message = 'Пользователь с таким email уже существует';
    } else {
        $mysqli->query("INSERT INTO users (username, email, password) VALUES ('$username','$email','$password')");

        header('Location: login.php');
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>
<main>
<h2>Регистрация</h2>
<form method="post">
    <label>Имя: <input type="text" name="username" required></label>
    <label>Email: <input type="email" name="email" required></label>
    <label>Пароль: <input type="password" name="password" required></label>
    <button type="submit">Зарегистрироваться</button>
</form>
<p style="color:red;"><?php echo $message; ?></p>
</main>
<?php include 'includes/footer.php'; ?>