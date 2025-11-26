<form>
    <input name="n" placeholder="Въведи размер">
    <input type="submit" value="Покажи квадрат">
</form>

<?php

if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];

    echo "Square with side {$n}:<br>";

    for ($i = 1; $i <= $n; $i++) {
        for ($j = 1; $j <= $n; $j++) {
            echo "*";
        }
        echo "<br>";
    }

} else {
    $n = 5;
}

?>
