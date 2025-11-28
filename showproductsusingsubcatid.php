<?php
$subcatid = $_POST['subcatid'];
//$conn = mysqli_connect('localhost', 'root', '', 'ecom');
include 'db.php';
$sql = "SELECT * FROM products WHERE subcat_id='$subcatid'";
$result = mysqli_query($conn, $sql);


$output = "";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
        
       <div class='card' style='width: 18rem;cursor: pointer; '>
            <div class='card-img-container'>
                <img src='./productimages/{$row['pimg']}' class='card-img-top' alt='..'>
            </div>
            
            <div class='card-body'>
                    <div style='display: flex;flex-direction: row;justify-content: space-between;align-items: center;'>
                        <h5 class='card-title' style='background-color: yellow;'>{$row['p_title']}</h5>
                        <button class='btn btn-success'>Rs.{$row['p_price']}/-</button>
                    </div>
                    <p class='card-text'>{$row['p_description']}</p>
                    <div style='display: flex;justify-content: center;'>
                        <a id='{$row['product_id']}'  class='btn btn-danger prodcommonclass' style='text-align: center;'>Add To Cart</a>
                    </div>
                
            </div>
        </div>

    ";
}

echo $output;














?>