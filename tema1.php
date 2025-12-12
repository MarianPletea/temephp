<?php

echo "<h2>Exercitiul 1</h2>";

$numere = [];
for ($i = 0; $i < 20; $i++) {
    $numere[$i] = rand(1, 100);
}

echo "Numere generate: ";
foreach ($numere as $n) echo $n . " ";
echo "<br><br>";

$even = 0;
$odd = 0;
foreach ($numere as $n) {
    if ($n % 2 == 0) $even++;
    else $odd++;
}
echo "Numere pare: $even<br>";
echo "Numere impare: $odd<br><br>";

echo "Multipli de 3: ";
foreach ($numere as $n) if ($n % 3 == 0) echo $n . " ";
echo "<br><br>";

echo "Multipli de 4: ";
foreach ($numere as $n) if ($n % 4 == 0) echo $n . " ";
echo "<br><br>";

echo "Multipli de 12: ";
foreach ($numere as $n) if ($n % 12 == 0) echo $n . " ";
echo "<br><br>";

echo "Min: " . min($numere) . "<br>";
echo "Max: " . max($numere) . "<br><br>";



echo "<h2>Exercitiul 2</h2>";

$txt = "programare php";

echo "String: $txt<br>";
echo "String inversat: " . strrev($txt) . "<br><br>";

$vocale = 0;
$consoane = 0;
for ($i = 0; $i < strlen($txt); $i++) {
    $c = strtolower($txt[$i]);
    if (ctype_alpha($c)) {
        if (in_array($c, ['a','e','i','o','u'])) $vocale++;
        else $consoane++;
    }
}
echo "Vocale: $vocale<br>";
echo "Consoane: $consoane<br><br>";



echo "<h2>Exercitiul 3</h2>";

$arr = [5,3,9,3,1,5,8];

$cresc = $arr;
sort($cresc);

$descrescator = $arr;
rsort($descrescator);

echo "Crescator: ";
foreach ($cresc as $v) echo $v . " ";
echo "<br>";

echo "Descrescator: ";
foreach ($descrescator as $v) echo $v . " ";
echo "<br>";

echo "Numere unice: ";
$unic = array_unique($arr);
foreach ($unic as $v) echo $v . " ";
echo "<br><br>";



echo "<h2>Exercitiul 4</h2>";

function factorial($n) {
    $f = 1;
    for ($i = 1; $i <= $n; $i++) $f *= $i;
    return $f;
}

echo "Factorial 5: " . factorial(5) . "<br>";

echo "Primele 15 numere Fibonacci: ";
$fib = [0, 1];
for ($i = 2; $i < 15; $i++) {
    $fib[$i] = $fib[$i-1] + $fib[$i-2];
}
foreach ($fib as $v) echo $v . " ";
echo "<br><br>";



echo "<h2>Exercitiul 5</h2>";

$students = [
    "Andreea" => 85,
    "Ion" => 72,
    "Bob" => 90,
    "Diana" => 55,
    "Eric" => 61
];

echo "Studenti:<br>";
foreach ($students as $name => $grade) {
    echo "$name: $grade<br>";
}
echo "<br>";

$average = array_sum($students) / count($students);
echo "Media: $average<br>";

$maxName = array_keys($students, max($students))[0];
$minName = array_keys($students, min($students))[0];

echo "Nota maxima: $maxName (" . max($students) . ")<br>";
echo "Nota minima: $minName (" . min($students) . ")<br><br>";

echo "Studenti promovati: ";
foreach ($students as $name => $grade) {
    if ($grade >= 60) echo "$name ";
}

?>