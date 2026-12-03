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

<section>
    <div class="section">
        <div class="participation">
            <div class="participationTitle">
                <h1>
                    Les modalités de participation
                </h1>
                <p>
                    Proposez votre design pour le maillot Trace Ton Annecy et tentez de le voir prendre vie sur notre stand.
                </p>
            </div>
            <div class="conditionsGrid">
                <div class="condition">
                    <h3>
                        Participation à 5 €
                    </h3>
                    <p>
                        Cette participation te permettra d’accéder à notre jeux concours avec une récompense à la clée. 
                    </p>
                </div>
                <div class="condition">
                    <h3>
                        Une opération Haut-Savoyarde
                    </h3>
                    <p>
                        Le concours est ouvert à tous, que vous soyez de Haute-Savoie ou de passage dans la région !
                    </p>
                </div>
                <div class="condition">
                    <h3>
                        Droits d'auteur
                    </h3>
                    <p>
                        La signature d'une cession de droits est requise pour afficher le maillot.
                    </p>
                </div>
                <div class="condition">
                    <h3>
                        Publication du visuel
                    </h3>
                    <p>
                        Votre création pourra être mise en avant après validation des droits.
                    </p>
                </div>
            </div>
            <div class="conditionAlone">
                    <h3>
                        Notre charte à signer pour la participation
                    </h3>
                </div>
            <div class="reference">
                <div class="backgroundImg">
                    <img src="assets/img/maillot_reference_blanc.png" alt="Maillot blanc de référence">
                </div>
                <div class="referenceContent">
                    <h2>
                        Visuel de référence
                    </h2>
                    <p>
                        Sélectionnez et téléchargez
                    </p>
                    <div class="referenceButtons">
                        <div class="formats">
                            <button class="active">
                                PNG
                            </button>
                            <button>
                                JPEG
                            </button>
                            <button>
                                PDF
                            </button>
                            <button>
                                AI
                            </button>
                        </div>
                        <button class="download">
                            Télécharger ↓
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="form">
            <div class="formTitle">
                <h2>
                    Formulaire de participation
                </h2>
                <p>
                    C'est ici que l'aventure commence...
                </p>
            </div>
            <form method="POST" action="add_shirt.php" enctype="multipart/form-data">
                <div class="image">
                    <label for="image">Visuel</label>
                    <div class="imageFile">
                        <span></span>
                        <h3>
                            Importer une image
                        </h3>
                        <p>
                            PNG, JPEG - 5 Mo max
                        </p>
                        <input type="file" id="image" name="image" accept=".jpg, .jpeg, .png" required>
                    </div>
                </div>
                <div class="title">
                    <label for="title">Nom du t-shirt</label>
                    <input placeholder="20 caractères max" type="text" id="title" name="title" maxlength="20" required>
                </div>
                <div class="description">
                    <label for="description">Description </label>
                    <textarea placeholder="150 caractères max" id="description" name="description" maxlength="150" required></textarea>
                </div>
                <button class="submit" type="submit">Ajouter le t-shirt</button>
            </form>
        </div>
    </div>
</section>
<script src="assets/js/burger.js"></script>
<?php
require_once __DIR__ . '/includes/footer.php';
?>