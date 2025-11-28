<?php
$product_id = $_POST['product_id'];
//$user_id = $_POST['user_id'];
if ($_POST['user_id'] != 0) {
    $user_id = $_POST['user_id'];
    //$conn = mysqli_connect('localhost', 'root', '', 'ecom');
    include 'db.php';



    $sql1 = "SELECT * FROM cart WHERE product_id='$product_id' AND uid='$user_id'";
    $result1 = mysqli_query($conn, $sql1);
    if (mysqli_num_rows($result1) > 0) {
        echo 0;
    } else {
        $sql = "INSERT INTO cart SET uid='$user_id',product_id='$product_id'";
        $result = mysqli_query($conn, $sql);

        echo 1;
    }

} else {
    echo 2;
}














?>