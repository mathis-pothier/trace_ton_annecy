<?php
require_once __DIR__ . '/includes/init.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $checkbox = isset($_POST['checkbox']) ? 1 : 0;

    if ($email == "" || $password == "" || $checkbox == 0) {

        $message = "Veuillez remplir tous les champs et accepter la politique de confidentialité.";

    } else if (mb_strlen($password) < 8) {

        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {

        $message = "Veuillez entrer un email valide.";

    } else {

    $stmt = $conn -> prepare("SELECT id FROM users WHERE email = :email");
    $stmt -> bindParam(':email', $email);
    $stmt -> execute();
        
    if (($stmt -> rowCount() > 0)) {

        $message = "Cet email est déjà utilisé sur ce site.";

    } else{

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn -> prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
        $stmt -> bindParam(':email', $email);
        $stmt -> bindParam(':password', $hashedPassword);
        $stmt -> execute();

        header('Location: index.php');
        exit();
    }
    }
}

$pageCss = "register.css";
require_once __DIR__ . '/includes/header.php';
?>
<section>
    <div class="section">
        <div class="buttons">
            <a class="login" href="login.php">
                Connexion
            </a>
            <a class="register" href="register.php">
                Inscription
            </a>
        </div>
        <h1>
            Inscrivez-vous
        </h1>
        <form method="POST">
            <div class="email">
                <label for="email">
                    Email
                </label>
                <input placeholder="exemple@exemple.com" type="email" id="email" name="email" required>
            </div>    
            <div class="password">
                <label for="password">
                    Mot de passe
                </label>
                <input placeholder="••••••••" type="password" id="password" name="password" required>
            </div>
            <div class="checkbox">
                <input type="checkbox" id="checkbox" name="checkbox" required>
                <label for="checkbox">
                    J’accepte que mon Email soit récupéré à des fins de connexion
                </label> 
            </div>
            <div class="checkbox">
                <input type="checkbox" id="checkbox" name="checkbox">
                <label for="checkbox">
                    J’accepte de recevoir les actualités d’Altia
                </label> 
            </div>
            <button class="buttonForm" type="submit">
                Inscription
            </button>
            <?php if (!empty($message)) : ?>
                <p class="error"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
        </form>
        <div class="confidentiality">
            <a href="#">
                En savoir plus sur notre politique de confidentialité
            </a>
        </div>
    </div>
</section>
<script src="assets/js/burger.js"></script>
<?php
require_once __DIR__ . '/includes/footer.php';
?>