<?php
include 'includes/db.php';
session_start();

$message = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $msg = htmlspecialchars($_POST['message']);

    // Для прототипа просто показываем alert через JS
    $message = "Сообщение от $name успешно отправлено!";
}
?>

<?php include 'includes/header.php'; ?>
<main>
<h2>Свяжитесь с нами</h2>

<form class="contact-form" method="post">
    <label>Имя: <input type="text" name="name" required></label>
    <label>Email: <input type="email" name="email" required></label>
    <label>Сообщение: <textarea name="message" required></textarea></label>
    <button type="submit">Отправить</button>
</form>

<?php if($message): ?>
    <p class="success"><?php echo $message; ?></p>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>