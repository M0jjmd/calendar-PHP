<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuari = $_POST['usuari'] ?? '';
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($usuari === "daw" && $contrasenya === "2025") {
        $_SESSION['usuari'] = $usuari;
        header("Location: calendari.php");
        exit();
    } else {
        $error = "Usuari o contrasenya incorrectes.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Login calendari</title>
</head>

<body>
    <div id="contenedorLogin">
        <h2 id="loginTitle">Login</h2>
        <form id="loginForm" action="" method="post">
            <label for="usuari">Usuari:</label>
            <input type="text" name="usuari" id="usuari" placeholder="Usuari" required>

            <label for="contrasenya" id="labelPswrd">Contrasenya:</label>
            <input type="text" name="contrasenya" id="contrasenya" placeholder="Contrasenya" required>

            <button id="loginButton" type="submit">Login</button>
        </form>
        <p style="color:red;"><?= $error ?></p>
    </div>
</body>

</html>