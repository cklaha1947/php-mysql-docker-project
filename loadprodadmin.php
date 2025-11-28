<?php

$adminid = $_POST['adminid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql = "SELECT * FROM products WHERE admin_id='$adminid'";
$result = mysqli_query($conn, $sql);

$output = "";
$output .= "
                <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Product ID</th>
                                <th>Product Title</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Delete</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
                            <tr>
                                <td style='text-align: center;' >{$row['product_id']}</td>
                                <td style='text-align: center;' >{$row['p_title']}</td>
                                <td style='text-align: center;' >{$row['p_description']}</td>
                                <td style='text-align: center;' >{$row['p_price']}</td>
                                <td><img src='productimages/{$row['pimg']}' style='width:100px; display: block; margin: 0 auto;' /></td>
                                <td style='text-align: center;' ><button class='btn btn-danger'>Delete</button></td>
                                <td style='text-align: center;' ><button class='btn btn-primary'>Update</button></td>
                                
                            </tr>
                ";
}
$output .= "
                            </tbody>
              ";
echo $output;



















?>