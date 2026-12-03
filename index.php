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
        <a href="add_shirt.php">
            Participer →
        </a>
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
    <div class="topContent">
        <span>
            "Une opération Altia"
        </span>
        <h2>
            Les maillots en vogue
        </h2>
    </div>
        <?php if (empty($podium)) : ?>
            <div class="noShirt">
                <p>
                    Aucun maillot n'a été ajouté pour le moment.
                </p>
            </div>
        <?php elseif ((int) $podium[0]['vote_count'] === 0) : ?>
            <div class="noVote">
                <p>
                    Aucun maillot n'a reçu de vote pour le moment.
                </p>
            </div>
        <?php else : ?>
        <div class="topShirts">
                <?php foreach ($podium as $index => $shirt) : ?>
                    <div class="podium top-place-<?php echo $index +1; ?>">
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
                    </div>
                <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<section class="presentation">
    <div class="titleImg">
        <h2>
            Un territoir, une passion, mille façons de rouler.
        </h2>
        <img src="assets/img/velos.jpg" alt="Course de vélos"/>
    </div>
    <hr>
    <div class="presentationContent">
        <div class="presentationTexts">
            <p>
                Entre lac et montagnes, Annecy est un territoire où le vélo fait partie du paysage. Avec TRACE TON ANNECY, nous invitons tous les créatifs, passionnés de cyclisme et amoureux de la région à imaginer un maillot unique, inspiré de leur vision d'Annecy.
            </p>
            <p>
               Que tu sois cycliste confirmé, amateur de design ou simplement attaché à la région, c'est l'occasion de faire entendre ta créativité.
               Un concours ouvert à tous. Une création à partager. Un maillot à remporter. 
            </p>
        </div>
        <a href="gallery.php">
            Découvrir
        </a>
    </div>
</section>
<div class="overlap">
    <section class="imagine">
        <div class="imagineContent">
            <div class="content">
                <span>
                    Étape 1
                </span>
                <div class="titles">
                    <h2>
                        IMAGINE
                    </h2>
                    <h3>
                        Du 1er mars au 1er mai
                    </h3>
                </div>
                <p>
                    Laisse parler ta créativité et imagine le maillot de vélo qui représente ta vision d'Annecy. Inspire-toi du lac, des montagnes, des paysages ou de l'identité de la région. Ose les couleurs, les formes et les idées originales pour créer un design qui te ressemble. Que tu sois passionné de vélo ou amateur de graphisme, toutes les inspirations sont les bienvenues. C'est le moment de donner vie à ton imagination !
                </p>
            </div>
            <div class="table">
                <dl>
                    <div>
                        <dt>
                            Participation
                        </dt>
                        <dd>
                            5 € par création proposée
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Condition locale
                        </dt>
                        <dd>
                            Concours ouvert à tous que vous soyez résidents ou de passage.
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Droits d'auteur
                        </dt>
                        <dd>
                            Signature requise pour l'affichage des maillots
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="imagineImg">
            <div class="box">
                <img src="assets/img/Maillot_blanc.png" alt="Maillot blanc"/>
            </div>
            <a href="gallery.php">
                Voir la galerie →
            </a>
        </div>
    </section>
    <section class="depose">
        <div class="deposeImg">
            <div>
                <img src="assets/img/Visuel_tour_de_ france.png" alt="Tour de france dans les montagnes"/>
            </div>
            <a href="add_shirt.php">
                Participer →
            </a>
        </div>
        <div class="deposeContent">
            <div class="content">
                <span>
                    Étape 2
                </span>
                <div class="titles">
                    <h2>
                        DÉPOSE
                    </h2>
                    <h3>
                        Jusqu'au 1er mai
                    </h3>
                </div>
                <p>
                    Ton design est prêt ? Il est temps de le partager ! Dépose ta création directement sur notre plateforme en quelques clics. Donne-lui un nom, raconte-nous son histoire et présente les inspirations qui t'ont guidé. Chaque création mérite sa place dans la galerie du concours. Alors, n'attends plus pour dévoiler ton talent à toute la communauté !
                </p>
            </div>
            <div class="table">
                <dl>
                    <div>
                        <dt>
                            Concours final
                        </dt>
                        <dd>
                            Ta création entre en lice pour la sélection finale
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Récompense
                        </dt>
                        <dd>
                            Un prix à gagner à l'issue du concours
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Soutien local
                        </dt>
                        <dd>
                            Une initiative qui valorise les talents et l'événement local
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
    <section class="voter">
        <div class="voterContent">
            <div class="content">
                <span>
                    Étape 3
                </span>
                <div class="titles">
                    <h2>
                        VOTE
                    </h2>
                    <h3>
                        À partir du 1er mai
                    </h3>
                </div>
                <p>
                    Une fois ton maillot publié, partage-le autour de toi et mobilise ta communauté ! Invite tes amis, ta famille et les passionnés de vélo à découvrir ta création. Chaque vote compte et peut faire la différence dans le classement final. Tu peux également découvrir les autres designs et soutenir tes coups de cœur. À toi de faire monter ton maillot sur le podium !
                </p>
            </div>
            <div class="table">
                <dl>
                    <div>
                        <dt>
                            Coup de projecteur
                        </dt>
                        <dd>
                            Fais émerger les créations qui méritent d'être vues
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Coup de pouce
                        </dt>
                        <dd>
                            Offre un avantage concret pour décrocher la récompense
                        </dd>
                    </div>
                    <div>
                        <dt>
                            Élan collectif
                        </dt>
                        <dd>
                            Se mobiliser autour d'un projet ancré dans la vie locale
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="voterImg">
            <div>
                <img src="assets/img/Sallanches_visuel.png" alt="Ville de Sallanches, Haute-Savoie"/>
            </div>
            <a href="gallery.php">
                Voter les meilleurs maillots →
            </a>
        </div>
    </section>
</div>
<section class="cta">
    <div class="ctaContent">
        <h2>
            Une expérience fabuleuse !
        </h2>
        <p>
        Offres VIP officielles en partenariat avec le Tour de France 
        </p>
        <a href="gallery.php">
            Découvrir
        </a>
    </div>    
</section>

<script src="assets/js/burger.js"></script>
<script src="assets/js/script.js"></script>
<?php
    require_once __DIR__ . '/includes/footer.php';
?>