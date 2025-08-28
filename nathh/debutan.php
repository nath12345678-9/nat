<?php
$age = 18;
$gender = "Female";

if ($gender == "Female") {
    if ($age ==18){
    echo "You are female debutant";
    } else{
        echo "You are not debutant";
    }  
}elseif ($gender<= "Male" ){
    if ($age >=21){
    echo "You are Male debutant";
    } else{
        echo "You are not debutant";
    }
} else {
    echo "Invalid gender and gender";
}

?>
 