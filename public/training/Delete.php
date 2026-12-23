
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

$stmt->execute([
    ':id' => $id
]);

$training = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$training) {
    die("Deze training bestaat niet.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $conn->beginTransaction();

        $sql = "DELETE FROM training_sets
                WHERE training_id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $sql = "DELETE FROM lid_trainingen
                WHERE training_id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $sql = "DELETE FROM trainingen
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $conn->commit();

        header("Location: read.php");
        exit;

    } catch (PDOException $e) {

        $conn->rollBack();

        $melding = "Er is iets fout gegaan bij het verwijderen.";
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>MoGym - Training verwijderen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="page-container">

        <h1>Training verwijderen</h1>

        <p>Weet je zeker dat je deze training wilt verwijderen?</p>

        <div class="form-container">

            <h3><?php echo htmlspecialchars($training['naam']); ?></h3>

            <?php if ($melding != ''): ?>
                <p><?php echo htmlspecialchars($melding); ?></p>
            <?php endif; ?>

            <form method="POST">

                <button type="submit" class="delete-button">
                    Ja, verwijderen
                </button>

                <a href="read.php" class="back-button">
                    Annuleren
                </a>

            </form>

        </div>

    </div>

</body>
</html>
