<!DOCTYPE html>
<html>
<head>
    <title>Tablica</title>
</head>
<body>

<?php

$randomArray = createRandomArray();
print_r($randomArray);
?>
<H2> Sposób 1:</H2>
<?php
for ($i = 0; $i < count($randomArray); $i++) {
$id = $i + 1;
?>
<li>
    <?= "$id element tablicy to $randomArray[$i]"; ?>
</li>
<?php
}
?>
<H2> Sposób 2:</H2>
<?php
$id = 0 ;
foreach ($randomArray as $element){
    $id++;
?>
<li>
    <?= "$id element tablicy to $element"; ?>
</li>
<?php
}
?>
<H3> Wartość ostatniego elementu to: <?=$randomArray[$id-1]?></H3>
<?php
// nie modyfikuj kodu poniżej!

// funkcję można definiować poniżej wywołania
// ponieważ w PHP funkcje są deklarowane podczas analizy kodu
// tj. przed jego uruchomieniem
// hoisting znany z JS nie występuje

function createRandomArray()
{
    $arr = [];
    $len = getRandomInteger(1, 10);
    for ($i = 0; $i < $len; $i++) {
        $arr[] = getRandomInteger(1, 100);
    }

    return $arr;
}

function getRandomInteger($min, $max)
{
    return rand($min, $max);
}
?>
</body>
</html>