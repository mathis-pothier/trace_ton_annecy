<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cantarell:ital,wght@0,400;0,700;1,400;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Permanent+Marker&family=Radley:ital@0;1&family=Raleway:ital,wght@0,100..900;1,100..900&family=Reenie+Beanie&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/header_footer.css">
    <?php if (isset($pageCss)) : ?>
        <link rel="stylesheet" href="assets/css/<?php echo htmlspecialchars($pageCss); ?>">
    <?php endif; ?>
    <title>Trace ton Annecy</title>
</head>
<body>
    <header>
        <div class="headerLeft">
            <a href="#">
                <img src="assets/img/facebook.svg" alt="Facebook"/>
            </a>
            <a href="#">
                <img src="assets/img/tiktok.svg" alt="TikTok"/>
            </a>
            <a href="#">
                <img src="assets/img/instagram.svg" alt="Instagram"/>
            </a>
            <a href="#">
                <img src="assets/img/linkedIn.svg" alt="LinkedIn"/>
            </a>
        </div>
        <div class="headerMidle"> 
            <a href="index.php" class="logo">
                <img src="assets/img/TraceTonAnnecy_logo_noir_V10.svg" alt="Trace ton Annecy"/>
            </a>
            <div class="burger">
                <div id="sideNav" class="sideNav">
                    <button aria-label="Ferme le menu" type="button" id="closeBtn" class="close">
                        x
                    </button>
                    <ul>
                        <li>
                            <a href="index.php">
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="gallery.php">
                                Les maillots
                            </a>
                        </li>
                        <li>
                            <a href="add_shirt.php">
                                Participer
                            </a>
                        </li>
                    </ul>
                    <div class="socialMedias">
                        <a href="#">
                            <img src="assets/img/facebook.svg" alt="Facebook"/>
                        </a>
                        <a href="#">
                            <img src="assets/img/tiktok.svg" alt="TikTok"/>
                        </a>
                        <a href="#">
                            <img src="assets/img/instagram.svg" alt="Instagram"/>
                        </a>
                        <a href="#">
                            <img src="assets/img/linkedIn.svg" alt="LinkedIn"/>
                        </a>
                    </div>
                </div>
                <button aria-expanded="true" aria-label="Ouvrir le menu" type="button" id="openBtn">
                    <span class="burgerIcon">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                    </span>
                </button>
            </div>
            <nav>
                <ul>
                    <li>
                        <a href="index.php">
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a href="gallery.php">
                            Les maillots
                        </a>
                    </li>
                    <li>
                        <a href="add_shirt.php">
                            Participer
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="headerRight">
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="logout.php">
                    <button type="submit" class="logout">
                        Déconnexion
                    </button>
                </form>
            <?php else: ?>
                <a href="login.php" class="login">
                    Connexion
                </a>
                <a href="register.php" class="register">
                    Inscription
                </a>
            <?php endif; ?>
        </div>
    </header>