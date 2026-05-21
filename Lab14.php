<?php
echo "Menu:\n";
echo "1 = Add\n";
echo "2 = Edit\n";
echo "3 = Delete\n";

$choice = (int)readline("Enter your choice: ");

switch ($choice) {
    case 1:
        echo "Selected action: Add";
        break;
    case 2:
        echo "Selected action: Edit";
        break;
    case 3:
        echo "Selected action: Delete";
        break;
    default:
        echo "Invalid selection!";
}
?>