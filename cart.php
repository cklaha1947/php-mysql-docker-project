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
        style="border: 3px solid black;display: flex;flex-direction: row;flex-wrap: wrap;align-items: center;justify-content: space-around;border-radius:10px;background-color:chartreuse;">
        <h2>My Cart</h2>
        <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
            aria-controls="offcanvasExample">
            User Details
        </button>
        <button id="pay" class="btn btn-info">Checkout Payment</button>
        <a class="btn btn-success" id="backtohome">Go to Home</a>

    </div>
    <div id="header"
        style="margin-top: 10px;border: 3px solid black;display: flex;flex-direction: row;flex-wrap: wrap;align-items: center;justify-content: space-around;border-radius:10px;background-color:chartreuse;">

        <div
            style="border: 3px solid black;border-radius: 10px;padding: 10px 10px;margin: 5px 5px;background-color: yellow;">
            <h3 style="color: black;" id="totalPrice"></h3>
        </div>
        <div style="border: 3px solid black;border-radius: 10px;padding: 10px 10px;margin: 5px 5px;">
            <h3>Order Date-Time: </h3><h5 id="date" style="color: red;"></h5>
        </div>


    </div>
    <div
        style="display: flex;flex-direction: row;flex-wrap: wrap;align-items: center;justify-content: center;border-radius:10px;">
        <h2 style="text-align: center;">Welcome</h2>
        <h1 style="color: red;">"</h1>
        <h1 style="color: red;" id="uname1"></h1>
        <h1 style="color: red;">"</h1>
        <h2>to Cart Page</h2>

    </div>


    <!--offcanvas start-->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">User Details</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body" id="offcanvas-user-details">
            <div class="text-center" id="uimg2">
                <!-- User Picture -->

            </div>


            <div class="user-detail">
                <div class="d-flex justify-content-between">
                    <span class="user-detail-label">User ID: </span>
                    <span><input type="number" name="cartuid" id="cartuid" value=<?php echo $_SESSION["uid"]; ?> readonly></span>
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
    <div id="showcartdata">

    </div>



    <!-- Display Total Price -->



    <!-- Optional JavaScript -->
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>


    <!-- <script src="./cart.js"></script> -->
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script>
        var customer_name = "";
        var customer_email = "";
        var customer_phone = "";
        var customer_amount = "";
        var customer_pin = "";
        var customer_orderid = "";

        // First: Make a GLOBAL function
        function loadfreshcartdata() {
            var cartuid = document.getElementById('cartuid').value;
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "addtocart.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('showcartdata').innerHTML = xhr.responseText;
                    initializeQuantityListeners();
                    updateTotalPrice();
                    updateAllTotalPrice();
                }
            };
            xhr.send("cartuid=" + cartuid);
        }

        // Function to update total price when quantity changes
        function updateTotalPrice() {
            var rows = document.querySelectorAll('#pqr .child');
            rows.forEach(function(row) {
                var price = parseFloat(row.querySelector('.price').textContent); // Get the price of the product
                var quantity = parseInt(row.querySelector('.quantity').value); // Get the quantity entered
                if (isNaN(price) || isNaN(quantity)) return; // Skip if price or quantity is not valid
                var totalPrice = price * quantity; // Calculate the total price
                row.querySelector('.total-price').textContent = totalPrice.toFixed(2); // Update the total price
            });
        }

        // Initialize event listeners for quantity change
        function initializeQuantityListeners() {
            var quantityInputs = document.querySelectorAll('#pqr .quantity');
            quantityInputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    updateTotalPrice(); // Update total price when quantity changes
                    updateAllTotalPrice(); // Recalculate total sum when quantity changes
                });
            });
        }

        // Function to calculate and update the total sum of all total prices
        function updateAllTotalPrice() {
            var rows = document.querySelectorAll('#pqr .child');
            var totalSum = 0;
            rows.forEach(function(row) {
                var totalPrice = parseFloat(row.querySelector('.total-price').textContent);

                if (!isNaN(totalPrice)) {
                    totalSum += totalPrice; // Add each total price to the sum
                }

            });

            // Display the total sum in the 'totalPrice' element
            document.getElementById('totalPrice').textContent = "Total Price: Rs. " + totalSum.toFixed(2) + " /-";
            customer_amount = totalSum;
        }

        $(document).ready(function() {

            //Current date and time Clock of Order:-
            function updateClock() {
                var now = new Date();

                var date = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0');

                var time = String(now.getHours()).padStart(2, '0') + ':' +
                    String(now.getMinutes()).padStart(2, '0') + ':' +
                    String(now.getSeconds()).padStart(2, '0');

                var dateTime = date + ' ' + time;

                $('#date').text(dateTime);
            }

            // Call once immediately, then every second
            updateClock();
            setInterval(updateClock, 1000);

            var cartuid = $('#cartuid').val();
            $.ajax({
                url: "userdetailscartpage.php", // PHP file that processes the login
                type: "POST",
                data: {
                    cartuid: cartuid
                },
                success: function(data) {
                    var response = JSON.parse(data); // Parse the JSON response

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

                        customer_name = response.uname;
                        customer_email = response.uemail;
                        customer_phone = response.uphone;
                        customer_pin = response.upin;



                        // Redirect to another page or show appropriate content
                    } else {
                        // Handle failed login
                        alert(response.message);
                    }
                }
            });

            $.ajax({
                url: "userpictocartpage.php", // PHP file that processes the login
                type: "POST",
                data: {
                    cartuid: cartuid
                },
                success: function(data) {
                    $('#uimg2').append(data);
                }
            });
            //back to home page button:-
            $('#backtohome').click(function() {
                window.location.href = "http://localhost/ecom_ajax/home.html#"; // Navigate to the previous page
            });

            $("#pay").click(function() {


                //console.log(customer_name);alert(customer_amount);

                $.ajax({
                    url: "order.php",
                    type: "POST",
                    data: {
                        plan: "silver",
                        amount: customer_amount,
                        name: customer_name,
                        email: customer_email,
                        phone: customer_phone,
                        pin: customer_pin,
                    },
                    success: function(res) {
                        var data = JSON.parse(res);
                        var order_id = data.order_id; // 🔥 Correct key is 'id' not 'order_id'
                        // customer_orderid = data.id;
                        var amount = data.amount; // 🔥
                        var name = data.name; // 🔥
                        var email = data.email; // 🔥
                        var phone = data.phone; // 🔥
                        var pin = data.pin;
                        startPayment(order_id, amount, name, email, phone, pin);
                        //alert(name,email,order_id);
                    }
                });
            });
            //remove from cart:-
            $('#showcartdata').on('click', '.cartcommonclass', function() {
                var product_id = $(this).attr('id');
                var user_id = $('#cartuid').val();
                //var product_title = $(this).val();
                //alert(product_id + ' ' + user_id);

                if (confirm("Are you sure to remove from cart having id= " + product_id)) {
                    $.ajax({
                        url: "removefromcart.php",
                        type: "POST",
                        data: {
                            product_id: product_id,
                            user_id: user_id
                        },
                        success: function(data) {
                            if (data == 1) {
                                loadfreshcartdata();
                            }


                        }
                    });
                }



                //alert(user_id);
                //console.log(product_id);
                //console.log(user_id);

            });



        });

        //js code start:-


        // Function to get query parameters from the URL
        /* function getQueryParam(param) {
            var urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param); // Get the value of the parameter
        }
 */
        document.addEventListener("DOMContentLoaded", function() {

            loadfreshcartdata();

        });

        //Convert to pdf the cart products using jsPdf and html2Canvus javascript libraries
        // Define an async function to generate and download the PDF


        /*  function startPayment(order_id, amount) {
             var options = {
                 key: "rzp_test_JK9JsR5Kp2cTVk",
                 amount: amount,
                 currency: "INR",
                 name: "CHANCHAL KUMAR LAHA",
                 description: "I Love Physics",
                 image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                 order_id: order_id,
                 prefill: {
                     name: "Gaurav Kumar",
                     email: "gaurav.kumar@example.com",
                     contact: "9000090000"
                 },
                 theme: {
                     "color": "#3399cc"
                 },
                 handler: function(response) {
                     downloadFullPagePDF();
                     window.location.href = "https://github.com/cklaha1947";
                 }
             };
             var rzp = new Razorpay(options);
             rzp.open();
             rzp.on('payment.failed', function(response) {
                 alert(response.error.code);
                 alert(response.error.description);
                 alert(response.error.source);
                 alert(response.error.step);
                 alert(response.error.reason);
                 alert(response.error.metadata.order_id);
                 alert(response.error.metadata.payment_id);
             });
         }

         async function downloadFullPagePDF() {
             const {
                 jsPDF
             } = window.jspdf;

             html2canvas(document.body, {
                 scrollY: -window.scrollY,
                 useCORS: true
             }).then(canvas => {
                 const pdf = new jsPDF('p', 'pt', 'a4');
                 const imgData = canvas.toDataURL("image/png");
                 const pageWidth = pdf.internal.pageSize.getWidth();
                 const imgProps = pdf.getImageProperties(imgData);
                 const pageHeight = (imgProps.height * pageWidth) / imgProps.width;

                 pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, pageHeight);

                 // Correct way (no .then needed here)
                 const blob = pdf.output('blob');

                 const formData = new FormData();
                 const fileName = "order_" + Date.now() + ".pdf";
                 formData.append("pdf", blob, fileName);

                 fetch("send_pdf_email.php", {
                         method: "POST",
                         body: formData
                     })
                     .then(res => res.text())
                     .then(response => {
                         alert(response);
                     })
                     .catch(err => {
                         alert("Error: " + err.message);
                     });
             });
         } */




        function startPayment(order_id, amount, name, email, phone, pin) {

            var options = {
                key: "rzp_test_JK9JsR5Kp2cTVk",
                amount: amount,
                currency: "INR",
                name: "CHANCHAL KUMAR LAHA",
                description: "I Love Physics",
                image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                order_id: order_id,
                prefill: {
                    name: name,
                    email: email,
                    contact: phone,
                    pin: pin
                },
                theme: {
                    "color": "#3399cc"
                },
                handler: function(response) {
                    // ✅ After payment success, first generate and send PDF
                    generateAndSendPDF(order_id, amount, name, email, phone, pin).then(() => {
                        // ✅ Then after sending email, redirect
                        window.location.href = "http://localhost/ecom_ajax/home.html#";
                    });
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();

            rzp.on('payment.failed', function(response) {
                alert(response.error.code);
                alert(response.error.description);
                alert(response.error.source);
                alert(response.error.step);
                alert(response.error.reason);
                alert(response.error.metadata.order_id);
                alert(response.error.metadata.payment_id);
            });
        }

        async function generateAndSendPDF(order_id, amount, name, email, phone, pin) {
            const {
                jsPDF
            } = window.jspdf;

            // Get user details dynamically, you can replace these with actual dynamic values from your application
            const customerName = name;
            const customerEmail = email;
            const customerPhone = phone;
            const customerPin = pin;
            const customerOrderId = order_id;
            const customerAmount = amount;

            try {
                // Create a canvas of the page content
                const canvas = await html2canvas(document.body, {
                    scrollY: -window.scrollY,
                    useCORS: true
                });

                const pdf = new jsPDF('p', 'pt', 'a4');
                const imgData = canvas.toDataURL("image/png");
                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgProps = pdf.getImageProperties(imgData);
                const pageHeight = (imgProps.height * pageWidth) / imgProps.width;

                pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, pageHeight);

                // Generate the PDF as a blob
                const blob = await pdf.output('blob');

                const formData = new FormData();
                const fileName = "order_" + Date.now() + ".pdf";
                formData.append("pdf", blob, fileName);

                // Include additional dynamic data (user details)
                formData.append("customerName", customerName);
                formData.append("customerEmail", customerEmail);
                formData.append("customerPhone", customerPhone);
                formData.append("customerPin", customerPin);
                formData.append("customerOrderId", customerOrderId);
                formData.append("customerAmount", customerAmount);

                // Send the PDF along with user data to the server
                const res = await fetch("send_pdf_email.php", {
                    method: "POST",
                    body: formData
                });
                const responseText = await res.text();
                alert(responseText);

            } catch (error) {
                alert("Error generating or sending PDF: " + error.message);
            }
        }
    </script>

</body>

</html>