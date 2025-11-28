<?php  
$catid = $_POST['catid'];  // Access the category ID passed from the AJAX request
$subcategory = $_POST['subcategory'];  // Access the subcategory name

//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
// Check if subcategory already exists
$check = "SELECT * FROM subcategories WHERE subcat_name='$subcategory' AND cat_id='$catid'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) == 0) {
    // Insert new subcategory
    $sql = "INSERT INTO subcategories (subcat_name, cat_id) VALUES ('$subcategory', '$catid')";
    if (mysqli_query($conn, $sql)) {
        echo "Your subcategory has been added successfully.";
    } else {
        echo "There was an error adding the subcategory.";
    }
} else {
    echo "The subcategory already exists.";
}
?>
