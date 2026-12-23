<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../classes/Database.php';

$database = new Database();
$conn = $database->connect();

$melding = '';

if ($_SERVER["REQUEST_METHOD"] == "POST"){

    $voornaam = $_POST["voornaam"];
    $achternaam = $_POST["achternaam"];
    $email = $_POST["email"];
    $telefoon = $_POST["telefoon"];
    $geboortedatum = $_POST["geboortedatum"];
    if (empty($geboortedatum)){
        $melding = "je moet een geboortedatum invoeren!";
    }elseif (empty($achternaam)){
        $melding = "je moet een achternaam invoeren!";
    }elseif (empty($voornaam)){
        $melding = "je moet een voornaam invoeren!";
    }elseif (empty($email)){
        $melding = "je moet een email invoeren!";
    }elseif (empty($telefoon)){
        $melding = "je moet een telefoon invoeren!";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $melding = "Vul een geldig e-mailadres in!";
    }
    else {
      
        $sql = "INSERT INTO leden
    (voornaam, achternaam, email, telefoon, geboortedatum, registratiedatum) VALUES
    (:voornaam, :achternaam, :email, :telefoon, :geboortedatum, CURDATE())";

    $stmt = $conn->prepare($sql);
 
    $stmt->execute([
        'voornaam' => $voornaam,
        'achternaam' => $achternaam,
        'email' => $email,
        'telefoon' => $telefoon,
        'geboortedatum' => $geboortedatum
    ]);
      
    $melding = "Lid succesvol toegevoegd!";
    header("Location: read.php");
    exit();
}}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>MoGym - Lid toevoegen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    
<div class="page-container">

    <h1>Lid toevoegen</h1>
    <p>Voeg een nieuw lid toe aan MoGym.</p>

    <div class="form-container">

        <form method="POST">

            <label>Voornaam</label>
            <input type="text" name="voornaam" required>

            <label>Achternaam</label>
            <input type="text" name="achternaam" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Telefoonnummer</label>
            <input type="text" name="telefoon" required>
            
            <label>Geboortedatum</label>
            <input type="date" name="geboortedatum" required>

            <button type="submit" class="main-button">
                Lid toevoegen
            </button>


        </form>

    </div>

    <a href="../index.php" class="back-button">
        ← Terug naar dashboard
    </a>

</div>


</body>
</html>