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

<?php if (!empty($flashMessage)) : ?>
    <p class="flash">
        <?php echo htmlspecialchars($flashMessage); ?>
    </p>
<?php endif; ?>

<?php if ($shirts == [] ) : ?>

        <p>Aucun t-shirt n'a été ajouté pour le moment.</p>

<?php else : ?>

    <?php foreach ($shirts as $shirt) : ?>    
        <div class="shirt">
            <?php if ((int) $shirt['vote_count'] === $maxVotes && $maxVotes > 0) : ?>
                <div class="top-voted">
                    <span>Le plus populaire</span>
                </div>
            <?php endif; ?>
            <button type="button" class="pop-up" data-dialog="dialog-<?php echo $shirt['id']; ?>">
                <img src="uploads/<?php echo $shirt['image_path']; ?>" alt="<?php echo htmlspecialchars($shirt['title']); ?>">
            </button>
            <h2>
                <?php echo htmlspecialchars($shirt['title']); ?>
            </h2>
        </div>

        <dialog id="dialog-<?php echo $shirt['id']; ?>">
            <div class="dialog-content">
                <img src="uploads/<?php echo $shirt['image_path']; ?>" alt="<?php echo htmlspecialchars($shirt['title']); ?>">
                <h2>
                    <?php echo htmlspecialchars($shirt['title']); ?>
                </h2>
                <p>
                    <?php echo htmlspecialchars($shirt['description']); ?>
                </p>
                <form method="POST" action="vote.php">
                    <input type="hidden" name="shirt_id" value="<?php echo $shirt['id']; ?>">
                    <button type="submit">
                        Voter pour ce maillot
                    </button>
                </form>
                <form method="dialog">
                    <button type="submit" class="close-dialog">
                        Fermer
                    </button>
                </form>
            </div>
        </dialog>

    <?php endforeach; ?>

<?php endif; ?>
    

<script src="assets/js/gallery.js"></script>
<?php
require_once __DIR__ . '/includes/footer.php';
?>