<?php
$errors = [];
$values = [
    'login'     => '',
    'email'     => '',
    'birthdate' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login     = trim($_POST['login'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $email     = trim($_POST['email'] ?? '');
    $birthdate = trim($_POST['birthdate'] ?? '');

    $values['login']     = $login;
    $values['email']     = $email;
    $values['birthdate'] = $birthdate;

    if (!preg_match('/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ0-9_\-]{4,}$/u', $login)) {
        $errors['login'] = 'Логін має містити не менше 4 символів. Дозволені: літери, цифри, _ та -.';
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{7,}$/', $password)) {
        $errors['password'] = 'Пароль має містити не менше 7 символів, великі та малі латинські літери і цифри.';
    }

    if ($password !== $password2) {
        $errors['password2'] = 'Паролі не співпадають.';
    }

    if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email)) {
        $errors['email'] = 'Введіть коректну електронну адресу.';
    }


    if (!preg_match('/^(\d{2}\.\d{2}\.\d{4}|\d{4}-\d{2}-\d{2}|\d{2}\/\d{2}\/\d{4})$/', $birthdate)) {
        $errors['birthdate'] = 'Введіть дату в одному з форматів: 26.10.1985, 1985-10-26 або 10/26/1985.';
    } else {

        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthdate, $m)) {
  
            [$_, $day, $month, $year] = $m;
        } elseif (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $birthdate, $m)) {
    
            [$_, $year, $month, $day] = $m;
        } else {
      
            preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $birthdate, $m);
            [$_, $month, $day, $year] = $m;
        }

        $day   = (int)$day;
        $month = (int)$month;
        $year  = (int)$year;

        if ($month < 1 || $month > 12) {
            $errors['birthdate'] = 'Місяць має бути від 1 до 12.';
        } elseif ($day < 1 || $day > 31) {
            $errors['birthdate'] = 'День має бути від 1 до 31.';
        } elseif (!checkdate($month, $day, $year)) {
            $errors['birthdate'] = 'Введена дата не існує.';
        }
    }

    if (empty($errors['birthdate'])) {
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthdate, $m)) {
            
            $birthdate = "{$m[3]}-{$m[2]}-{$m[1]}";
        } elseif (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $birthdate, $m)) {
            
            $birthdate = "{$m[3]}-{$m[1]}-{$m[2]}";
        }
        
    }

    if (empty($errors)) {
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        'INSERT INTO users (login, password, email, birthdate) VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('ssss', $login, $hashed, $email, $birthdate);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php?action=registration_successful');
    exit;
}
}
?>

<h1 class="page-title">Реєстрація</h1>

<?php if (!empty($errors)): ?>
    <div class="alert-errors">
        <p class="alert-title">⚠️ Будь ласка, виправте наступні помилки:</p>
        <ul>
            <?php foreach ($errors as $field => $msg): ?>
                <li><?= htmlspecialchars($msg) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=registration" method="POST" class="reg-form" novalidate>

    <div class="form-group <?= isset($errors['login']) ? 'has-error' : '' ?>">
        <label for="login">Логін <span class="required">*</span></label>
        <input
            type="text"
            id="login"
            name="login"
            value="<?= htmlspecialchars($values['login']) ?>"
            placeholder="Мінімум 4 символи"
        >
        <?php if (isset($errors['login'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['login']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
        <label for="password">Пароль <span class="required">*</span></label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Мінімум 7 символів"
        >
        <?php if (isset($errors['password'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['password']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['password2']) ? 'has-error' : '' ?>">
        <label for="password2">Повторіть пароль <span class="required">*</span></label>
        <input
            type="password"
            id="password2"
            name="password2"
            placeholder="Введіть пароль ще раз"
        >
        <?php if (isset($errors['password2'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['password2']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
        <label for="email">Електронна пошта <span class="required">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($values['email']) ?>"
            placeholder="example@mail.com"
        >
        <?php if (isset($errors['email'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['birthdate']) ? 'has-error' : '' ?>">
        <label for="birthdate">Дата народження <span class="required">*</span></label>
        <input
            type="text"
            id="birthdate"
            name="birthdate"
            value="<?= htmlspecialchars($values['birthdate']) ?>"
            placeholder="26.10.1985"
        >
        <span class="field-hint">Формати: 26.10.1985 &nbsp;|&nbsp; 1985-10-26 &nbsp;|&nbsp; 10/26/1985</span>
        <?php if (isset($errors['birthdate'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['birthdate']) ?></span>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn-submit">Зареєструватися</button>

</form>