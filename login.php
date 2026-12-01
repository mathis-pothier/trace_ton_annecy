<?php
require_once __DIR__ . '/includes/init.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "" || $password == "") {

        $message = "Veuillez remplir tous les champs.";

    } else {

        $stmt = $conn -> prepare("SELECT * FROM users WHERE email = :email");
        $stmt -> bindParam(':email', $email);
        $stmt -> execute();

        $user = $stmt -> fetch();

        if ($user !== false && password_verify($password, $user["password"])) {

            session_regenerate_id(true);
            $_SESSION['user_id'] = $user["id"];
            $_SESSION['user_email'] = $user["email"];
            header('Location: index.php');
            exit();

        } else {

            $message = "Email ou mot de passe incorrect.";
        }
    }   
}

require_once __DIR__ . '/includes/header.php';
?>

<form method="POST">

    <div class="email">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
    </div>    

    <div class="password">
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Se connecter</button>

    <?php if (!empty($message)) : ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>


</form>





<?php
require_once __DIR__ . '/includes/footer.php';
?>