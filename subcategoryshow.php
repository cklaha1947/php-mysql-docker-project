<?php  
$catid=$_POST['catid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql="SELECT * FROM subcategories WHERE cat_id='$catid'";
//$result = mysqli_query($conn,$sql);
//$row = mysqli_fetch_assoc($result);

$result=mysqli_query($conn,$sql);


$output="";
$output .= "
                <select name='subcategory' id='selectsubcat'>
                    <option value='' >--choose Subcategory--</option>
            ";
            while ($row=mysqli_fetch_assoc($result)) {
                $output .= "   <option value='{$row['subcat_id']}' >{$row['subcat_name']}</option>  ";
            }
            $output .= " </select>";

echo $output;



?>