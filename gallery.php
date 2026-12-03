<?php
require_once __DIR__ . '/includes/init.php';

$flashMessage = "";

if (isset($_SESSION["flash"])) {
    $flashMessage = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

$sql = "SELECT shirts.id, shirts.title, shirts.description, shirts.image_path, COUNT(vote.id) AS vote_count FROM shirts LEFT JOIN vote ON vote.shirts_id = shirts.id GROUP BY  shirts.id ORDER BY  vote_count DESC";
$stmt = $conn->query($sql);
$shirts = $stmt->fetchAll();

$maxVotes = (int) 0;

if (empty($shirts)) {
    $maxVotes = (int) 0;
} else {
    $maxVotes = (int) $shirts[0]['vote_count'];
}

?>

<?php  
$pageCss = "gallery.css"; 
require_once __DIR__ . '/includes/header.php';
?>

<div class="gallery">
    <?php if (!empty($flashMessage)) : ?>
        <p class="flash">
            <?php echo htmlspecialchars($flashMessage); ?>
        </p>
    <?php endif; ?>

    <section class="galleryContent">
        <h1>
            Découvrez toute notre callection de maillot
        </h1>
        <p>
            Découvre tous les maillots de vélo imaginés pour TRACE TON ANNECY. Des designs uniques, des inspirations locales et une multitude de styles. Parcours les créations et vote pour ton coup de cœur ! 
        </p>
    </section>

    <?php if ($shirts == [] ) : ?>

        <p>
            Aucun t-shirt n'a été ajouté pour le moment
        </p>

    <?php else : ?>
        <div class="content">
            <?php foreach ($shirts as $shirt) : ?>
                <div class="shirtBtn">  
                    <div class="shirt">
                        <?php if ((int) $shirt['vote_count'] === $maxVotes && $maxVotes > 0) : ?>
                            <div class="top-voted">
                                <span>
                                    Le plus populaire
                                </span>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="pop-up" data-dialog="dialog-<?php echo $shirt['id']; ?>">
                            <img src="uploads/<?php echo $shirt['image_path']; ?>" alt="<?php echo htmlspecialchars($shirt['title']); ?>">
                        </button>
                    </div>
                    <button class="titleShirt">
                        <h2>
                            <?php echo htmlspecialchars($shirt['title']); ?>
                        </h2>
                    </button>
                </div>
                    <dialog id="dialog-<?php echo $shirt['id']; ?>">
                        <div class="dialogContent">
                            <div class="dialogImg">
                                <img src="uploads/<?php echo $shirt['image_path']; ?>" alt="<?php echo htmlspecialchars($shirt['title']); ?>">
                            </div>
                            <div class="contents">
                                <div class="dialogTxt">
                                    <form method="dialog">
                                        <div class="closeDialogBtn">
                                            <button type="submit" class="closeDialog">
                                                X
                                            </button>
                                        </div>
                                    </form>
                                    <h2>
                                        <?php echo htmlspecialchars($shirt['title']); ?>
                                    </h2>
                                    <p>
                                        <?php echo htmlspecialchars($shirt['description']); ?>
                                    </p>
                                </div>
                                <div class="buttonsDialog">
                                    <form method="POST" action="vote.php">
                                        <input type="hidden" name="shirt_id" value="<?php echo $shirt['id']; ?>">
                                        <button type="submit" class="dialogVote">
                                            Voter pour ce maillot
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </dialog>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<script src="assets/js/burger.js"></script>
<script src="assets/js/gallery.js"></script>
<?php
require_once __DIR__ . '/includes/footer.php';
?>