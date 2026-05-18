<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('location: ../index.php');
    exit;
}
include '../server/admin_hand.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Водить.РФ</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">Назад</a>
            <a class="nav-link" href="../server/logout.php">Выйти</a>
        </div>
    </div>
</nav>

<main class="page-wrapper">
    <h1 class="mb-4">Панель администратора</h1>

    <?php
    $event = $_GET['event'] ?? '';
    switch ($event) {
        case 'changeStatus': echo '<div class="alert alert-success">Статус успешно изменен</div>'; break;
        case 'errorStatus': echo '<div class="alert alert-danger">Ошибка смены статуса</div>'; break;
    }
    ?>

    <?php if (count($all_bids) === 0): ?>
        <div class="alert alert-info">Заявок пока нет</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($all_bids as $ab): ?>
            <?php
            switch ($ab['status']) {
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
                            <h3 class="h5 mb-0">Заявка №<?= h($ab['application_id']) ?></h3>
                            <span class="badge text-bg-primary"><?= h($status) ?></span>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Курс:</b> <?= h($ab['machine_name']) ?></p>
                                <p><b>Дата начала:</b> <?= h($ab['date_start']) ?></p>
                                <p><b>Вид оплаты:</b> <?= h($ab['pay_variant']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><b>ФИО:</b> <?= h($ab['FIO']) ?></p>
                                <p><b>Телефон:</b> <?= h($ab['phone']) ?></p>
                                <p><b>Почта:</b> <?= h($ab['email']) ?></p>
                            </div>
                        </div>

                        <h4 class="h6 mt-3">Изменить статус</h4>
                        <div class="status-links">
                            <a class="btn btn-outline-secondary btn-sm" href="../server/admin_hand.php?status=new&id=<?= h($ab['application_id']) ?>">Новая</a>
                            <a class="btn btn-outline-primary btn-sm" href="../server/admin_hand.php?status=processing&id=<?= h($ab['application_id']) ?>">Идет обучение</a>
                            <a class="btn btn-outline-success btn-sm" href="../server/admin_hand.php?status=done&id=<?= h($ab['application_id']) ?>">Обучение завершено</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="footer">&copy; Водить.РФ</footer>
<script src="../assets/js/menu.js"></script>
</body>
</html>
