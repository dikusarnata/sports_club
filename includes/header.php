

<?php
// Header - gemensam sidhuvud
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sports Club</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="/sports_club/css/style.css">
</head>

<body>

<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="/sports_club/index.php">
                🏆 SPORTS CLUB
            </a>

            <!-- Mobile Menu -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainMenu"
                aria-controls="mainMenu"
                aria-expanded="false"
                aria-label="Öppna menyn">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="mainMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/sports_club/index.php">
                            Hem
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/sports_club/index.php#kontakt">
                            Kontakt
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/sports_club/index.php">
                            Logga ut
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

</header>
</body>
</html>
