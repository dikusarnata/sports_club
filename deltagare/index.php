<?php
require_once __DIR__ . '/../includes/header.php';
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deltagare – Hammarby Sportklubb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="page-deltagare">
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
                    <a class="hs-nav__link" href="#schema"><i class="bi bi-calendar3"></i>Mitt schema</a>
                    <a class="hs-nav__link" href="#matcher"><i class="bi bi-trophy"></i>Matcher</a>
                    <a class="hs-nav__link" href="#evenemang"><i class="bi bi-star"></i>Evenemang</a>
                    <a class="hs-nav__link" href="#anmalningar"><i class="bi bi-journal-check"></i>Anmälningar</a>
                    <a class="hs-nav__link" href="#medlemskap"><i class="bi bi-person-vcard"></i>Medlemsinformation</a>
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
            <div class="hs-topbar__title"><strong>Emma Andersson</strong><small>Deltagare · F2014</small></div>
            <button class="hs-iconbtn" type="button" aria-label="Notiser" data-msg="Du har inga nya notiser."><i class="bi bi-bell"></i></button>
        </header>

        <main class="hs-content">
            <section id="start" class="hs-section">
                <h1 class="hs-title">Min översikt</h1>
                <p class="hs-sub">Ditt schema, dina anmälningar och din medlemsinformation.</p>
            </section>

            <div class="row g-3">
                <section id="schema" class="col-12 col-xl-7 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Mitt schema</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja schemat"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <div class="hs-meta"><span>23–29 november · vecka 48</span></div>
                            <ul class="hs-list">
                                <li><span class="hs-date"><small>MÅN</small><strong>23</strong></span><div><strong>Fotbollsträning</strong><small>17.30–19.00 · Kanalplan</small></div></li>
                                <li><span class="hs-date"><small>TOR</small><strong>26</strong></span><div><strong>Fotbollsträning</strong><small>18.00–19.30 · Kanalplan · ny tid</small></div></li>
                                <li><span class="hs-date"><small>LÖR</small><strong>28</strong></span><div><strong>Adventscupen</strong><small>09.00–15.00 · Hammarbyhallen</small></div></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="matcher" class="col-12 col-xl-5 hs-section">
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

                <section id="evenemang" class="col-12 col-xl-7 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Kommande evenemang</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja evenemang"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="list-unstyled m-0 hs-events">
                                <li data-event data-spots="4" data-registered="true">
                                    <div><strong>Adventscupen</strong><small>28 nov · 09.00–15.00 · Hammarbyhallen</small><small class="text-success" data-spots-label></small><small data-status-label></small></div>
                                    <button type="button" class="hs-btn hs-btn--sm" data-event-btn>Avboka</button>
                                </li>
                                <li data-event data-spots="33" data-registered="false">
                                    <div><strong>Klubbens julavslutning</strong><small>5 dec · 14.00–17.00 · Klubblokalen</small><small class="text-success" data-spots-label></small><small data-status-label></small></div>
                                    <button type="button" class="hs-btn hs-btn--sm hs-btn--primary" data-event-btn>Anmäl dig</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="anmalningar" class="col-12 col-xl-5 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Anmälningshistorik</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja anmälningshistoriken"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <ul class="hs-rows">
                                <li><div><strong>Adventscupen</strong><small>Anmäld 20 november</small></div><span class="hs-pill hs-pill--success">Anmäld</span></li>
                                <li><div><strong>Höstläger · 31 oktober</strong><small>Anmäld 25 oktober</small></div><span class="hs-pill hs-pill--success">Deltog</span></li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="medlemskap" class="col-12 hs-section">
                    <div class="hs-card">
                        <header class="hs-card__head"><h2 class="hs-card__title">Medlemsinformation</h2><button type="button" class="hs-toggle" data-toggle aria-expanded="true" aria-label="Visa eller dölja medlemsinformation"><i class="bi bi-chevron-up"></i></button></header>
                        <div class="hs-card__body">
                            <dl class="row g-3 mb-0">
                                <div class="col-6 col-md-3"><dt class="fw-normal"><small>Namn</small></dt><dd class="mb-0 fw-medium">Emma Andersson</dd></div>
                                <div class="col-6 col-md-3"><dt class="fw-normal"><small>Lag</small></dt><dd class="mb-0 fw-medium">F2014</dd></div>
                                <div class="col-6 col-md-3"><dt class="fw-normal"><small>Medlem sedan</small></dt><dd class="mb-0 fw-medium">2021</dd></div>
                                <div class="col-6 col-md-3"><dt class="fw-normal"><small>Medlemsavgift 2027</small></dt><dd class="mb-0"><span class="hs-pill hs-pill--danger">Obetald</span></dd></div>
                            </dl>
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