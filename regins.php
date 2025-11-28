<?php   

$uname = $_POST["uname"];
$uemail = $_POST["uemail"];
$upwd = md5($_POST["upwd"]);
//$upwd = hash('sha256',$_POST["upwd"]);
$uphone = $_POST["uphone"];
$uaddress = $_POST["uaddress"];
$upin = $_POST["upin"];
$role = $_POST["role"];

if ( $_FILES['upic']['name'] != '') {
    $name = $_FILES['upic']['name'];
    $extension = pathinfo($name, PATHINFO_EXTENSION);
    $valid_extensions = array('jpg','jpeg','png','pdf','svg','gif');
    if ( in_array($extension, $valid_extensions) ) {
        $new_name = time().'.'.$extension;
        $path='userimages/'.$new_name;
        move_uploaded_file($_FILES['upic']['tmp_name'], $path);
        
        //$conn = mysqli_connect('localhost', 'root', '', 'ecom');
        include 'db.php';
        $sqlins="INSERT INTO users SET uname='$uname',uemail='$uemail',upwd='$upwd',uphone='$uphone',uaddress='$uaddress',upin='$upin',role='$role',upic='$new_name'";
        $sqlsel="SELECT * FROM users WHERE uemail='$uemail' OR uphone='$uphone'";
        $resultsel=mysqli_query($conn,$sqlsel);
        if (mysqli_num_rows($resultsel)>0) {
            echo 0;
        } else {
            mysqli_query($conn,$sqlins);
            echo 1;
        }
        
       

    }
} else {
    echo 2;
}














?>