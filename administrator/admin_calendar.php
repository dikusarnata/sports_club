
<?php
session_start();

// Підключення до бази даних.
// Файл db.php має знаходитися в папці api.
require_once __DIR__ . '/../api/db.php';

// TODO: Додай перевірку авторизації адміністратора,
// якщо вона вже реалізована у твоєму проєкті.
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administratör - Träningskalender</title>

    <!-- Підключення Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Підключення іконок Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Підключення власних стилів календаря -->
    <link rel="stylesheet" href="../css/admin_calendar.css">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- ================================================== -->
    <!-- ЗАГОЛОВОК СТОРІНКИ -->
    <!-- ================================================== -->

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <h2 class="mb-0">
            Träningskalender
        </h2>

        <!-- Повернення до адміністративної панелі -->
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Tillbaka till administrationen
        </a>

    </div>


    <!-- ================================================== -->
    <!-- ОСНОВНИЙ КАЛЕНДАР -->
    <!-- ================================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <!-- Заголовок календаря та кнопки створення -->
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

                <h4 class="mb-0">
                    Klubbens kalender
                </h4>

                <div class="d-flex flex-wrap gap-2">

                    <!-- Кнопка створення події -->
                    <button
                        type="button"
                        class="btn btn-primary"
                        id="createCalendarEventBtn"
                    >
                        <i class="bi bi-star"></i>
                        Skapa evenemang
                    </button>

                    <!-- Кнопка відкриття форми створення тренування -->
                    <button
                        type="button"
                        class="btn btn-success"
                        id="createCalendarTrainingBtn"
                    >
                        <i class="bi bi-calendar-plus"></i>
                        Skapa träning
                    </button>

                    <!-- Кнопка відкриття форми створення матчу -->
                    <button
                        type="button"
                        class="btn btn-warning"
                        id="createCalendarMatchBtn"
                    >
                        <i class="bi bi-trophy"></i>
                        Skapa match
                    </button>

                </div>

            </div>


            <!-- ================================================== -->
            <!-- ВИБІР РОКУ ТА МІСЯЦЯ -->
            <!-- ================================================== -->

            <div class="row align-items-end mb-3">

                <!-- Вибір року -->
                <div class="col-md-3">

                    <label for="calendarYear" class="form-label">
                        År
                    </label>

                    <select
                        id="calendarYear"
                        class="form-select"
                    ></select>

                </div>

                <!-- Вибір місяця -->
                <div class="col-md-3">

                    <label for="calendarMonth" class="form-label">
                        Månad
                    </label>

                    <select
                        id="calendarMonth"
                        class="form-select"
                    >
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Mars</option>
                        <option value="4">April</option>
                        <option value="5">Maj</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Augusti</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>

                </div>

                <!-- Кнопки навігації календарем -->
                <div class="col-md-6 mt-3 mt-md-0">

                    <div class="d-flex flex-wrap gap-2">

                        <!-- Перехід до попереднього місяця -->
                        <button
                            id="calendarPrev"
                            type="button"
                            class="btn btn-outline-primary"
                        >
                            <i class="bi bi-chevron-left"></i>
                            Föregående
                        </button>

                        <!-- Перехід до поточного дня -->
                        <button
                            id="calendarToday"
                            type="button"
                            class="btn btn-primary"
                        >
                            Idag
                        </button>

                        <!-- Перехід до наступного місяця -->
                        <button
                            id="calendarNext"
                            type="button"
                            class="btn btn-outline-primary"
                        >
                            Nästa
                            <i class="bi bi-chevron-right"></i>
                        </button>

                    </div>

                </div>

            </div>


            <!-- Повідомлення календаря -->
            <div
                id="calendarMessage"
                class="alert alert-info d-none"
                role="alert"
            ></div>


            <!-- Назва поточного місяця -->
            <h4
                id="calendarHeading"
                class="text-center mb-3"
            ></h4>


            <!-- ================================================== -->
            <!-- ТАБЛИЦЯ КАЛЕНДАРЯ -->
            <!-- ================================================== -->

            <div class="table-responsive">

                <table class="table calendar-table">

                    <thead>
                        <tr>
                            <th>Mån</th>
                            <th>Tis</th>
                            <th>Ons</th>
                            <th>Tor</th>
                            <th>Fre</th>
                            <th>Lör</th>
                            <th>Sön</th>
                        </tr>
                    </thead>

                    <!-- JavaScript автоматично заповнює дні календаря -->
                    <tbody id="calendarDays"></tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ================================================== -->
    <!-- АКТИВНОСТІ ВИБРАНОГО ДНЯ -->
    <!-- ================================================== -->

    <div class="card shadow-sm">

        <div class="card-body">

            <!-- Заголовок вибраного дня -->
            <h4 id="selectedDateHeading">
                Välj en dag
            </h4>

            <hr>

            <!-- Тут JavaScript показує тренування, матчі та події -->
            <div id="calendarEvents">
                Välj en dag för att se aktiviteter.
            </div>

        </div>

    </div>

</div>


<!-- ================================================== -->
<!-- МОДАЛЬНЕ ВІКНО СТВОРЕННЯ ТРЕНУВАННЯ -->
<!-- ================================================== -->

<div
    class="modal fade"
    id="createTrainingModal"
    tabindex="-1"
    aria-labelledby="createTrainingModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <!-- Заголовок модального вікна -->
            <div class="modal-header">

                <h5 class="modal-title" id="createTrainingModalLabel">
                    <i class="bi bi-calendar-plus"></i>
                    Skapa träning
                </h5>

                <!-- Кнопка закриття -->
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Stäng"
                ></button>

            </div>


            <!-- Основна частина форми -->
            <div class="modal-body">

                <!-- Тут JavaScript показує помилки збереження -->
                <div
                    id="newTrainingError"
                    class="alert alert-danger d-none"
                    role="alert"
                ></div>


                <!-- Форма створення тренування -->
                <form id="createTrainingForm">

                    <div class="row">

                        <!-- Назва тренування -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingName" class="form-label">
                                Träningens namn *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newTrainingName"
                                placeholder="Ange träningens namn"
                                required
                            >

                        </div>


                        <!-- Категорія тренування -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingCategory" class="form-label">
                                Kategori *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newTrainingCategory"
                                placeholder="Exempel: Fotboll"
                                required
                            >

                        </div>


                        <!-- Дата тренування -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingDate" class="form-label">
                                Datum *
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="newTrainingDate"
                                required
                            >

                        </div>


                        <!-- Час тренування -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingTime" class="form-label">
                                Tid *
                            </label>

                            <input
                                type="time"
                                class="form-control"
                                id="newTrainingTime"
                                required
                            >

                        </div>


                        <!-- Максимальна кількість учасників -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingMax" class="form-label">
                                Max antal deltagare
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="newTrainingMax"
                                min="1"
                                value="20"
                                placeholder="Exempel: 20"
                            >

                        </div>


                        <!-- Місце проведення тренування -->
                        <div class="col-md-6 mb-3">

                            <label for="newTrainingPlace" class="form-label">
                                Plats
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newTrainingPlace"
                                placeholder="Ange plats"
                            >

                        </div>


                        <!-- Вибір однієї або декількох команд -->
                        <div class="col-12 mb-3">

                            <label for="newTrainingTeams" class="form-label">
                                Välj lag *
                            </label>

                            <select
                                class="form-select"
                                id="newTrainingTeams"
                                multiple
                                required
                            ></select>

                            <small class="text-muted">
                                Håll Ctrl (Windows) eller Cmd (Mac) för att välja flera lag.
                            </small>

                        </div>

                    </div>

                </form>

            </div>


            <!-- Кнопки в нижній частині модального вікна -->
            <div class="modal-footer">

                <!-- Закрити форму без збереження -->
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Avbryt
                </button>

                <!--
                    КНОПКА ЗБЕРЕЖЕННЯ ТРЕНУВАННЯ.

                    Важливо:
                    ID saveNewTrainingButton має точно збігатися
                    з ID кнопки, який використовується в admin_calendar.js.
                -->
                <button
                    type="button"
                    class="btn btn-primary"
                    id="saveNewTrainingButton"
                >
                    <i class="bi bi-save"></i>
                    Spara träning
                </button>

            </div>

        </div>

    </div>

</div>


<!-- ================================================== -->
<!-- МОДАЛЬНЕ ВІКНО СТВОРЕННЯ МАТЧУ -->
<!-- ================================================== -->

<div
    class="modal fade"
    id="createMatchModal"
    tabindex="-1"
    aria-labelledby="createMatchModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <!-- Заголовок модального вікна -->
            <div class="modal-header">

                <h5 class="modal-title" id="createMatchModalLabel">
                    <i class="bi bi-trophy"></i>
                    Skapa match
                </h5>

                <!-- Кнопка закриття -->
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Stäng"
                ></button>

            </div>


            <!-- Основна частина форми -->
            <div class="modal-body">

                <!-- Тут JavaScript показує помилки -->
                <div
                    id="newMatchError"
                    class="alert alert-danger d-none"
                    role="alert"
                ></div>


                <!-- Форма створення матчу -->
                <form id="createMatchForm">

                    <div class="row">

                        <!-- Наша команда -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchHomeTeam" class="form-label">
                                Vårt lag *
                            </label>

                            <select
                                class="form-select"
                                id="newMatchHomeTeam"
                                required
                            >
                                <option value="">
                                    Välj lag
                                </option>
                            </select>

                        </div>


                        <!-- Команда суперника -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchOpponent" class="form-label">
                                Motståndare *
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newMatchOpponent"
                                placeholder="Motståndarens namn"
                                required
                            >

                        </div>


                        <!-- Дата матчу -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchDate" class="form-label">
                                Datum *
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="newMatchDate"
                                required
                            >

                        </div>


                        <!-- Час матчу -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchTime" class="form-label">
                                Tid *
                            </label>

                            <input
                                type="time"
                                class="form-control"
                                id="newMatchTime"
                                required
                            >

                        </div>


                        <!-- Місце проведення матчу -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchPlace" class="form-label">
                                Plats
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newMatchPlace"
                                placeholder="Ange plats"
                            >

                        </div>


                        <!-- Назва змагання -->
                        <div class="col-md-6 mb-3">

                            <label for="newMatchCompetition" class="form-label">
                                Tävling
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="newMatchCompetition"
                                placeholder="Exempel: Serie"
                            >

                        </div>


                        <!-- Додаткова інформація про матч -->
                        <div class="col-12 mb-3">

                            <label for="newMatchNotes" class="form-label">
                                Beskrivning / Anteckningar
                            </label>

                            <textarea
                                class="form-control"
                                id="newMatchNotes"
                                rows="3"
                                placeholder="Ytterligare information..."
                            ></textarea>

                        </div>

                    </div>

                </form>

            </div>


            <!-- Кнопки нижньої частини форми -->
            <div class="modal-footer">

                <!-- Закрити форму -->
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Avbryt
                </button>

                <!-- Кнопка збереження матчу -->
                <button
                    type="button"
                    class="btn btn-primary"
                    id="saveNewMatchButton"
                >
                    <i class="bi bi-save"></i>
                    Spara match
                </button>

            </div>

        </div>

    </div>

</div>


<!-- ================================================== -->
<!-- ПІДКЛЮЧЕННЯ JAVASCRIPT -->
<!-- ================================================== -->

<!-- Bootstrap JavaScript: необхідний для роботи модальних вікон -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Основний JavaScript календаря -->
<script src="../js/admin_calendar.js"></script>

</body>
</html>
