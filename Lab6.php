<?php
 $correctPassword = "admin 123";
 $userPassword = readline("Enter Password: ");

if ($userPassword == $correctPassword) {
    echo "Acess Granted";
} else {
    echo "Acess Denied";
}
?>