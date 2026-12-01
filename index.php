<?php
require_once __DIR__ . '/includes/init.php';

$sql = "SELECT shirts.title, shirts.image_path, COUNT(vote.id) AS vote_count FROM shirts LEFT JOIN vote ON vote.shirts_id = shirts.id GROUP BY  shirts.id ORDER BY  vote_count DESC LIMIT 3";
$stmt = $conn->query($sql);
$podium = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<?php if (empty($podium)) : ?>
    <div>
        <p>
            Aucun maillot n'a été ajouté pour le moment.
        </p>
    </div>
<?php elseif ((int) $podium[0]['vote_count'] === 0) : ?>
    <div>
        <p>
            Aucun maillot n'a reçu de vote pour le moment.
        </p>
    </div>
<?php else : ?>
    <div class="podium">
        <?php foreach ($podium as $index => $shirt) : ?>
            <div class="podium-item place-<?php echo $index + 1; ?>">
                <img src="uploads/<?php echo $shirt['image_path']; ?>" alt="<?php echo htmlspecialchars($shirt['title']); ?>">
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>











<?php
    require_once __DIR__ . '/includes/footer.php';
?>