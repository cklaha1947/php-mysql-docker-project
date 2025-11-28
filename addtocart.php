<?php
$cartuid = $_POST['cartuid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql = "SELECT * FROM cart RIGHT JOIN products ON cart.product_id = products.product_id WHERE cart.uid='$cartuid'";
$result = mysqli_query($conn, $sql);

$output = "";
$output .= "
    <table id='pqr' class='table table-bordered'>
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Total-Price</th>
                <th>Remove From Cart</th>
            </tr>
        </thead>
        <tbody>
";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
        <tr class='child'>
            <td style='text-align: center;'>{$row['product_id']}</td>
            <td style='text-align: center;'>{$row['p_title']}</td>
            <td style='text-align: center;'>{$row['p_description']}</td>
            <td style='text-align: center;' class='price'>{$row['p_price']}</td>
            <td><img src='productimages/{$row['pimg']}' style='width:100px; display: block; margin: 0 auto;' /></td>
            <td><input type='number' name='qntty' class='quantity' value='1' min='1' /></td>
            <td class='total-price'>{$row['p_price']}</td>
            <td style='text-align: center;'><a  class='btn btn-danger cartcommonclass'  id='{$row['product_id']}'>Remove</a></td>
        </tr>
    ";
}
$output .= "
        </tbody>
    </table>
";
echo $output;
?>
