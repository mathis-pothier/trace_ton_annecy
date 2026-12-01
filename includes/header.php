<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trace ton Annecy</title>
</head>
<body>
    <header>
        <div class="headerTop">
            <div class="socialMedia">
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
            <a href="index.php" class="logo">
                <img src="assets/img/logo.svg" alt="Trace ton Annecy"/>
            </a>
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
        </div>
        <div class="headerBottom">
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
    </header>