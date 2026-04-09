<nav class="left-menu">
    <p class="menu-title">Меню</p>
    <ul>
        <li><a href="index.php" class="menu-link active">🏠 Головна</a></li>
        <li><a href="index.php?action=about" class="menu-link">ℹ️ Про сайт</a></li>
        <li><a href="index.php?action=registration" class="menu-link">📝 Реєстрація</a></li>

        <?php if (empty($_SESSION['user_id'])): ?>
            <!-- Тільки для гостей (неавторизованих) -->
            <li><a href="index.php?action=login" class="menu-link">🔐 Увійти</a></li>
        <?php else: ?>
            <!-- Тільки для авторизованих користувачів -->
            <li>
                <a href="index.php?action=logout" class="menu-link" style="color: var(--accent);">
                    🚪 Вийти (<?= htmlspecialchars($_SESSION['user_login']) ?>)
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="menu-categories">
        <p class="menu-title">Категорії</p>
        <ul>
            <li><a href="#" class="menu-link">🥗 Салати</a></li>
            <li><a href="#" class="menu-link">🍲 Супи</a></li>
            <li><a href="#" class="menu-link">🍖 М'ясні страви</a></li>
            <li><a href="#" class="menu-link">🎂 Десерти</a></li>
        </ul>
    </div>
</nav>