<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER ["REQUEST_METHOD"] !== "POST") {
    header('Location: gallery.php');
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$shirtId = $_POST['shirt_id'] ?? "";

if (filter_var($shirtId, FILTER_VALIDATE_INT) === false) {
    $_SESSION['flash'] = "ID du maillot invalide.";
    header('Location: gallery.php');
    exit();
}

$sql = "SELECT id FROM shirts WHERE id = :shirt_id";
$stmt = $conn->prepare($sql);
$stmt -> bindParam(':shirt_id', $shirtId);
$stmt -> execute();
$exist = $stmt -> fetch();

if ($exist === false) {
    $_SESSION['flash'] = "Maillot non disponible.";
    header('Location: gallery.php');
    exit();
}

$sqlVotes = "SELECT COUNT(*) FROM vote WHERE users_id = :user_id";
$stmtVotes = $conn->prepare($sqlVotes);
$stmtVotes -> bindParam(':user_id', $_SESSION['user_id']);
$stmtVotes -> execute();
$voteCount = $stmtVotes -> fetchColumn();

if ($voteCount >= 3) {
    $_SESSION['flash'] = "Vous avez déjà utilisé vos 3 votes.";
    header('Location: gallery.php');
    exit();
}

$sqlUserVote = "SELECT COUNT(*) FROM vote WHERE shirts_id = :shirt_id AND users_id = :user_id";
$stmtUserVote = $conn->prepare($sqlUserVote);
$stmtUserVote -> bindParam(':shirt_id', $shirtId);
$stmtUserVote -> bindParam(':user_id', $_SESSION['user_id']);
$stmtUserVote -> execute();
$alreadyVoted = $stmtUserVote -> fetchColumn();

if ($alreadyVoted > 0) {
    $_SESSION['flash'] = "Vous avez déjà voté pour ce maillot.";
    header('Location: gallery.php');
    exit();
}

$sqlInsertVote = "INSERT INTO vote (shirts_id, users_id) VALUES (:shirt_id, :user_id)";
$stmtInsertVote = $conn->prepare($sqlInsertVote);
$stmtInsertVote -> bindParam(':shirt_id', $shirtId);
$stmtInsertVote -> bindParam(':user_id', $_SESSION['user_id']);
$stmtInsertVote -> execute();

$_SESSION['flash'] = "Vote enregistré avec succès. Merci d'avoir voté !";
header('Location: gallery.php');
exit();