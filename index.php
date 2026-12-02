<?php
require_once __DIR__ . '/includes/init.php';

$sql = "SELECT shirts.title, shirts.image_path, COUNT(vote.id) AS vote_count FROM shirts LEFT JOIN vote ON vote.shirts_id = shirts.id GROUP BY  shirts.id ORDER BY  vote_count DESC LIMIT 3";
$stmt = $conn->query($sql);
$podium = $stmt->fetchAll();

$pageCss = "style.css";
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="participate">
        <h1>
            Ton design. Ton annecy. Ton maillot.
        </h1>
        <p>
            Imagine le maillot de vélo parfait pour représenter Annecy. Exprime ta créativité et propose ton propre design pour faire rayonner le territoire à travers le cyclisme.
        </p>
        <hr>
        <button href="add_shirt.php">
            Participer →
        </button>
    </div>
    <div class="vote">
        <h2>
            À toi de faire la différence !
        </h2>
        <p>
            Découvre les créations des participants, vote pour tes maillots préférés et aide ton design favori à monter sur le podium.  
        </p>
        <hr>
        <div class="countdown">
            <div class="time">
                <span id="days">
                    00
                </span>
                <p>
                    Jours
                </p>
            </div>
            <div class="time">
                <span id="hours">
                    00
                </span>
                <p>
                    Heures
                </p>
            </div>
            <div class="time">
                <span id="minutes">
                    00
                </span>
                <p>
                    Minutes
                </p>
            </div>
            <div class="time">
                <span id="seconds">
                    00
                </span>
                <p>
                    Secondes
                </p>
            </div>
        </div>
    </div>
</section>
<section class="top">
    <span>
        "Une opération Altia"
    </span>
    <h2>
        Les maillots en vogue
    </h2>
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
                <?php if ($index === 0) : ?>
                    <h3>
                        <?php echo $index + 1?>er
                    </h3>
                <?php else : ?>
                    <h3>
                        <?php echo $index + 1?>ème
                    </h3>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<section class="presentation">
    <div class="titleImg">
        <h2>
            Un territoir, une passion, mille façons de rouler.
        </h2>
        <img src="" alt=""/>
    </div>
    <hr>
    <div class="presentationContent">
        <div class="presentationTexts">
            <p>
                Entre lac et montagnes, Annecy est un territoire où le vélo fait partie du paysage. Avec TRACE TON ANNECY, nous invitons tous les créatifs, passionnés de cyclisme et amoureux de la région à imaginer un maillot unique, inspiré de leur vision d'Annecy.
            </p>
            <p>
               Que tu sois cycliste confirmé, amateur de design ou simplement attaché à la région, c'est l'occasion de faire entendre ta créativité. Un concours ouvert à tous. Une création à partager. Un maillot à remporter. 
            </p>
        </div>
        <button href="gallery.php">
            Découvrir
        </button>
    </div>
</section>










<script src="assets/js/script.js"></script>
<?php
    require_once __DIR__ . '/includes/footer.php';
?>