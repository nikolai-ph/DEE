<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Водить.РФ</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">Главная</a>
            <a class="nav-link" href="login.php">Вход</a>
        </div>
    </div>
</nav>

<main class="page-wrapper">
    <div class="card main-card form-card">
        <div class="card-body p-4">
            <h1 class="h3 text-center mb-4">Регистрация</h1>

            <form action="../server/reg_hand.php" method="POST">
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" id="login" name="login" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="fio" class="form-label">Ваше ФИО</label>
                    <input type="text" id="fio" name="fio" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="burn_date" class="form-label">Дата рождения</label>
                    <input type="date" id="burn_date" name="burn_date" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Номер телефона</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+7(999) 999-99-99">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Почта</label>
                    <input type="email" id="email" name="email" class="form-control">
                </div>

                <input type="submit" class="btn btn-primary w-100" value="Создать пользователя">
                <p class="text-center mt-3 mb-0">Есть аккаунт? <a href="login.php">Войти</a></p>
            </form>

            <div class="mt-3">
                <?php
                $error = $_GET['error'] ?? '';//$error = $_GET['error']?$_GET['error']:'';
                switch ($error){
                    case 'empty':
                        echo '<div class="alert alert-warning">Заполните все поля</div>';
                        break;
                    case 'nameLen':
                        echo '<div class="alert alert-danger">Логин должен быть не короче 6 символов и содержать только латинские буквы и цифры</div>';
                        break;
                    case 'passLen':
                        echo '<div class="alert alert-danger">Пароль должен быть не короче 8 символов</div>';
                        break;
                    case 'email':
                        echo '<div class="alert alert-danger">Неверный формат почты</div>';
                        break;
                    case 'phone':
                        echo '<div class="alert alert-danger">Неверный формат телефона</div>';
                        break;
                    case 'unic_login':
                        echo '<div class="alert alert-danger">Такой логин уже занят</div>';
                        break;
                    case 'server':
                        echo '<div class="alert alert-danger">Ошибка сервера. Попробуйте позже</div>';
                        break;
                    case 'fio':
                        echo '<div class="alert alert-danger">Поле ФИО заполнено неверно</div>';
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
