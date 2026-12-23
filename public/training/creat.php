
<?php

require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$melding = "";
$trainingsdatum = date("Y-m-d");

$sql = "SELECT * FROM leden ORDER BY voornaam ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$leden = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $lid_id = $_POST["lid_id"];
    $naam = trim($_POST["naam"]);
    $categorie = $_POST["categorie"];
    $sets = (int) $_POST["sets"];
    $trainingsdatum = $_POST["trainingsdatum"];

    $reps = $_POST["reps"];
    $gewichten = $_POST["gewichten"];

    if (empty($lid_id)) {
        $melding = "Je moet een lid selecteren!";

    } elseif (empty($naam)) {
        $melding = "Je moet een trainingsnaam invoeren!";

    } elseif (empty($categorie)) {
        $melding = "Je moet een categorie selecteren!";

    } elseif ($sets < 1 || $sets > 20) {
        $melding = "Kies minimaal 1 en maximaal 20 sets!";

    } elseif (count($reps) != $sets || count($gewichten) != $sets) {
        $melding = "Vul alle sets in!";

    } elseif (empty($trainingsdatum)) {
        $melding = "Je moet een trainingsdatum invoeren!";

    } else {
        $geldig = true;

        for ($i = 0; $i < $sets; $i++) {

            if (
                !isset($reps[$i]) ||
                !ctype_digit((string) $reps[$i]) ||
                (int) $reps[$i] < 1
            ) {
                $geldig = false;
            }

            if (
                $gewichten[$i] !== "" &&
                (!is_numeric($gewichten[$i]) || $gewichten[$i] < 0)
            ) {
                $geldig = false;
            }
        }

        if (!$geldig) {
            $melding = "Controleer de reps en gewichten van iedere set!";

        } else {

            try {

                $conn->beginTransaction();

                $sql = "INSERT INTO trainingen
                (naam, categorie, sets)
                VALUES
                (:naam, :categorie, :sets)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ':naam' => $naam,
                    ':categorie' => $categorie,
                    ':sets' => $sets
                ]);

                $training_id = $conn->lastInsertId();

                $sql = "INSERT INTO lid_trainingen
                (lid_id, training_id, trainingsdatum)
                VALUES
                (:lid_id, :training_id, :trainingsdatum)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ':lid_id' => $lid_id,
                    ':training_id' => $training_id,
                    ':trainingsdatum' => $trainingsdatum
                ]);

                $sql = "INSERT INTO training_sets
                (training_id, set_nummer, reps, gewicht)
                VALUES
                (:training_id, :set_nummer, :reps, :gewicht)";

                $stmt = $conn->prepare($sql);

                for ($i = 0; $i < $sets; $i++) {

                    $gewicht = $gewichten[$i] === ""
                        ? null
                        : $gewichten[$i];

                    $stmt->execute([
                        ':training_id' => $training_id,
                        ':set_nummer' => $i + 1,
                        ':reps' => $reps[$i],
                        ':gewicht' => $gewicht
                    ]);
                }


                $conn->commit();

                $melding = "Training succesvol toegevoegd!";

            } catch (PDOException $e) {

                $conn->rollBack();

                $melding = "Er is iets fout gegaan bij het opslaan.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoGym - Training toevoegen</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="page-container">

        <h1>Training toevoegen</h1>
        <p>Voeg een nieuwe training toe aan een lid van MoGym.</p>

        <div class="form-container">

            <?php if (!empty($melding)): ?>
                <p class="message">
                    <?php echo htmlspecialchars($melding); ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <label>Selecteer een lid</label>

                <select name="lid_id" required>
                    <option value="">Kies een lid</option>

                    <?php foreach ($leden as $lid): ?>
                        <option value="<?php echo $lid['id']; ?>">
                            <?php echo htmlspecialchars(
                                $lid['voornaam'] . " " . $lid['achternaam']
                            ); ?>
                        </option>
                    <?php endforeach; ?>

                </select>


                <label>Trainingsnaam</label>
                <input type="text" name="naam"
                    placeholder="Bijvoorbeeld: Bench Press" required>


                <label>Soort oefening</label>

                <select name="categorie" required>
                    <option value="">Kies een categorie</option>
                    <option value="Dumbbell">Dumbbell</option>
                    <option value="Machine">Machine</option>
                    <option value="Barbell">Barbell</option>
                    <option value="Cable">Cable</option>
                    <option value="Bodyweight">Bodyweight</option>
                    <option value="Cardio">Cardio</option>
                </select>


                <label>Aantal sets</label>

                <input type="number" id="aantal_sets"
                    name="sets" min="1" max="20"
                    placeholder="Bijvoorbeeld: 3" required>


                <div id="sets_container"></div>

                <label>Trainingsdatum</label>

                <input type="date" name="trainingsdatum"
                    value="<?php echo htmlspecialchars($trainingsdatum); ?>"
                    required>


                <button type="submit" class="main-button">
                    Training toevoegen
                </button>

            </form>

        </div>

        <a href="../index.php" class="back-button">
            ← Terug naar dashboard
        </a>

    </div>


<script>
var aantalSets = document.getElementById("aantal_sets");

var setsContainer = document.getElementById("sets_container");

aantalSets.addEventListener("input", function() {

    var aantal = aantalSets.value;
    const geheelGetal = parseInt(aantal, 10);

    setsContainer.innerHTML = "";

    if (isNaN(geheelGetal) || geheelGetal < 1) {
        alert("Je moet minimaal 1 set invoeren!");
        return;
    }

    if (geheelGetal > 20) {
        alert("Je mag maximaal 20 sets invoeren!");
        return;
    }
    for (var i = 1; i <= geheelGetal; i++) {

        var nieuweSet = document.createElement("div");

        nieuweSet.className = "set-item";

        nieuweSet.innerHTML =
            "<h3>Set " + i + "</h3>" +
            "<label>Reps</label>" +
            "<input type='number' name='reps[]' min='1' required>" +
            "<label>Gewicht (kg)</label>" +
            "<input type='number' name='gewichten[]' min='0' step='0.5'>";

        setsContainer.appendChild(nieuweSet);
    }

});

    </script>

</body>
</html>
