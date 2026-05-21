<?php
$num1 = (float)readline("Enter first number: ");
$num2 = (float)readline("Enter second number: ");
$operator = readline("Enter operator (+, -, *, /): ");

switch ($operator) {
    case '+':
        $result = $num1 + $num2;
        echo "Result: " . $num1 . " + " . $num2 . " = " . $result;
        break;
    case '-':
        $result = $num1 - $num2;
        echo "Result: " . $num1 . " - " . $num2 . " = " . $result;
        break;
    case '*':
        $result = $num1 * $num2;
        echo "Result: " . $num1 . " * " . $num2 . " = " . $result;
        break;
    case '/':
        if ($num2 != 0) {
            $result = $num1 / $num2;
            echo "Result: " . $num1 . " / " . $num2 . " = " . $result;
        } else {
            echo "Error: Cannot divide by zero!";
        }
        break;
    default:
        echo "Invalid operator!";
}
?>