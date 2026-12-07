
<?php
// Підключаємо заголовок сайту
require_once __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administratör – Hammarby Sportklubb</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="page-admin">

<div class="container-fluid p-0">

    <div class="row g-0 flex-nowrap">

        <!-- SIDEBAR -->
        <div class="col-auto hs-sidebar-col">

            <aside id="sidebar" class="offcanvas-lg offcanvas-start hs-sidebar" tabindex="-1" aria-label="Huvudmeny">

                <div class="hs-sidebar__inner">

                    <div class="d-flex justify-content-between align-items-start">

                        <a class="hs-brand" href="index.html">
                            <strong>HAMMARBY</strong>
                            <small>SPORTKLUBB</small>
                        </a>

                        <button type="button" class="btn-close btn-close-white d-lg-none"
                                data-bs-dismiss="offcanvas"
                                data-bs-target="#sidebar"
                                aria-label="Stäng menyn">
                        </button>

                    </div>

                    <nav class="hs-nav" aria-label="Sidor">

                        <a class="hs-nav__link is-active" href="#start">
                            <i class="bi bi-house"></i>Startsida
                        </a>

                        <a class="hs-nav__link" href="#medlemmar">
                            <i class="bi bi-person-badge"></i>Medlemmar
                        </a>

                        <a class="hs-nav__link" href="#lag">
                            <i class="bi bi-people"></i>Lag och tränare
                        </a>

                        <a class="hs-nav__link" href="#kalender">
                            <i class="bi bi-calendar3"></i>Kalender
                        </a>

                        <a class="hs-nav__link" href="#evenemang">
                            <i class="bi bi-star"></i>Evenemang
                        </a>

                        <a class="hs-nav__link" href="#betalningar">
                            <i class="bi bi-credit-card"></i>Betalningar
                        </a>

                    </nav>

                    <nav class="hs-nav" aria-label="Byt roll">

                        <span class="hs-nav__title">Byt roll</span>

                        <a class="hs-nav__link" data-role-link href="admin.html">
                            <i class="bi bi-shield-check"></i>Administratör
                        </a>

                        <a class="hs-nav__link" data-role-link href="lagledare.html">
                            <i class="bi bi-clipboard2-check"></i>Lagledare
                        </a>

                        <a class="hs-nav__link" data-role-link href="tranare.html">
                            <i class="bi bi-stopwatch"></i>Tränare
                        </a>

                        <a class="hs-nav__link" data-role-link href="deltagare.html">
                            <i class="bi bi-person"></i>Deltagare
                        </a>

                        <a class="hs-nav__link" href="index.html">
                            <i class="bi bi-box-arrow-left"></i>Tillbaka till start
                        </a>

                    </nav>

                </div>

            </aside>

        </div>

        <!-- MAIN COLUMN -->
        <div class="col hs-main-col">

            <!-- TOPBAR -->
            <header class="hs-topbar">

                <button class="hs-iconbtn hs-menubtn" type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar"
                        aria-controls="sidebar"
                        aria-label="Öppna menyn">
                    <i class="bi bi-list"></i>
                </button>

                <div class="hs-topbar__title">
                    <strong>Karin Lindström</strong>
                    <small>Administratör</small>
                </div>

                <button class="hs-iconbtn" type="button"
                        aria-label="Notiser"
                        data-msg="Du har inga nya notiser.">
                    <i class="bi bi-bell"></i>
                </button>

            </header>

            <!-- MAIN CONTENT -->
            <main class="hs-content">

                <!-- START -->
                <section id="start" class="hs-section">
<h1 class="hs-title">Klubböversikt</h1>

<p class="hs-sub">
    Välkommen, Karin. Här är läget i klubben.
</p>

 <!-- ACTIONS / ДІЇ / ÅTGÄRDER -->
    <div class="hs-actions">

        <!-- Створити команду / Skapa lag -->
        <button type="button"
                class="hs-btn hs-btn--primary"
                onclick="showCreateTeamForm()">
            <i class="bi bi-plus-lg"></i> Skapa lag
        </button>

      

        <!-- Додати учасника / Lägg till medlem -->
        <button type="button" class="hs-btn"
                onclick="showAddMemberForm()">
            <i class="bi bi-person-plus"></i> Lägg till medlem
        </button>

    </div>


    <!-- CREATE / EDIT TEAM FORM -->
    <!-- Форма створення або редагування команди -->
    <!-- Formulär för att skapa eller redigera lag -->

    <div id="createTeamForm" class="hs-form-panel" style="display:none;">

        <h3>Skapa eller redigera lag</h3>

        <div class="hs-form-grid">

            <!-- ID команди / Lagets ID -->
            <div>
                <label for="teamId">ID</label>
                <input id="teamId" type="number" readonly>
            </div>

            <!-- Назва команди / Lagnamn -->
            <div>
                <label for="teamName">Lagnamn</label>
                <input id="teamName" type="text" placeholder="Ange lagnamn">
            </div>

       <div>
    <label for="teamCoachId">Välj tränare</label>

    <select
        id="teamCoachId"
        name="coach_id"
        required
    >
        <option value="">Välj tränare</option>
    </select>
</div>

            <!-- ID учасників / Medlems-ID -->
            <div>
                <label for="memberIds">Medlems-ID</label>
                <input id="memberIds" type="text" placeholder="Exempel: 101, 102, 103">
            </div>

        </div>

        <!-- Кнопки збереження та закриття / Knappar för att spara och stänga -->
        <div class="hs-form-actions">

            <!-- Зберегти команду / Spara lag -->
            <button type="button" class="hs-btn hs-btn--primary"
                    onclick="handleCreateTeam()">
                Spara lag
            </button>

            <!-- Закрити форму / Stäng formuläret -->
            <button type="button" class="hs-btn"
                    onclick="closeTeamForm()">
                Stäng
            </button>

        </div>
    </div>


    <!-- ADD MEMBER FORM -->
    <!-- Форма додавання учасника -->
    <!-- Formulär för att lägga till medlem -->

    <div id="addMemberForm" class="hs-form-panel" style="display:none;">

        <h3>Lägg till medlem</h3>

        <div class="hs-form-grid">

            <!-- Номер учасника / Medlemsnummer -->
            <div>
                <label for="medlemsnummer">Medlemsnummer</label>
                <input type="text" id="medlemsnummer" class="form-control">
            </div>

            <!-- Ім'я / Förnamn -->
            <div>
                <label for="fornamn">Förnamn</label>
                <input type="text" id="fornamn" class="form-control">
            </div>

            <!-- Прізвище / Efternamn -->
            <div>
                <label for="efternamn">Efternamn</label>
                <input type="text" id="efternamn" class="form-control">
            </div>

            <!-- Рік народження / Födelseår -->
            <div>
                <label for="fodelsear">Födelseår</label>
                <input type="number" id="fodelsear" class="form-control">
            </div>

            <!-- Стать / Kön -->
            <div>
                <label for="kon">Kön</label>
                <input type="text" id="kon" class="form-control">
            </div>

            <!-- Команда / Lag -->
            <div>
                <label for="lag">Lag</label>
                <input type="text" id="lag" class="form-control">
            </div>

            <!-- Дата вступу / Medlem sedan -->
            <div>
                <label for="medlem_sedan">Medlem sedan</label>
                <input type="date" id="medlem_sedan" class="form-control">
            </div>

            <!-- Електронна пошта / E-post -->
            <div>
                <label for="epost">E-post</label>
                <input type="email" id="epost" class="form-control">
            </div>

        </div>

        <!-- Кнопки збереження та скасування / Knappar för att spara och avbryta -->
        <div class="hs-form-actions">

            <!-- Зберегти учасника / Spara medlem -->
            <button type="button" class="hs-btn hs-btn--primary"
                    onclick="saveNewMember()">
                Spara medlem
            </button>

            <!-- Скасувати / Avbryt -->
            <button type="button" class="hs-btn"
                    onclick="document.getElementById('addMemberForm').style.display='none'">
                Avbryt
            </button>

        </div>
    </div>

</section>
<!-- END START SECTION / КІНЕЦЬ ГОЛОВНОЇ СЕКЦІЇ -->


<!-- TEAMS AND COACHES SECTION -->
<!-- СЕКЦІЯ КОМАНД І ТРЕНЕРІВ 111111111111111111111111111111111111111111111111 -->
<!-- SEKTION FÖR LAG OCH TRÄNARE -->

<section id="lag" class="col-12 hs-section">

    <!-- ALL TEAMS / УСІ КОМАНДИ / ALLA LAG -->
    <div class="hs-card mb-4">

        <header class="hs-card__head">

            <h2 class="hs-card__title">Alla lag</h2>

            <!-- Оновити список / Uppdatera lista -->
            <button type="button"
                    class="hs-btn hs-btn--primary"
                    onclick="loadTeams()">
                <i class="bi bi-arrow-clockwise"></i>
                Uppdatera
            </button>

        </header>

        <div class="hs-card__body">

            <!-- Сюди JavaScript завантажує команди -->
            <!-- Här laddar JavaScript in lagen -->
            <div id="teamsList" class="hs-rows">
                <p class="text-muted mb-0">
                    Klicka på Uppdatera för att visa lag.
                </p>
            </div>

        </div>
    </div>


    <!-- COACHES / ТРЕНЕРИ / TRÄNARE -->
    <div class="hs-card">

        <header class="hs-card__head">

            <h2 class="hs-card__title">Tränare</h2>

            <!-- Показати або приховати тренерів / Visa eller dölj tränare -->
            <button type="button"
                    class="hs-toggle"
                    data-toggle
                    aria-expanded="true"
                    aria-label="Visa eller dölj tränare">
                <i class="bi bi-chevron-up"></i>
            </button>

        </header>

        <div class="hs-card__body">

            <!-- Список тренерів / Lista över tränare -->
            <ul class="hs-rows" id="coachesList">
                <li class="text-muted">Laddar tränare...</li>
            </ul>

            <!-- Додати тренера / Lägg till tränare -->
            <button type="button"
                    class="btn btn-primary mt-3"
                    id="addCoachBtn">
                <i class="bi bi-plus-lg"></i>
                Lägg till tränare
            </button>

        </div>
    </div>

</section>





<!-- ФОРМА ДОДАВАННЯ УЧАСНИКА / FORMULÄR FÖR ATT LÄGGA TILL MEDLEM -->
<div id="addMemberFormn" class="hs-form-panel" style="display:none;">

    <h3>Lägg till medlem</h3>

    <div class="hs-form-grid">

        <!-- Номер учасника / Medlemsnummer -->
        <div>
            <label for="medlemsnummer">Medlemsnummer</label>
            <input type="text" id="medlemsnummer" class="form-control">
        </div>

        <!-- Ім'я / Förnamn -->
        <div>
            <label for="fornamn">Förnamn</label>
            <input type="text" id="fornamn" class="form-control">
        </div>

        <!-- Прізвище / Efternamn -->
        <div>
            <label for="efternamn">Efternamn</label>
            <input type="text" id="efternamn" class="form-control">
        </div>

        <!-- Рік народження / Födelseår -->
        <div>
            <label for="fodelsear">Födelseår</label>
            <input type="number" id="fodelsear" class="form-control">
        </div>

        <!-- Стать / Kön -->
        <div>
            <label for="kon">Kön</label>
            <input type="text" id="kon" class="form-control">
        </div>

        <!-- Команда / Lag -->
        <div>
            <label for="lag">Lag</label>
            <input type="text" id="lag" class="form-control">
        </div>

        <!-- Дата вступу до клубу / Medlem sedan -->
        <div>
            <label for="medlem_sedan">Medlem sedan</label>
            <input type="date" id="medlem_sedan" class="form-control">
        </div>

        <!-- Електронна пошта / E-post -->
        <div>
            <label for="epost">E-post</label>
            <input type="email" id="epost" class="form-control">
        </div>

    </div>

    <!-- Кнопки збереження та скасування / Knappar för att spara och avbryta -->
    <div class="hs-form-actions">

        <!-- Зберегти учасника / Spara medlem -->
        <button type="button" class="hs-btn hs-btn--primary"
                onclick="saveNewMember()">
            Spara medlem
        </button>

        <!-- Скасувати / Avbryt -->
        <button type="button" class="hs-btn"
                onclick="document.getElementById('addMemberForm').style.display='none'">
            Avbryt
        </button>

    </div>
</div>


                    <!-- STATISTICS -->
                    <div class="row g-3 mb-3">

                        <div class="col-6 col-xl-3">
                            <div class="hs-stat">
                                <span class="hs-stat__label">Totalt antal medlemmar</span>
                                <span class="hs-stat__value" id="statMembers">0</span>
                                <span class="hs-stat__note">Från MySQL</span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="hs-stat">
                                <span class="hs-stat__label">Antal lag</span>
                                <span class="hs-stat__value" id="statTeams">0</span>
                                <span class="hs-stat__note">Aktiva</span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="hs-stat">
                                <span class="hs-stat__label">Antal tränare</span>
                                <span class="hs-stat__value" id="statCoaches">0</span>
                                <span class="hs-stat__note">Aktiva</span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="hs-stat">
                                <span class="hs-stat__label">Obetalda medlemsavgifter</span>
                                <span class="hs-stat__value" id="statUnpaid">0</span>
                                <span class="hs-stat__note">Att följa upp</span>
                            </div>
                        </div>

                    </div>

                </section>

                <!-- DASHBOARD ROW -->
                <div class="row g-3">



<!-- Coach modal -->
<div class="modal fade" id="coachModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="coachModalTitle">
                    Lägg till tränare
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="coachForm">

                    <input type="hidden" id="coachId">

                    <div class="mb-3">
                        <label for="coachName" class="form-label">
                            Namn
                        </label>
                        <input type="text"
                               class="form-control"
                               id="coachName"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="coachEmail" class="form-label">
                            Email
                        </label>
                        <input type="email"
                               class="form-control"
                               id="coachEmail">
                    </div>

                    <div class="mb-3">
                        <label for="coachPhone" class="form-label">
                            Telefonnummer
                        </label>
                        <input type="tel"
                               class="form-control"
                               id="coachPhone">
                    </div>

                    <div class="mb-3">
                        <label for="coachTeam" class="form-label">
                            Lag
                        </label>
                        <select class="form-select" id="coachTeam">
                            <option value="">Välj lag</option>
                        </select>
                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Avbryt
                </button>

                <button type="button"
                        class="btn btn-primary"
                        id="saveCoachBtn">
                    Spara
                </button>

            </div>

        </div>
    </div>
</div>





<!-- CALENDAR / KALENDER -->
<!-- КАЛЕНДАР / КАЛЕНДАР -->

<section id="kalender" class="col-12 hs-section">

    <div class="hs-card">

        <!-- Заголовок календаря -->
        <header class="hs-card__head">

            <h2 class="hs-card__title">
                Klubbens kalender
            </h2>

        </header>

        <!-- Вміст -->
        <div class="hs-card__body">

            <div class="d-flex flex-column flex-md-row
                        justify-content-between
                        align-items-md-center gap-3">

                <div>

                    <h5>
                        Hantera klubbens kalender
                    </h5>

                    <p class="text-muted mb-0">
                        Här kan du hantera klubbens träningar,
                        matcher och evenemang.
                    </p>

                </div>

                <!-- Перехід до окремого календаря -->
                <div>

                    <a href="admin_calendar.php"
                       class="hs-btn hs-btn--primary">

                        <i class="bi bi-calendar3"></i>

                        Öppna kalender

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


                </div>

                <!-- MEMBERS -->
                <section id="medlemmar" class="hs-section w-100">

                    <div class="hs-card">

                        <header class="hs-card__head">

                            <h2 class="hs-card__title">Senaste medlemmar</h2>

                            <button type="button" class="hs-toggle"
                                    data-toggle
                                    aria-expanded="true"
                                    aria-label="Visa eller dölja medlemmar">
                                <i class="bi bi-chevron-up"></i>
                            </button>

                        </header>

                        <div class="hs-card__body table-responsive">

                            <table class="table hs-table align-middle">

                                <thead>
                                    <tr>
                                        <th>Namn</th>
                                        <th>Lag</th>
                                        <th>Medlem sedan</th>
                                        <th>Avgift</th>
                                        <th>Åtgärder</th>
                                    </tr>
                                </thead>

                                <tbody id="membersTableBody">
                                    <tr>
                                        <td colspan="5">Laddar medlemmar...</td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- EDIT MEMBER MODAL -->
                    
<!-- EDIT MEMBER MODAL -->
<div id="editMemberModal" class="edit-modal" style="display: none;">

    <div class="edit-modal-content">

        <h3>Redigera medlem</h3>

        <form id="editMemberForm">

            <input type="hidden" id="editMedlemsnummer">

            <label for="editFornamn">Förnamn</label>
            <input type="text" id="editFornamn" required>

            <label for="editEfternamn">Efternamn</label>
            <input type="text" id="editEfternamn" required>

            <label for="editLag">Lag</label>
            <input type="text" id="editLag">

            <label for="editEpost">E-post</label>
            <input type="email" id="editEpost">

            <label for="editAvgift">Medlemsavgift</label>

            <select id="editAvgift">
                <option value="1">Ja – betald</option>
                <option value="0">Nej – obetald</option>
            </select>

            <div class="edit-buttons">

                <button type="submit" id="saveEditedMember">
                    Spara
                </button>

                <button type="button" id="cancelEdit">
                    Avbryt
                </button>

            </div>

        </form>

    </div>

</div>


                </section>

            </main>

        </div>

    </div>

</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!--script src="/sports_club/js/teams.js"></script-->
<script src="/sports_club/js/admin.js"></script>
<script src="/sports_club/js/admin_calendar.js"></script>

</body>
</html>

<?php
// Підключаємо нижню частину сайту
require_once __DIR__ . '/../includes/footer.php';
?>
