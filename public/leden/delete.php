
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$melding = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Ongeldig leden-ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM lid_trainingen WHERE lid_id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);     
    $sql = "DELETE FROM leden WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    header("Location: read.php");
    exit;
}

$sql = "SELECT * FROM leden WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$lid = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lid) {
    die("Dit lid bestaat niet.");
}

?>


<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoGym - Lid verwijderen</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="page-container">

        <h1>Lid verwijderen</h1>
        <p>Controleer de gegevens voordat je het lid verwijdert.</p>

        <div class="form-container">

            <p class="message">
                Weet je zeker dat je dit lid wilt verwijderen?
            </p>

            <p>
                <strong>Naam:</strong>
                <?php echo htmlspecialchars($lid['voornaam'] . " " . $lid['achternaam']); ?>
            </p>

            <p>
                <strong>E-mailadres:</strong>
                <?php echo htmlspecialchars($lid['email']); ?>
            </p>

            <p>
                <strong>Telefoon:</strong>
                <?php echo htmlspecialchars($lid['telefoon']); ?>
            </p>

            <form method="POST">

                <button type="submit" class="delete-button">
                    Lid definitief verwijderen
                </button>

            </form>

            <a href="read.php" class="back-button">
                ← Annuleren en terug naar leden
            </a>

        </div>

    </div>

</body>
</html>

