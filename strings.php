<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $e = $_POST["e"];
    $f = $_POST["f"];

    echo "<h2>Результати роботи з рядками</h2>";

    echo "<h3>а) Спочатку перший, потім другий</h3>";
    echo $e . "<br>";
    echo $f . "<br>";

    echo "<h3>б) Спочатку другий, потім перший</h3>";
    echo $f . "<br>";
    echo $e . "<br>";
}

?>