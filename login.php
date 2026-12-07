

<?php
// ======================================
// SPORTS CLUB
// Huvudsida - Inloggning
// ======================================

// Підключення до бази даних
require_once __DIR__ . '/config.php';

?>

<!DOCTYPE html>
<html lang="sv">

<head>

    <!-- Налаштування сторінки -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Назва сайту -->
    <title>SPORTS CLUB - Logga in</title>

    <!-- Bootstrap 5.3 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Підключення власного CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ======================================
     ОСНОВНИЙ КОНТЕЙНЕР
====================================== -->

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">

    <div class="container">

        <!-- Рядок Bootstrap -->
        <div class="row justify-content-center">

            <!-- Колонка форми входу -->
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">

                <!-- Блок авторизації -->
                <div class="login-box bg-white shadow rounded-4 p-4 p-md-5">

                    <!-- ======================================
                         ЛОГОТИП ТА НАЗВА
                    ====================================== -->

                    <div class="text-center mb-4">

                        <div class="logo-icon mb-2">
                            🏆
                        </div>

                        <h1 class="fw-bold">
                            SPORTS CLUB
                        </h1>

                        <p class="text-secondary">
                            Sportklubbens informationssystem
                        </p>

                    </div>

                    <!-- Заголовок -->
                    <h3 class="text-center mb-4">
                        Logga in
                    </h3>


                    <!-- ======================================
                         ФОРМА АВТОРИЗАЦІЇ
                    ====================================== -->

                    <form action="login.php" method="POST">

                        <div class="row g-3">

                            <!-- ЛОГІН -->
                            <div class="col-12">

                                <label for="login" class="form-label">
                                    Användarnamn eller e-postadress
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="login"
                                    name="login"
                                    placeholder="Ange ditt användarnamn"
                                    required
                                >

                            </div>


                            <!-- ПАРОЛЬ -->
                            <div class="col-12">

                                <label for="password" class="form-label">
                                    Lösenord
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Ange ditt lösenord"
                                    required
                                >

                            </div>


                            <!-- ======================================
                                 ВИБІР РОЛІ
                            ====================================== -->

                            <div class="col-12">

                                <label class="form-label">
                                    Välj din roll:
                                </label>

                                <div class="row g-2">

                                    <!-- Роль 1: Адміністратор -->
                                    <div class="col-6">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="role"
                                            id="admin"
                                            value="admin"
                                            required
                                        >

                                        <label
                                            class="btn btn-outline-success w-100 role-btn"
                                            for="admin"
                                        >
                                            Administratör
                                        </label>

                                    </div>


                                    <!-- Роль 2: Тренер -->
                                    <div class="col-6">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="role"
                                            id="trainer"
                                            value="trainer"
                                        >

                                        <label
                                            class="btn btn-outline-success w-100 role-btn"
                                            for="trainer"
                                        >
                                            Tränare
                                        </label>

                                    </div>


                                    <!-- Роль 3: Батьки -->
                                    <div class="col-6">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="role"
                                            id="parent"
                                            value="parent"
                                        >

                                        <label
                                            class="btn btn-outline-success w-100 role-btn"
                                            for="parent"
                                        >
                                            Förälder
                                        </label>

                                    </div>


                                    <!-- Роль 4: Учасник -->
                                    <div class="col-6">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="role"
                                            id="participant"
                                            value="participant"
                                        >

                                        <label
                                            class="btn btn-outline-success w-100 role-btn"
                                            for="participant"
                                        >
                                            Deltagare
                                        </label>

                                    </div>

                                </div>

                            </div>


                            <!-- ======================================
                                 КНОПКА ВХОДУ
                            ====================================== -->

                            <div class="col-12 d-grid mt-4">

                                <button
                                    type="submit"
                                    class="btn btn-success btn-lg"
                                >
                                    LOGGA IN
                                </button>

                            </div>

                        </div>

                    </form>


                    <!-- ======================================
                         ФУТЕР
                    ====================================== -->

                    <div class="text-center mt-4">

                        <small class="text-secondary">
                            © 2026 SPORTS CLUB
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/login.js"></script>
</body>
</html>
