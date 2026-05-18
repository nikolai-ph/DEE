<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Водить.РФ</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">Главная</a>
            <a class="nav-link" href="reg.php">Регистрация</a>
        </div>
    </div>
</nav>

<main class="page-wrapper">
    <div class="card main-card form-card">
        <div class="card-body p-4">
            <h1 class="h3 text-center mb-4">Вход</h1>

            <form action="../server/login_hand.php" method="POST">
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" id="login" name="login" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-control">
                </div>

                <input type="submit" class="btn btn-primary w-100" value="Войти">
                <p class="text-center mt-3 mb-0">Еще не зарегистрированы? <a href="reg.php">Регистрация</a></p>
            </form>

            <div class="mt-3">
                <?php
                $error = $_GET['error'] ?? '';//$error = $_GET['error'] ? $_GET['error'] : '';
                switch ($error) {
                    case 'noUser':
                        echo '<div class="alert alert-danger text-center">Неверный логин</div>';
                        break;
                    case 'passErr':
                        echo '<div class="alert alert-danger text-center">Неверный пароль</div>';
                        break;
                    case 'empty':
                        echo '<div class="alert alert-warning text-center">Заполните все поля</div>';
                        break;
                    case 'server':
                        echo '<div class="alert alert-danger text-center">Ошибка сервера. Попробуйте позже</div>';
                        break;
                }
                ?>
            </div>
        </div>
    </div>
</main>

<script src="../assets/js/menu.js"></script>
</body>
</html>
