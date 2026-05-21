<?php
$age = (int)readline("Enter your age: ");
$citizenship = readline("Enter your citizenship: ");

if ($age >= 18) {
    if ($citizenship == "Filipino") {
        echo "Eligible to vote";
    } else {
        echo "Not eligible to vote";
    }
} else {
    echo "Not eligible to vote";
}
?>