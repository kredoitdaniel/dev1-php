<?php

/*
    for(init_counter;  condition;  update_statement){  ---> outer for loop
        
        for(init_counter;  condition;  update_statement){  ---> inner for loop
            loop body
        }
    }
    
    outerloop -> creates row
    innerloop -> creates column
*/

for($row = 1; $row <= 5; $row++){ // outer for loop will create row
    for($col = 1; $col <= 5; $col++){ // inner for loop will create column
        echo "* ";
    }
    echo "<br>";
}

?>