<?php
$colors = ['red', 'green', 'blue', 'yellow', 'black'];

echo "<div style='font-family: Arial, sans-serif;'>";

foreach ($colors as $color) {
    
    $darkTextColors = [ 'yellow', 'blue', 'red',];
    $textColor = in_array($color, $darkTextColors) ? 'black' : 'white';

    echo "<p style='background-color: $color; color: $textColor; padding: 10px;'>Цветът е $color</p>";
}

echo "</div>";
?>
