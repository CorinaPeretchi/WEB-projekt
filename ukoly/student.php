<?php

$movies = ["Avatar", "Titanic", "Shrek", "Gladiátor"];

echo "První film: " . $movies[0] . "<br>";
echo "Poslední film: " . $movies[3] . "<br>";

$movies[] = "Harry Potter";

echo "Celkový počet filmů: " . count($movies);
?>

<?php
<h2>Ukol B</h2>

<ol>
    <?php
    foreach ($movies as $movie) {
        echo "<li>" . $movie . "</li>";
    }
    ?>
</ol>

<?php
<h3>Ukol C</h3>
