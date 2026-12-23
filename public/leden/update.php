<?php

require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$melding = "";

$id = $_GET["id"];

$sql = "SELECT * FROM leden WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$lid = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lid) {
    die("Dit lid bestaat niet!");
}

$voornaam = $lid["voornaam"];
$achternaam = $lid["achternaam"];
$email = $lid["email"];
$telefoon = $lid["telefoon"];
$geboortedatum = $lid["geboortedatum"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $voornaam = $_POST["voornaam"];
    $achternaam = $_POST["achternaam"];
    $email = $_POST["email"];
    $telefoon = $_POST["telefoon"];
    $geboortedatum = $_POST["geboortedatum"];

    if (empty($voornaam)) {
        $melding = "Je moet een voornaam invoeren!";

    } elseif (empty($achternaam)) {
        $melding = "Je moet een achternaam invoeren!";

    } elseif (empty($email)) {
        $melding = "Je moet een e-mailadres invoeren!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $melding = "Vul een geldig e-mailadres in!";

    } elseif (empty($telefoon)) {
        $melding = "Je moet een telefoonnummer invoeren!";

    } elseif (empty($geboortedatum)) {
        $melding = "Je moet een geboortedatum invoeren!";

    } else {
        $sql = "UPDATE leden SET
        voornaam = :voornaam,
        achternaam = :achternaam,
        email = :email,
        telefoon = :telefoon,
        geboortedatum = :geboortedatum
        WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':voornaam' => $voornaam,
            ':achternaam' => $achternaam,
            ':email' => $email,
            ':telefoon' => $telefoon,
            ':geboortedatum' => $geboortedatum,
            ':id' => $id
        ]);

        header("Location: read.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoGym - Lid aanpassen</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="page-container">

        <h1>Lid bewerken</h1>
        <p>Pas de gegevens van dit lid aan.</p>

        <div class="form-container">

            <form method="POST" action="update.php?id=<?php echo $id; ?>">

                <label>Voornaam</label>
                <input type="text" name="voornaam"
                value="<?php echo htmlspecialchars($voornaam); ?>" required>

                <label>Achternaam</label>
                <input type="text" name="achternaam"
                value="<?php echo htmlspecialchars($achternaam); ?>" required>

                <label>E-mailadres</label>
                <input type="email" name="email"
                value="<?php echo htmlspecialchars($email); ?>" required>

                <label>Telefoonnummer</label>
                <input type="text" name="telefoon"
                value="<?php echo htmlspecialchars($telefoon); ?>" required>

                <label>Geboortedatum</label>
                <input type="date" name="geboortedatum"
                value="<?php echo htmlspecialchars($geboortedatum); ?>" required>

                <button type="submit" class="main-button">
                    Gegevens opslaan
                </button>

            </form>

        </div>

        <a href="read.php" class="back-button">
            ← Terug naar leden
        </a>

    </div>

</body>
</html>
