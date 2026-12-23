
<?php

require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$melding = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Ongeldig training-ID.");
}

$sql = "SELECT * FROM trainingen WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$training = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$training) {
    die("Deze training bestaat niet.");
}

$sql = "SELECT * FROM training_sets
        WHERE training_id = :id
        ORDER BY set_nummer ASC";

$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$sets = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $naam = trim($_POST['naam']);
    $categorie = $_POST['categorie'];
    $aantal_sets = (int) $_POST['aantal_sets'];
    $reps = $_POST['reps'];
    $gewichten = $_POST['gewichten'];

    if ($naam == '' || $aantal_sets < 1 || $aantal_sets > 20) {

        $melding = "Controleer je gegevens.";

    } elseif (count($reps) != $aantal_sets || count($gewichten) != $aantal_sets) {

        $melding = "Controleer het aantal sets.";

    } else {

        try {

            $conn->beginTransaction();
            $sql = "UPDATE trainingen
                    SET naam = :naam, categorie = :categorie, sets = :sets
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':naam' => $naam,
                ':categorie' => $categorie,
                ':sets' => $aantal_sets,
                ':id' => $id
            ]);

            $sql = "DELETE FROM training_sets WHERE training_id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $id]);

            for ($i = 0; $i < $aantal_sets; $i++) {

                $sql = "INSERT INTO training_sets
                        (training_id, set_nummer, reps, gewicht)
                        VALUES (:training_id, :set_nummer, :reps, :gewicht)";

                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':training_id' => $id,
                    ':set_nummer' => $i + 1,
                    ':reps' => $reps[$i],
                    ':gewicht' => $gewichten[$i] == '' ? null : $gewichten[$i]
                ]);
            }

            $conn->commit();

            header("Location: read.php");
            exit;

        } catch (PDOException $e) {

            $conn->rollBack();
            $melding = "Er is iets fout gegaan bij het aanpassen.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training bewerken - MoGym</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="page-container">

        <h1>Training bewerken</h1>
        <p>Pas de gegevens van deze training aan.</p>

        <?php if ($melding != ''): ?>
            <p class="message"><?= htmlspecialchars($melding) ?></p>
        <?php endif; ?>

        <div class="form-container">

            <form method="POST">

                <label>Naam training</label>
                <input type="text" name="naam"
                    value="<?= htmlspecialchars($training['naam']) ?>" required>

                <label>Categorie</label>
                <select name="categorie" required>
                    <?php
                    $categorieen = ['Dumbbell', 'Machine', 'Barbell', 'Cable', 'Bodyweight', 'Cardio'];

                    foreach ($categorieen as $categorie):
                    ?>
                        <option value="<?= $categorie ?>"
                            <?= $training['categorie'] == $categorie ? 'selected' : '' ?>>
                            <?= $categorie ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Aantal sets</label>
                <input type="number" name="aantal_sets" id="aantal_sets"
                    value="<?= htmlspecialchars($training['sets']) ?>"
                    min="1" max="20" required>

                <div id="sets_container">

                    <?php foreach ($sets as $set): ?>

                        <div class="set-item">

                            <h3>Set <?= htmlspecialchars($set['set_nummer']) ?></h3>

                            <label>Reps</label>
                            <input type="number" name="reps[]"
                                value="<?= htmlspecialchars($set['reps']) ?>"
                                min="1" required>

                            <label>Gewicht (kg)</label>
                            <input type="number" name="gewichten[]"
                                value="<?= htmlspecialchars($set['gewicht'] ?? '') ?>"
                                min="0" step="0.5">

                        </div>

                    <?php endforeach; ?>

                </div>

                <button type="submit" class="main-button">
                    Wijzigingen opslaan
                </button>

            </form>

            <a href="read.php" class="back-button">Terug naar overzicht</a>

        </div>

    </div>

</body>
</html>
