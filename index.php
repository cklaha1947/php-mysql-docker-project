<?php 
session_start();
if (!isset($_SESSION["uid"])) {
    header("Location: home.html");
    exit();
}

?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
    <style>
        .parent {
            display: flex;
            justify-content: space-between;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
        }

        .category {
            width: 500px;
            height: auto;
            border: 1px solid black;
            background-color: chartreuse;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Offcanvas style */
        .offcanvas-body {
            background-color: #f8f9fa;
            color: #495057;
            padding: 30px;
            border-radius: 10px;
        }

        /* Add some spacing between elements */
        .offcanvas-body .user-detail {
            margin-bottom: 20px;
        }

        /* Styling for user picture */
        .user-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        /* Styling for user details labels */
        .user-detail-label {
            font-weight: bold;
            color: #343a40;
        }

        /* Styling for the offcanvas header */
        .offcanvas-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }

        .offcanvas-title {
            font-size: 1.5rem;
        }

        /* Close button */
        .btn-close {
            background-color: #ffffff;
        }

        /* Border for user details */
        .user-detail {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
        }

        /* Highlight user role */
        .user-role {
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>

<body>

    <div
        style="border: 3px solid black;display: flex;flex-direction: row;flex-wrap: wrap;align-items: center;justify-content: center;border-radius:10px;background-color:chartreuse;">
        <h2 style="text-align: center;">Welcome</h2>
        <h1 style="color: red;">"</h1>
        <h1 style="color: red;" id="uname1"></h1>
        <h1 style="color: red;">"</h1>
        <h2>to Admin Panel</h2>
        <div style="display: flex;flex-direction: row;flex-wrap: wrap;align-items: center;justify-content: space-around;">
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">
                User Details
            </button>
            <a href="home.html" class="btn btn-success" id="backtohome">Go to Home</a>
        </div>


    </div>
    <div class="parent">
        <div class="category">
            <h2 style="text-align:center">Choose Category</h2>
            <p style="text-align:center"> <label>Add category: <input type="text" name="category" id="category"></label>
            </p>
            <p style="text-align:center"><input type="submit" value="save" id="savecategorybtn"></p>
        </div>

        <div class="category">
            <h2 style="text-align:center">Choose Subcategory</h2>
            <p style="text-align:center" id="selectoption">




            </p>
            <p style="text-align:center"> <label>Add Subcategory: <input type="text" name="subcategory"
                        id="subcategory"></label></p>
            <p style="text-align:center"><input type="submit" value="save" id="savesubcategorybtn"></p>
        </div>
        <!--Add products-->
        <div class="category">
            <h2 style="text-align:center">Add Products</h2>

            <p style="text-align:center" id="prod-cat"></p>
            <p style="text-align:center"><button id="subcatbtn">Show Subcategory</button></p>
            <p style="text-align:center" id="prod-subcat"></p>

            <form id="form1">

                <p style="text-align:center"><label>Product Title: <input type="text" name="title" id="title"></label>
                </p>
                <p style="text-align:center"><label>Product Description: <input type="text" name="description"
                            id="description"></label></p>
                <p style="text-align:center"><label>Product Price: <input type="number" name="price" id="price"></label>
                </p>
                <p style="text-align:center"><label>Choose Image: <input type="file" name="pimg" id="pimg"></label></p>
                <p style="text-align:center"><label><input type="submit" name="save" id="save"></label></p>
            </form>

        </div>


    </div>
    <hr>
    <?php echo $_SESSION["uid"]; ?>
    <div>
        <div
            style="display: flex;flex-direction: row;justify-content: space-around;align-items: center;flex-wrap: wrap;">
            <h1 style="text-align: center;">My Products</h1>
            <button id="loadprodbtn" class="btn btn-success">Load My Products</button>
        </div>

        <div id="producttable" class="container" style="border: 1px solid black;">

        </div>
    </div>

    <!--offcanvas start-->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">User Details</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="text-center" id="uimg2">
                <!-- User Picture -->

            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Admin ID: </span>
                    <span><input type="number" name="adminid" id="adminid" value=<?php echo $_SESSION["uid"]; ?> readonly></span>
                </div>
            </div>

            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Name:</span>
                    <span id="uname2"></span>
                </div>
            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Email:</span>
                    <span id="uemail2"></span>
                </div>
            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Phone:</span>
                    <span id="uphone2"></span>
                </div>
            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">User Role:</span>
                    <span id="urole2"></span>
                </div>
            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Address:</span>
                    <span id="uaddress2"></span>
                </div>
            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">Pin Code:</span>
                    <span id="upin2"></span>
                </div>
            </div>
            <hr>
        </div>
    </div>

    <!--offcanvas end-->





    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    <script src="./js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {

            //catch the admin id from home.html page:-
            //start:-
            function getQueryParam(param) {
                var urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param); // Get the value of the parameter
            }

            // Get the data parameter from the URL and display it
            //var data = getQueryParam('data');
            //$('#adminid').val(data);

            //end:-



            //category select:-
            function loadselectoption() {
                $.ajax({
                    url: "subcategory.php",
                    type: "POST",
                    success: function (data) {
                        $('#selectoption').html(data);
                    }
                });
            }

            loadselectoption();
            //product-category-fetch
            function productcategoryfetch() {
                $.ajax({
                    url: "productcat.php",
                    type: "POST",
                    success: function (data) {
                        $('#prod-cat').html(data);
                    }
                });
            }
            productcategoryfetch();
            //product-category-fetch-end

            //product category,sub-category fetch from database:-
            $('#subcatbtn').click(function () {
                var catid = $('#selectcatprod').val();
                $.ajax({
                    url: "subcategoryshow.php",
                    type: "POST",
                    data: { catid: catid },
                    success: function (data) {
                        $('#prod-subcat').html(data);
                    }
                });
            });

            //category insert:-
            $('#savecategorybtn').click(function () {
                var category = $('#category').val();
                if (category != '') {
                    $.ajax({
                        url: "category.php",
                        type: "POST",
                        data: { category: category },
                        success: function (data) {
                            $('#category').val('');
                            alert(data);
                            loadselectoption();
                        }
                    });
                } else {
                    alert('Please insert unique category name.');
                }

            });

            //subcategory insert:-

            $('#savesubcategorybtn').click(function () {
                var catid = $('#selectcat').val();
                var subcategory = $('#subcategory').val();
                if (subcategory != '') {
                    $.ajax({
                        url: "subcategoryins.php",
                        type: "POST",
                        data: { subcategory: subcategory, catid: catid },
                        success: function (data) {
                            $('#subcategory').val('');
                            alert(data);
                        }
                    });
                } else {
                    alert('Please insert unique Subcategory name.');
                }

            });
            //add product:-
            $('#form1').on("submit", function (e) {
                e.preventDefault();
                var formdata = new FormData(this);

                var subcatid = $('#selectsubcat').val();
                var adminid = $('#adminid').val();


                formdata.append("subcatid", subcatid);
                formdata.append("adminid", adminid);

                $.ajax({
                    url: "addproduct.php",
                    type: "POST",
                    data: formdata,
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        alert(data);
                        //$('#form1').trigger("reset");

                    }
                });







            });



            $('#loadprodbtn').click(function () {

                var adminid = $('#adminid').val();
                $.ajax({
                    url: "loadprodadmin.php",
                    type: "POST",
                    data: { adminid: adminid },
                    success: function (data) {
                        $('#producttable').empty().append(data);
                    }
                });
            });


            


            //offcanvas data fetch:-

            var adminid = $('#adminid').val();
            $.ajax({
                url: "admindetailscartpage.php",  // PHP file that processes the login
                type: "POST",
                data: { adminid: adminid },
                success: function (data) {
                    var response = JSON.parse(data);  // Parse the JSON response

                    if (response.status === 'success') {
                        // Handle successful login
                        //alert("Logged in as " + response.uname);
                        // Use other response data as needed
                        console.log("User Email: " + response.uname);
                        console.log("User Phone: " + response.uphone);
                        console.log("User PIN: " + response.upin);
                        console.log("User ID: " + response.uid);
                        console.log("User role: " + response.role);
                        console.log("User upic: " + response.upic);
                        console.log("User uaddress: " + response.uaddress);
                        $('#uname1').append(response.uname);
                        $('#uname2').append(response.uname);
                        $('#uemail2').append(response.uemail);
                        $('#uphone2').append(response.uphone);
                        $('#urole2').append(response.role);
                        $('#uaddress2').append(response.uaddress);
                        $('#upin2').append(response.upin);


                        // Redirect to another page or show appropriate content
                    } else {
                        // Handle failed login
                        alert(response.message);
                    }
                }
            });

            $.ajax({
                url: "adminpictocartpage.php",  // PHP file that processes the login
                type: "POST",
                data: { adminid: adminid },
                success: function (data) {
                    $('#uimg2').append(data);
                }
            });
            //back to home page button:-
            /* $('#backtohome').click(function () {
                window.history.back(); // Navigate to the previous page
            }); */









            // alert("Wellcome to admin Page");
        });
    </script>




</body>

</html>