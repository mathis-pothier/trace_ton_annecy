<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once 'config/database.php';

        $sql = "SELECT COUNT(id) FROM users";

        $stmt = $conn->query($sql);
        $count = $stmt->fetchColumn();
        echo "Total users: " . $count;
    ?>
</body>
</html>