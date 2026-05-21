<?php
$color = strtolower(readline("Enter traffic light color: "));

switch ($color) {
    case 'red':
        echo "Action: Stop";
        break;
    case 'yellow':
        echo "Action: Prepare to stop";
        break;
    case 'green':
        echo "Action: Go";
        break;
    default:
        echo "Invalid color!";
}
?>