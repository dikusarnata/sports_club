<?php
require_once __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lagledare – Hammarby Sportklubb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="page-lagledare">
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
                    <a class="hs-nav__link" href="#aktiviteter"><i class="bi bi-calendar3"></i>Aktiviteter</a>
                    <a class="hs-nav__link" href="#traningar"><i class="bi bi-bullseye"></i>Träningar</a>
                    <a class="hs-nav__link" href="#matcher"><i class="bi bi-trophy"></i>Matcher</a>
                    <a class="hs-nav__link" href="#kommunikation"><i class="bi bi-chat-dots"></i>Kommunikation</a>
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
            <div class="hs-topbar__title"><strong>Anna Svensson</strong><small>Lagledare · F2014</small></div>
            <button class="hs-iconbtn" type="button" aria-label="Notiser" data-msg="Du har inga nya notiser."><i class="bi bi-bell"></i></button>
        </header>

        <main class="hs-content">
            <section id="start" class="hs-section">
                <h1 class="hs-title">Lagets översikt</h1>
                <p class="hs-sub">Laget F2014, aktiviteter och kommunikation på ett ställe.</p>
                <div class="hs-actions">
                    <button type="button" class="hs-btn hs-btn--primary" data-msg="Skapa aktivitet kräver en backend och är inte kopplat ännu.">Skapa aktivitet</button>
                    <a class="hs-btn" href="#kommunikation">Skicka meddelande</a>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3"><div class="hs-stat"><span class="hs-stat__label">Spelare i laget</span><span class="hs-stat__value">22</span><span class="hs-stat__note">F2014</span></div></div>
                    <div class="col-6 col-md-3"><div class="hs-stat"><span class="hs-stat__label">Kommande träningar</span><span class="hs-stat__value">4</span><span class="hs-stat__note">Närmaste 7 dagarna</span></div></div>
                    <div class="col-6 col-md-3"><div class="hs-stat"><span class="hs-stat__label">Kommande matcher</span><span class="hs-stat__value">2</span><span class="hs-stat__note">Närmaste 14 dagarna</span></div></div>
                    <div class="col-6 col-md-3"><div class="hs-stat"><span class="hs-stat__label">Obesvarade anmälningar</span><span class="hs-stat__value">3</span><span class="hs-stat__note">Adventscupen</span></div></div>
                </div>
            </section>

            <div class="row g-3">
                <section id="spelare" class="col-12 col-xl-7 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Spelare</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja spelare"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body table-responsive">
                            <table class="table hs-table align-middle">
                                <thead><tr><th>Förnamn</th><th>Efternamn</th><th>Ålder</th><th>Vårdnadshavare</th></tr></thead>
                                <tbody>
                                    <tr><td>Emma</td><td>Andersson</td><td>12</td><td>Sofia Andersson</td></tr>
                                    <tr><td>Alice</td><td>Holm</td><td>12</td><td>Karl Holm</td></tr>
                                    <tr><td>Maja</td><td>Lind</td><td>12</td><td>Eva Lind</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="aktiviteter" class="col-12 col-xl-5 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Aktiviteter</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja aktiviteter"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-list">
                                <li><span class="hs-date"><small>NOV</small><strong>28</strong></span><div><strong>Adventscupen</strong><small>09.00–15.00 · Hammarbyhallen</small></div></li>
                                <li><span class="hs-date"><small>DEC</small><strong>05</strong></span><div><strong>Klubbens julavslutning</strong><small>14.00–17.00 · Klubblokalen</small></div></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="traningar" class="col-12 col-md-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Träningar</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja träningar"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-rows">
                                <li><div><strong>Mån 23 nov · 17.30–19.00</strong><small>Kanalplan</small></div><span class="hs-pill hs-pill--success">Bekräftad</span></li>
                                <li><div><strong>Tor 26 nov · 18.00–19.30</strong><small>Kanalplan · ny tid</small></div><span class="hs-pill hs-pill--danger">Ändrad</span></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="matcher" class="col-12 col-md-6 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Matcher</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja matcher"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-list">
                                <li><span class="hs-date"><small>NOV</small><strong>29</strong></span><div><strong>F2014 – Älvsjö IK</strong><small>11.00 · Kanalplan</small></div></li>
                                <li><span class="hs-date"><small>DEC</small><strong>06</strong></span><div><strong>F2014 – Tyresö FF</strong><small>10.00 · Borta</small></div></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="kommunikation" class="col-12 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Kommunikation</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja kommunikation"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <div class="row g-3">
                                <div class="col-12 col-lg-6">
                                    <div class="hs-message"><strong>Ny tid för torsdagens träning</strong><p class="mb-1">Träningen 26 november börjar kl. 18.00 i stället för 17.30.</p><small>Skickat av Johan Berg · i dag 09.15</small></div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <form id="meddelandeForm" novalidate>
                                        <label class="form-label" for="mRubrik">Rubrik</label>
                                        <input class="form-control mb-2" id="mRubrik" required>
                                        <label class="form-label" for="mText">Meddelande till laget</label>
                                        <textarea class="form-control mb-2" id="mText" rows="3" required></textarea>
                                        <div class="invalid-feedback">Fyll i både rubrik och meddelande.</div>
                                        <button type="submit" class="hs-btn hs-btn--primary">Skicka meddelande</button>
                                    </form>
                                </div>
                            </div>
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