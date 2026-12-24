
<?php
$drivers = PDO::getAvailableDrivers();

$sqliteAvailable = in_array('sqlite', $drivers, true);
$pgsqlAvailable = in_array('pgsql', $drivers, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyLifeBook Demo</title>
</head>
<body>
    <h1>MyLifeBook Cloud Demo</h1>

    <p>PHP Runtime: <?= htmlspecialchars(PHP_VERSION) ?></p>

    <p>PDO SQLite:
        <?= $sqliteAvailable ? 'Available' : 'Not available' ?>
    </p>

    <p>PDO PostgreSQL:
        <?= $pgsqlAvailable ? 'Available' : 'Not available' ?>
    </p>

    <p>This is a blank test deployment. No personal data is stored.</p>
</body>
</html>
