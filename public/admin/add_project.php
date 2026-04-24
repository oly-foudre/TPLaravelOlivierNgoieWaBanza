<?php
// CONNEXION DB
$conn = new mysqli("localhost", "root", "", "portefolio_db");

// Vérification connexion
if ($conn->connect_error) {
    die("Erreur DB: " . $conn->connect_error);
}

// TEST SIMPLE (tu peux enlever après)
echo "Connexion OK à la base de données<br>";

// Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupération des données
    $title = $_POST["title"] ?? '';
    $subtitle = $_POST["subtitle"] ?? '';
    $description = $_POST["description"] ?? '';
    $status = $_POST["status"] ?? 'en cours';
    $live_demo = $_POST["live_demo"] ?? '';
    $slug = strtolower(str_replace(" ", "-", $title));

    // INSERT SQL
    $sql = "INSERT INTO projects (title, subtitle, description, status, live_demo, slug)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $title, $subtitle, $description, $status, $live_demo, $slug);

    if ($stmt->execute()) {
        echo "Projet ajouté avec succès ✔";
        // redirection dashboard (optionnel)
        // header("Location: /PortefolioOlivier/dashboard.blade.php");
    } else {
        echo "Erreur lors de l'insertion ❌";
    }

    $stmt->close();
}

$conn->close();
?>