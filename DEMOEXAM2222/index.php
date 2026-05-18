<?php
session_start();
require_once 'server/db.php';

$pays = [];
$machines = [];

try {
    $pays = $pdo->query("SELECT * FROM pay_variants ORDER BY id_pay")->fetchAll();
    $machines = $pdo->query("SELECT * FROM machines ORDER BY id_machine")->fetchAll();
} catch (PDOException $e) {
    $load_error = true;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Водить.РФ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Главная</a>
                <?php if (isset($_SESSION['user_id'], $_SESSION['role'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a class="nav-link" href="views/admin.php">Панель администратора</a>
                    <?php else: ?>
                        <a class="nav-link" href="views/profile.php">Личный кабинет</a>
                    <?php endif; ?>
                    <a class="nav-link" href="server/logout.php">Выход</a>
                <?php else: ?>
                    <a class="nav-link" href="views/login.php">Вход</a>
                    <a class="nav-link" href="views/reg.php">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="page-wrapper">
    <div class="hero-box">
        <h1 class="mb-3">Запись на обучение вождению речного транспорта</h1>
        <p class="mb-0">Выберите транспорт, дату начала обучения и удобный способ оплаты.</p>
    </div>

    <div class="card main-card">
        <div class="card-body p-4">
            <form action="server/add_bid.php" method="POST">
                <div class="mb-3">
                    <label for="machine" class="form-label">Выберите транспорт</label>
                    <select name="machine" id="machine" class="form-select" required>
                        <option value="0">Выберите транспорт</option>
                        <?php foreach ($machines as $m): ?>
                            <option value="<?= h($m['id_machine']) ?>"><?= h($m['machine_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Укажите желаемую дату начала обучения</label>
                    <input type="date" name="date" id="date" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label for="pay" class="form-label">Выберите способ оплаты</label>
                    <select name="pay" id="pay" class="form-select" required>
                        <option value="0">Выберите способ оплаты</option>
                        <?php foreach ($pays as $p): ?>
                            <option value="<?= h($p['id_pay']) ?>"><?= h($p['variant']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <input type="submit" class="btn btn-primary btn-lg" value="Подать заявку">
            </form>

            <div class="mt-4">
                <?php
                $event = $_GET['event'] ?? '';
                switch ($event) {
                    case 'reg_success': echo '<div class="alert alert-success">Регистрация прошла успешно</div>'; break;
                    case 'bid_confirm': echo '<div class="alert alert-success">Заявка создана</div>'; break;
                    case 'bid_bad': echo '<div class="alert alert-danger">Заполните все данные заявки корректно</div>'; break;
                    case 'server_error': echo '<div class="alert alert-danger">Ошибка сервера</div>'; break;
                    case 'no_user': echo '<div class="alert alert-warning">Пожалуйста, авторизуйтесь или создайте аккаунт</div>'; break;
                }
                ?>
            </div>
        </div>
    </div>
</main>

<footer class="footer">&copy; Водить.РФ</footer>
<script src="assets/js/menu.js"></script>
</body>
</html>
