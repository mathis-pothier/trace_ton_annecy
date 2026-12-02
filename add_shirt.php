<?php
require_once __DIR__ . '/includes/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $image = $_FILES["image"] ?? null;
    $title = trim($_POST["title"] ?? '');
    $description = trim($_POST["description"] ?? '');

    $allowedTypes = [
        "image/jpeg" => "jpeg",
        "image/png" => "png",
        "image/jpg" => "jpg"
    ];

    if ($image === null || $title == "" || $description == "") {
        $message = "Veuillez remplir tous les champs.";
    } else if (mb_strlen($title) > 20) {
        $message = "Le nom du t-shirt ne peut pas dépasser 20 caractères.";
    } else if (mb_strlen($description) > 150) {
        $message = "La description ne peut pas dépasser 150 caractères.";
    } else if ($image["error"] !== UPLOAD_ERR_OK) {
        $message = "Veuillez sélectionner une image valide.";
    } else if ($image["size"] > 5242880) { 
        $message = "La taille de l'image ne peut pas dépasser 5 Mo.";
    } else if (!array_key_exists(mime_content_type($image["tmp_name"]), $allowedTypes)) {
        $message = "Le format de l'image doit être au format JPG, JPEG ou PNG.";
    } else {
        $randomName = bin2hex(random_bytes(16));
        $extension = $allowedTypes[mime_content_type($image["tmp_name"])];
        $newFileName = $randomName . "." . $extension;

        if (move_uploaded_file($image["tmp_name"], __DIR__ . "/uploads/" . $newFileName) == false ) {
            $message = "Erreur lors de l'enregistrement de l'image.";
        } else {
            $stmt = $conn->prepare("INSERT INTO shirts (title, description, image_path, users_id) VALUES (:title, :description, :image_path, :user_id)");
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':image_path', $newFileName);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();

            header('Location: gallery.php');
            exit();
        }
    }
};

$pageCss = "add_shirt.css";
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!empty($message)) : ?>
    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php endif; ?>

<form method="POST" action="add_shirt.php" enctype="multipart/form-data">

    <div class="image">
        <label for="image">Visuel</label>
        <input type="file" id="image" name="image" accept=".jpg, .jpeg, .png" required>
    </div>

    <div class="title">
        <label for="title">Nom du t-shirt</label>
        <input type="text" id="title" name="title" maxlength="20" required>
    </div>

    <div class="description">
        <label for="description">Description </label>
        <textarea id="description" name="description" maxlength="150" required></textarea>
    </div>

    <button type="submit">Ajouter le t-shirt</button>

</form>






<?php
require_once __DIR__ . '/includes/footer.php';
?>