<?php 
$catid=$_POST['catid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql="SELECT * FROM subcategories WHERE cat_id='$catid'";
$result = mysqli_query($conn, $sql);


$output = "";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
        
        <button style='margin-right:10px' class='smart-button subcatbtn' id='{$row['subcat_id']}'>{$row['subcat_name']}</button>
    ";
}

echo $output;














?>