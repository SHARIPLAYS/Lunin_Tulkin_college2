<?php
require __DIR__ . '/config.php';
require __DIR__ . '/helpers.php';

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = 'SELECT p.*, u.username AS author_name
        FROM publications p
        JOIN users u ON u.id = p.author_id
        WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (p.title LIKE ? OR p.content LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category !== '') {
    $sql .= ' AND p.category = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$publications = $stmt->fetchAll();

$categories = ['Новости', 'Объявления', 'Статьи', 'Акции банка'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог публикаций — Колледж.Банк</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <strong>Колледж.Банк — Модуль публикаций</strong>
    <div>
        <?php if (!empty($_SESSION['user_id'])): ?>
            Пользователь: <b><?= e($_SESSION['username']) ?></b> |
            <a href="create.php">+ Новая публикация</a> |
            <a href="logout.php">Выход</a>
        <?php else: ?>
            <a href="login.php">Вход</a> |
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <h1>Каталог публикаций</h1>
    <?php showFlash(); ?>

    <form method="get" class="filters">
        <input type="text" name="q" placeholder="Поиск по названию/тексту" value="<?= e($search) ?>">
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Найти</button>
        <a href="index.php">Сбросить</a>
    </form>

    <?php if (!$publications): ?>
        <p>Публикаций не найдено.</p>
    <?php endif; ?>

    <div class="grid">
        <?php foreach ($publications as $pub): ?>
            <article class="pub-card">
                <span class="badge"><?= e($pub['category']) ?></span>
                <h2><a href="view.php?id=<?= (int)$pub['id'] ?>"><?= e($pub['title']) ?></a></h2>
                <p class="meta">Автор: <?= e($pub['author_name']) ?> | <?= e($pub['created_at']) ?></p>
                <p><?= e(truncateText($pub['content'], 140)) ?></p>
                <a class="btn" href="view.php?id=<?= (int)$pub['id'] ?>">Читать полностью</a>
            </article>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
