<?php
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Будь ласка, заповніть всі поля.';
    } else {
        $stmt = $conn->prepare('SELECT id, login, password, admin FROM users WHERE login = ?');
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['is_admin']   = (bool)$user['admin'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'Невірний логін або пароль.';
        }
    }
}
?>

<h1 class="page-title">Увійти</h1>

<?php if ($error): ?>
    <div class="alert-errors">
        <p class="alert-title">⚠️ <?= htmlspecialchars($error) ?></p>
    </div>
<?php endif; ?>

<form action="index.php?action=login" method="POST" class="reg-form" novalidate>

    <div class="form-group">
        <label for="login">Логін <span class="required">*</span></label>
        <input
            type="text"
            id="login"
            name="login"
            value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
            placeholder="Введіть логін"
            autocomplete="username"
        >
    </div>

    <div class="form-group">
        <label for="password">Пароль <span class="required">*</span></label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Введіть пароль"
            autocomplete="current-password"
        >
    </div>

    <button type="submit" class="btn-submit">🔐 Увійти</button>

</form>

<p style="margin-top: 16px; font-size: 0.95rem; color: var(--text-muted);">
    Ще немає акаунту?
    <a href="index.php?action=registration" style="color: var(--accent); font-weight: 700;">Зареєструватись</a>
</p>
