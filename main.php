<?php

// var

$name = "Azzam";
$age = 19;
$scores = [85, 92, 78, 90]; // array

echo "<h2>Welcome, $name!</h2>";
echo "Your age is: $age<br><br>";



// if/else 

echo "<h3>Age Category</h3>";
if ($age < 13) {
    echo "You are a child.<br><br>";
} elseif ($age < 20) {
    echo "You are a teenager.<br><br>";
} else {
    echo "You are an adult.<br><br>";
}


// Switchh
$dayNumber = rand(1, 7); 

echo "<h3>Day of the Week (Switch)</h3>";
echo "Random day number: $dayNumber<br>";

switch ($dayNumber) {
    case 1:
        echo "Monday<br>";
        break;
    case 2:
        echo "Tuesday<br>";
        break;
    case 3:
        echo "Wednesday<br>";
        break;
    case 4:
        echo "Thursday<br>";
        break;
    case 5:
        echo "Friday<br>";
        break;
    case 6:
        echo "Saturday<br>";
        break;
    case 7:
        echo "Sunday<br>";
        break;
    default:
        echo "Invalid day.<br>";
}



// FOREACH LOOP (Arrays)

echo "<h3>Your Scores</h3>";
foreach ($scores as $score) {
    echo "Score: $score<br>";
}



// FOR LOOP

echo "<h3>For Loop Example</h3>";
for ($i = 1; $i <= 5; $i++) {
    echo "Counting... $i<br>";
}



// WHILE LOOP

echo "<h3>While Loop</h3>";
$counter = 3;

while ($counter > 0) {
    echo "Countdown: $counter<br>";
    $counter--;
}


// FUNCTION EXAMPLE

function averageScore($arr) {
    $sum = 0;
    foreach ($arr as $item) {
        $sum += $item;
    }
    return $sum / count($arr);
}

echo "<h3>Average Score</h3>";
echo "Your average score is: " . averageScore($scores);

?>
