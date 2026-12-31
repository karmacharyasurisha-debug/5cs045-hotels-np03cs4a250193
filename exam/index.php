<?php
require 'connect.php';
require 'join.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels(hotel_name, hotel_id) VALUES (?, ?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['hotel_id']]);
    header('Location: index.php');
    exit;
}

$hotels = $pdo->query('SELECT * FROM exam_hotels')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cities</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotels</h1>

    <div class="cards">
        <?php foreach ($hotels as $hotels): ?>
            <div class="card">
                <p>hotel_name: <?= htmlspecialchars($hotels['hotel_name','hotel_id'] ?? 'None') ?></p>
                <p>cities: <?= htmlspecialchars($cities['city_name'] ?? 'None') ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>