<?php
 $number1 = (int)readline("Enter First Number: ");
 $number2 = (int)readline("Enter Second Number: "); 
 $number3 = (int)readline("Enter Third Number: ");
 $largest = $number1;
 
 if ($number2 > $largest) {
	$largest = $number2;
 if ($number3 > $largest) {
    $largest = $number3;
} 
    echo "The Largest number is: ". $largest;
}
?>