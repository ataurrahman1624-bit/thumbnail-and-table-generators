<?php
    $start = $_REQUEST['number'];
    $end = $start + 100;

    for($i = $start; $i <= $end; $i++){
        echo "<h3>table: $i</h3>";

        for($j = 1; $j <= 10; $j++){
            echo "$i x $j = " . ($i * $j) . "<br>";
        }

        echo "<hr>";
    }
?>