<?php
 $grade=(int)readline("Enter Student's Grade: ");
 if ($grade >= 90 && $grade <= 100) {
	echo "Exellent";
} elseif ($grade >= 80 && $grade <= 89) {
    echo "Good";
} elseif ($grade >= 70 && $grade <= 79) {
    echo "Average";
} else {
    echo "Failed";
}
?>