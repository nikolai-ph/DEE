<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'user') {
    header('location: ../index.php?event=no_user');
    exit;
}
require_once '../server/user_bids.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Водить.РФ</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">Главная</a>
            <a class="nav-link" href="profile.php">Личный кабинет</a>
            <a class="nav-link" href="../server/logout.php">Выход</a>
        </div>
    </div>
</nav>

<main class="page-wrapper">
    <h1 class="mb-4">Личный кабинет</h1>

    <?php
    $event = $_GET['event'] ?? '';
    switch ($event) {
        case 'error': echo '<div class="alert alert-danger">Отзыв можно оставить только к своей завершенной заявке</div>'; break;
        case 'errorFeedback': echo '<div class="alert alert-warning">Заполните текст отзыва</div>'; break;
        case 'success': echo '<div class="alert alert-success">Спасибо за ваш отзыв</div>'; break;
        case 'server_error': echo '<div class="alert alert-danger">Ошибка сервера. Попробуйте позже</div>'; break;
    }
    ?>

    <?php if (count($user_applications) !== 0): ?>
        <div class="row g-4">
            <?php foreach ($user_applications as $ua): ?>
                <?php
                switch ($ua['status']) {
                    case 'new': $status = 'Новая'; break;
                    case 'processing': $status = 'Идет обучение'; break;
                    case 'done': $status = 'Обучение завершено'; break;
                    default: $status = 'Неизвестно';
                }
                ?>
                <div class="col-12">
                    <div class="card bid-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                                <h3 class="h5 mb-0">Заявка №<?= h($ua['id']) ?></h3>
                                <span class="badge text-bg-primary"><?= h($status) ?></span>
                            </div>

                            <p><b>Транспорт:</b> <?= h($ua['machine_name']) ?></p>
                            <p><b>Дата начала:</b> <?= h($ua['date_start']) ?></p>
                            <p><b>Вид оплаты:</b> <?= h($ua['pay_variant']) ?></p>

                            <?php if ($ua['status'] === 'done'): ?>
                                <div class="feedback mt-4">
                                    <h4 class="h6">Поделитесь впечатлениями об обучении</h4>
                                    <form action="../server/feedback.php" method="POST">
                                        <input type="hidden" name="app_id" value="<?= h($ua['id']) ?>">
                                        <textarea name="text" id="text" class="form-control mb-3" required></textarea>
                                        <input type="submit" class="btn btn-primary" value="Оставить отзыв">
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">У вас еще нет заявок</div>
    <?php endif; ?>
</main>

<footer class="footer">&copy; Водить.РФ</footer>
<script src="../assets/js/menu.js"></script>
</body>
</html>
