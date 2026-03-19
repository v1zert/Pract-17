<?php
include 'includes/db.php';
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])){
    session_destroy();
    $_SESSION = [];
    header('Location: login.php'); 
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? null;

include 'includes/header.php';
?>

<main>
<h2>Профиль пользователя</h2>

<?php if($user_id): ?>
    <p>Имя: <strong><?php echo htmlspecialchars($username); ?></strong></p>
    <p>Email: <strong>user@example.com</strong></p>

    <form method="post">
        <button type="submit" name="logout">Выйти</button>
    </form>
<?php else: ?>
    <p>Вы не авторизованы.</p>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>