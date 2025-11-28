<?php
//$conn = mysqli_connect('localhost', 'root', '', 'ecom');
include 'db.php';
$limit = 8;
if (isset($_POST['page_no'])) {
    $page = $_POST['page_no'];
} else {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM products LIMIT $offset,$limit";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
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

    $next_page = $page + 1;
    $output .= "
        <div id='pagination' style='width:100%;display:flex;justify-content:center'>
        <button class='btn btn-info' id='ajaxbtn' data-id='{$next_page}'>Load More</button>
        </div>
    ";

    echo $output;
} else {
    echo "";
}
