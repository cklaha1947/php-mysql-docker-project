<?php     


$timestamp = strtotime("2025-03-16 12:00:00");  // Create a timestamp for a specific date
$output = date("l, F j, Y h:i:s A", $timestamp);  // Output: Sunday, March 16, 2025 12:00:00 PM

echo $output;








?>