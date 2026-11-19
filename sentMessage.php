<?php
session_start();
$sessId = session_id();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["contact"] = [
        "name"    => trim($_POST["name"] ?? ""),
        "email"   => trim($_POST["email"] ?? ""),
        "message" => trim($_POST["message"] ?? ""),
    ];
}
$contact = $_SESSION["contact"] ?? ["name" => "", "email" => "", "message" => ""];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="Images/favicon.svg">
    <title>Lydia's Nail Site</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gwendolyn:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cause:wght@100..900&family=Gwendolyn:wght@400;700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header>
        <h1><a href="index.html">Lydia's Nail Site</a></h1>
    </header>

    <main>
        <h3 id="messageH3">The following message has been sent:</h3>
        <p>Session ID: <span id="session-id"><?= htmlspecialchars($sessId) ?></span></p>
        <p>Name: <span id="submitted-name"><?= htmlspecialchars($contact["name"]) ?></span></p>
        <p>Email: <span id="submitted-email"><?= htmlspecialchars($contact["email"]) ?></span></p>
        <p>Message: <span id="submitted-message"><?= htmlspecialchars($contact["message"]) ?></span></p>

        <button type="back" onclick="window.location.href='index.html'">Go Back</button>
    </main>

    <footer>Lydia Winder</footer>
</body>
</html>