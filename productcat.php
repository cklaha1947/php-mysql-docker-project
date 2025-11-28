<?php 
//$conn=mysqli_connect("localhost","root","","ecom");
include 'db.php';

$sql="SELECT * FROM categories";
$result=mysqli_query($conn,$sql);


$output="";
$output .= "
                <select name='category' id='selectcatprod'>
                    <option value='' >--choose category--</option>
            ";
            while ($row=mysqli_fetch_assoc($result)) {
                $output .= "   <option value='{$row['cat_id']}' >{$row['cat_name']}</option>  ";
            }
            $output .= " </select>";

echo $output;




?>