<?php

// indexed array
$fruits = ["Banana", "Apple", "Orange", "Mango"];

# assign using index
$fruits[0] = "Banana";
$fruits[1] = "Apple";
$fruits[2] = "Orange";
$fruits[3] = "Mango";

print_r($fruits);
echo "<br>";
echo count($fruits);
echo "<br>";

//individual display
echo $fruits[0] . "<br>";
echo $fruits[3];
echo "<br><br>";

//display all
/*
    foreach(array_name  as  variable_value){
        Codes here are executed repeatedly
        until it reaches the last array element
    }
*/
$fruits = ["Banana", "Apple", "Orange", "Mango"];

foreach($fruits as $fruit){
    echo $fruit . "<br>";
}

?>