<?php
session_start();
if (isset($_SESSION["uid"])) {
    $uid = $_SESSION["uid"];
    //$conn = mysqli_connect("localhost", "root", "", "ecom");
    include 'db.php';

    $sql = "SELECT * FROM users WHERE uid='$uid'";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // Create an associative array to send multiple pieces of data
    $response = array(
        'status' => 'success',
        'uname' => $row['uname'],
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

