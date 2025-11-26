<?php
session_start();

if (!isset($_SESSION['items'])) {
    $_SESSION['items'] = [];
}

if (isset($_POST['item']) && $_POST['item'] !== '') {

    $_SESSION['items'][] = $_POST['item'];
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Въвеждане в масив</title>
</head>
<body>
    <h2>Въведете стойност:</h2>
    <form method="post">
        <input type="text" name="item" placeholder="Напиши нещо" required>
        <button type="submit">Добави</button>
    </form>

    <h3>Въведените стойности:</h3>
    <ul>
        <?php
        
        foreach ($_SESSION['items'] as $value) {
            echo "<li>" . htmlspecialchars($value) . "</li>";
        }
        ?>
    </ul>
</body>
</html>
