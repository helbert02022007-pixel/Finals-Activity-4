<?php
$grade = strtoupper(readline("Enter letter grade (A, B, C, D, F): "));

switch ($grade) {
    case 'A':
        echo "Excellent - Outstanding performance";
        break;
    case 'B':
        echo "Good - Above average performance";
        break;
    case 'C':
        echo "Average - Satisfactory performance";
        break;
    case 'D':
        echo "Passing - Below average performance";
        break;
    case 'F':
        echo "Failed - Needs improvement";
        break;
    default:
        echo "Invalid grade!";
}