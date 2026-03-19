<?php
include 'includes/db.php';
session_start();

if(isset($_SESSION['user_id'])){
    header('Location: profile.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $mysqli->query("SELECT * FROM users WHERE email='$email'");
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: profile.php'); 
            exit;
        } else {
            $message = 'Неверный пароль';
        }
    } else {
        $message = 'Пользователь не найден';
    }
}

include 'includes/header.php';
?>

<main>
<h2>Вход</h2>
<form method="post">
    <label>Email: <input type="email" name="email" required></label>
    <label>Пароль: <input type="password" name="password" required></label>
    <button type="submit">Войти</button>
</form>
<p style="color:red;"><?php echo $message; ?></p>
</main>

<?php include 'includes/footer.php'; ?>