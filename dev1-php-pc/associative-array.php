<?php

// associative array
$ages = ["Mark" => 20, "Jackson" => 26, "Lucas" => 21];

print_r($ages);
echo "<br>";

//individual display
echo $ages["Mark"] . "<br>";
echo $ages["Lucas"] . "<br>";
echo "<br><br>";

//display all
/*
    foreach(array_name  as  key  => value){
        Codes here are executed repeatedly
        until it reaches the last array element
    }
*/
$ages = ["Mark" => 20, "Jackson" => 26, "Lucas" => 21];

foreach($ages as $name_key => $a_value){
    echo $name_key . " is " . $a_value . "<br>";
}


?>