
<?php

require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$sql = "SELECT * FROM leden ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$leden = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoGym - Leden bekijken</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="page-container">

        <div class="page-header">
            <div>
                <h1>Leden overzicht</h1>
                <p>Bekijk en beheer alle leden van MoGym.</p>
            </div>

            <a href="create.php" class="main-button">
                + Lid toevoegen
            </a>
        </div>

        <div class="training-table-container">
            <table class="training-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Voornaam</th>
                        <th>Achternaam</th>
                        <th>Email</th>
                        <th>Telefoon</th>
                        <th>Acties</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($leden as $lid): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lid['id']); ?></td>
                            <td><?php echo htmlspecialchars($lid['voornaam']); ?></td>
                            <td><?php echo htmlspecialchars($lid['achternaam']); ?></td>
                            <td><?php echo htmlspecialchars($lid['email']); ?></td>
                            <td><?php echo htmlspecialchars($lid['telefoon']); ?></td>

                            <td>
                                <a href="update.php?id=<?php echo $lid['id']; ?>">
                                    Bewerken
                                </a>

                                <a href="delete.php?id=<?php echo $lid['id']; ?>">
                                    Verwijderen
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="../index.php" class="back-button">
            ← Terug naar dashboard
        </a>

    </div>

</body>
</html>


