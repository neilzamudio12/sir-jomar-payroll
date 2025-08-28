<?php
$age = 23;
$gender = "female";

if ($gender == "female"){
    if ($age == 18){
        echo "you are female debutant";
    }else{
        echo "you are not debutant";
    }

} 
elseif ($gender == "male") {
    if($age == 21){
        echo "you are male";

    } else{
        echo "you are not debutant ";
    }
} else {
    echo"Invalid Gender";
}


?>
