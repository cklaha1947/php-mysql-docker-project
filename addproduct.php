<?php  
//$conn=mysqli_connect("localhost","root","","ecom");
include 'db.php';

$subcatid=$_POST['subcatid'];
$title=$_POST['title'];
$admin_id=$_POST['adminid'];
$description=$_POST['description'];
$price=$_POST['price'];

if ($_FILES['pimg']['name'] != '' ) {
    $name=$_FILES['pimg']['name'];
    $extension=pathinfo($name,PATHINFO_EXTENSION);
    $valid_extensions=array('jpg','jpeg','png','svg','gif','pdf');
    if (in_array($extension,$valid_extensions)) {
        $new_name=time() . "." . $extension;
        $path = "productimages/" . $new_name;
        move_uploaded_file($_FILES['pimg']['tmp_name'], $path);
        
        $sql="INSERT INTO products SET admin_id='$admin_id',subcat_id='$subcatid',p_title='$title',p_description='$description',	p_price='$price',pimg='$new_name'";
        $result=mysqli_query($conn,$sql);

        
    }
    echo "product added successfully.";
} else {
    echo "please select image.";
}






?>