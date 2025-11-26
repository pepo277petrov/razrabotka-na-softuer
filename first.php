<form>
    <input name="n">
    <input type="submit">
</form>

<?php

if (isset($_GET['n'])) {
    $n = $_GET['n'];

    echo "Triangle with {$n} rows:<br>";

    for ($i = 1; $i <= $n; $i++) {

        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
        echo "<br>";
    }

} else {
    $n = 5;
}

?>
