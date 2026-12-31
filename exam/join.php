<?php
require 'connect.php';
require  'index.php';


$sql = 'SELECT exam_hotels.hotel_name, exam_cities.city_name
        FROM exam_hotels
        INNER JOIN exam_cities
            ON exam_hotels.city_id = exam_cities.city_id';

$hotels = $pdo->query($sql)->fetchAll();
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