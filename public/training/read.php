<?php
require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$sql = "SELECT
    trainingen.id,
    trainingen.naam,
    trainingen.categorie,
    trainingen.sets,
    training_sets.set_nummer,
    training_sets.reps,
    training_sets.gewicht,
    lid_trainingen.trainingsdatum,
    leden.voornaam,
    leden.achternaam

    FROM lid_trainingen

    INNER JOIN trainingen
    ON lid_trainingen.training_id = trainingen.id

    INNER JOIN leden
    ON lid_trainingen.lid_id = leden.id

    INNER JOIN training_sets
    ON trainingen.id = training_sets.training_id

    ORDER BY lid_trainingen.trainingsdatum DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$trainingen = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoGym - Trainingen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="training-container">

        <div class="training-header">
            <div>
                <h1>Overzicht trainingen</h1>
                <p>Hieronder vind je alle trainingen van MoGym.</p>
            </div>

            <a href="creat.php" class="training-button">
                + Training toevoegen
            </a>
        </div>

        <div class="training-table-container">
            <table class="training-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lid</th>
                        <th>Training</th>
                        <th>Categorie</th>
                        <th>Sets</th>
                        <th>Reps</th>
                        <th>Gewicht</th>
                        <th>Trainingsdatum</th>
                        <th>Acties</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($trainingen as $training): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($training['id']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($training['voornaam'] . " " . $training['achternaam']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($training['naam']); ?></td>
                            <td><?php echo htmlspecialchars($training['categorie']); ?></td>
                            <td><?php echo htmlspecialchars($training['set_nummer']); ?></td>
                            <td><?php echo htmlspecialchars($training['reps']); ?></td>
                            <td><?php echo htmlspecialchars($training['gewicht'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($training['trainingsdatum']); ?></td>
                            
                            <td><a href="update.php?id=<?php echo $training['id']; ?>">
                                 Bewerken
                                </a>
                                <a href="Delete.php?id=<?php echo $training['id']; ?>">
                                     Verwijderen
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="../index.php" class="back-button">← Terug naar dashboard</a>

    </div>

</body>
</html>
