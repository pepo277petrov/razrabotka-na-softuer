
<?php
echo "<div style='font-family: monospace; line-height: 2;'>";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 == 0) {

        echo "<span style='background: lightblue; padding: 5px; margin: 2px; display: inline-block; width: 30px; text-align: center;'>{$i}</span>";
    } else {
        
        echo "<span style='padding: 5px; margin: 2px; display: inline-block; width: 30px; text-align: center;'>{$i}</span>";
    }
}

echo "</div>";
?>
