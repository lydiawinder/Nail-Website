<?php
session_start();
header("Content-Type: application/xhtml+xml; charset=UTF-8");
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
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="Images/favicon.svg" />
    <title>Lydia's Nail Site</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Gwendolyn:wght@400;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cause:wght@100..900&amp;family=Gwendolyn:wght@400;700&amp;family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&amp;display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="styles.css" />
    <script src="script.js" defer="defer"></script>
</head>
<body>
    <header>
        <h1><a href="index.html">Lydia's Nail Site</a></h1>
    </header>

    <main>
        <h2 id="messageH3">The following message has been sent:</h2>
        <p>Session ID: <span id="session-id"><?= htmlspecialchars($sessId, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED) ?></span></p>
        <p>Name: <span id="submitted-name"><?= htmlspecialchars($contact["name"], ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED) ?></span></p>
        <p>Email: <span id="submitted-email"><?= htmlspecialchars($contact["email"], ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED) ?></span></p>
        <p>Message: <span id="submitted-message"><?= htmlspecialchars($contact["message"], ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED) ?></span></p>

        <button type="button" onclick="window.location.href='index.html'">Go Back</button>
    </main>

    <footer>Lydia Winder</footer>
</body>
</html>