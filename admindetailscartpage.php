<?php 




session_start();
$adminid=$_POST['adminid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';

$sql = "SELECT * FROM users WHERE uid='$adminid'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Store username in session
    $_SESSION['un'] = $row['uname'];

    // Create an associative array to send multiple pieces of data
    $response = array(
        'status' => 'success',
        'message' => 'Logged in successfully.',
        'uname' => $row['uname'],
        // Returning the hashed password, but ideally, this shouldn't be done
        'uemail' => $row['uemail'],
        'uphone' => $row['uphone'],
        'upin' => $row['upin'],
        'role' => $row['role'],
        'uaddress' => $row['uaddress'],
        'upic' => $row['upic'],
        'uid' => $row['uid'],
    );

    // Echo the response as a JSON object
    echo json_encode($response);
} else {
    $_SESSION['un'] = '';

    // Create a response for failed login
    $response = array(
        'status' => 'failed',
        'message' => 'Invalid credentials.',
        'uname' => '',
        'uemail' => '',
        'uphone' => '',
        'upin' => ''
    );

    // Echo the response as a JSON object
    echo json_encode($response);
}
?>



