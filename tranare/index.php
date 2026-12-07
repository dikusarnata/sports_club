<?php
require_once __DIR__ . '/../includes/header.php';
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tränare – Hammarby Sportklubb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
   <link href="styles.css" rel="stylesheet">
</head>
<body class="page-tranare">
<div class="container-fluid p-0">
<div class="row g-0 flex-nowrap">
    <div class="col-auto hs-sidebar-col">
        <aside id="sidebar" class="offcanvas-lg offcanvas-start hs-sidebar" tabindex="-1" aria-label="Huvudmeny">
            <div class="hs-sidebar__inner">
                <div class="d-flex justify-content-between align-items-start">
                    <a class="hs-brand" href="index.html"><strong>HAMMARBY</strong><small>SPORTKLUBB</small></a>
                    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Stäng menyn"></button>
                </div>
                <nav class="hs-nav" aria-label="Sidor">
                    <a class="hs-nav__link is-active" href="#start"><i class="bi bi-house"></i>Startsida</a>
                    <a class="hs-nav__link" href="#spelare"><i class="bi bi-people"></i>Spelare</a>
                    <a class="hs-nav__link" href="#kalender"><i class="bi bi-calendar3"></i>Träningskalender</a>
                    <a class="hs-nav__link" href="#narvaro"><i class="bi bi-check2-square"></i>Närvaro</a>
                    <a class="hs-nav__link" href="#matcher"><i class="bi bi-trophy"></i>Matcher</a>
                    <a class="hs-nav__link" href="#aktiviteter"><i class="bi bi-bullseye"></i>Träningsaktiviteter</a>
                </nav>
                <nav class="hs-nav" aria-label="Byt roll">
                    <span class="hs-nav__title">Byt roll</span>
                    <a class="hs-nav__link" data-role-link href="admin.html"><i class="bi bi-shield-check"></i>Administratör</a>
                    <a class="hs-nav__link" data-role-link href="lagledare.html"><i class="bi bi-clipboard2-check"></i>Lagledare</a>
                    <a class="hs-nav__link" data-role-link href="tranare.html"><i class="bi bi-stopwatch"></i>Tränare</a>
                    <a class="hs-nav__link" data-role-link href="deltagare.html"><i class="bi bi-person"></i>Deltagare</a>
                    <a class="hs-nav__link" href="index.html"><i class="bi bi-box-arrow-left"></i>Tillbaka till start</a>
                </nav>
            </div>
        </aside>
    </div>

    <div class="col hs-main-col">
        <header class="hs-topbar">
            <button class="hs-iconbtn hs-menubtn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Öppna menyn"><i class="bi bi-list"></i></button>
            <div class="hs-topbar__title"><strong>Johan Berg</strong><small>Tränare</small></div>
            <button class="hs-iconbtn" type="button" aria-label="Notiser" data-msg="Du har inga nya notiser."><i class="bi bi-bell"></i></button>
        </header>

        <main class="hs-content">
            <section id="start" class="hs-section">
                <h1 class="hs-title">Hej Johan!</h1>
                <p class="hs-sub">Dina lag, dagens träningar och närvaro på ett ställe.</p>
                <div class="hs-actions">
                    <button type="button" class="hs-btn hs-btn--primary" data-msg="Skapa träning kräver en backend och är inte kopplat ännu.">Skapa träning</button>
                    <button type="button" class="hs-btn" data-msg="Redigera träning kräver en backend och är inte kopplat ännu.">Redigera träning</button>
                    <a class="hs-btn" href="#narvaro">Registrera närvaro</a>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Mina lag</span><span class="hs-stat__value">2</span><span class="hs-stat__note">Dina lag</span></div></div>
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Antal spelare</span><span class="hs-stat__value">42</span><span class="hs-stat__note">Dina spelare</span></div></div>
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Kommande träningar</span><span class="hs-stat__value">4</span><span class="hs-stat__note">Närmaste 7 dagarna</span></div></div>
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Kommande matcher</span><span class="hs-stat__value">2</span><span class="hs-stat__note">Närmaste 7 dagarna</span></div></div>
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Anmälda deltagare</span><span class="hs-stat__value">34/42</span><span class="hs-stat__note">Nästa träning</span></div></div>
                    <div class="col-6 col-md-4 col-xl-2"><div class="hs-stat"><span class="hs-stat__label">Närvarostatistik</span><span class="hs-stat__value">88 %</span><span class="hs-stat__note">Senaste 30 dagarna</span></div></div>
                </div>
            </section>

            <div class="row g-3">
                <section id="spelare" class="col-12 col-xl-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Spelarlista</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja spelarlistan"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body table-responsive">
                            <table class="table hs-table align-middle">
                                <thead><tr><th>Förnamn</th><th>Efternamn</th><th>Ålder</th><th>Kontaktuppgifter</th></tr></thead>
                                <tbody>
                                    <tr><td>Emma</td><td>Andersson</td><td>12</td><td>070-234 56 78</td></tr>
                                    <tr><td>Alice</td><td>Holm</td><td>12</td><td>073-456 78 90</td></tr>
                                    <tr><td>Maja</td><td>Lind</td><td>12</td><td>070-567 89 01</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="kalender" class="col-12 col-xl-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Träningskalender</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja träningskalendern"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <div class="hs-meta"><strong>Vecka 48 · november</strong><span>23–29</span></div>
                            <div class="hs-week" role="group" aria-label="Veckodagar">
                                <button type="button" class="hs-week__day is-active"><small>M</small><strong>23</strong></button>
                                <button type="button" class="hs-week__day"><small>T</small><strong>24</strong></button>
                                <button type="button" class="hs-week__day"><small>O</small><strong>25</strong></button>
                                <button type="button" class="hs-week__day"><small>T</small><strong>26</strong></button>
                                <button type="button" class="hs-week__day"><small>F</small><strong>27</strong></button>
                                <button type="button" class="hs-week__day"><small>L</small><strong>28</strong></button>
                                <button type="button" class="hs-week__day"><small>S</small><strong>29</strong></button>
                            </div>
                            <ul class="hs-plain">
                                <li><strong>Mån 23 nov · 17.30–19.00</strong><small class="d-block">F2014 · Kanalplan</small></li>
                                <li><strong>Ons 25 nov · 18.00–19.30</strong><small class="d-block">F2015 · Hammarbyhallen</small></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="narvaro" class="col-12 col-md-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Närvarolista</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja närvarolistan"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <div class="hs-meta"><span>F2014 · träning 23 november</span></div>
                            <ul class="hs-checks" id="narvaroLista">
                                <li><label><input class="form-check-input" type="checkbox" checked> Emma Andersson</label><small class="text-success">Närvarande</small></li>
                                <li><label><input class="form-check-input" type="checkbox" checked> Alice Holm</label><small class="text-success">Närvarande</small></li>
                                <li><label><input class="form-check-input" type="checkbox"> Maja Lind</label><small class="text-muted">Ej markerad</small></li>
                            </ul>
                            <p class="hs-note mt-2 mb-2" id="narvaroSammanfattning">2 markerade</p>
                            <button type="button" class="hs-btn hs-btn--primary hs-btn--sm" data-msg="Närvaron sparades inte, eftersom ingen backend är ansluten ännu.">Spara närvaro</button>
                        </div>
                    </div>
                </section>

                <section id="matcher" class="col-12 col-md-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Kommande matcher</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja matcher"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-list">
                                <li><span class="hs-date"><small>NOV</small><strong>29</strong></span><div><strong>F2014 – Älvsjö IK</strong><small>11.00 · Kanalplan</small></div></li>
                                <li><span class="hs-date"><small>DEC</small><strong>06</strong></span><div><strong>F2015 – Tyresö FF</strong><small>10.00 · Borta</small></div></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="aktiviteter" class="col-12 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Träningsaktiviteter</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja träningsaktiviteter"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-rows">
                                <li><div><strong>Passningsspel i trianglar</strong><small>20 minuter · F2014</small></div><span class="hs-chip">Teknik</span></li>
                                <li><div><strong>Spel fem mot fem</strong><small>30 minuter · F2015</small></div><span class="hs-chip">Spel</span></li>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>



<?php
require_once __DIR__ . '/../includes/footer.php';
?>