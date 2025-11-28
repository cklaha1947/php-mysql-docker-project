
        // Function to get query parameters from the URL
        /* function getQueryParam(param) {
            var urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param); // Get the value of the parameter
        }
 */
        document.addEventListener("DOMContentLoaded", function () {
            /* var data1 = getQueryParam('data1');
            document.getElementById('cartuid').value = data1; */

            // Fetch cart data using AJAX (pure JavaScript)
            var cartuid = document.getElementById('cartuid').value;
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "addtocart.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById('showcartdata').innerHTML = xhr.responseText;
                    // After content is loaded, initialize event listeners for quantity changes
                    initializeQuantityListeners();
                    updateTotalPrice(); // Update total price on page load
                    updateAllTotalPrice(); // Calculate and display total sum on page load
                }
            };
            xhr.send("cartuid=" + cartuid);

            // Function to update total price when quantity changes
            function updateTotalPrice() {
                var rows = document.querySelectorAll('#pqr .child');
                rows.forEach(function (row) {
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
                quantityInputs.forEach(function (input) {
                    input.addEventListener('input', function () {
                        updateTotalPrice(); // Update total price when quantity changes
                        updateAllTotalPrice(); // Recalculate total sum when quantity changes
                    });
                });
            }

            // Function to calculate and update the total sum of all total prices
            function updateAllTotalPrice() {
                var rows = document.querySelectorAll('#pqr .child');
                var totalSum = 0;
                rows.forEach(function (row) {
                    var totalPrice = parseFloat(row.querySelector('.total-price').textContent);
                    if (!isNaN(totalPrice)) {
                        totalSum += totalPrice; // Add each total price to the sum
                    }
                });

                // Display the total sum in the 'totalPrice' element
                document.getElementById('totalPrice').textContent = "Total Price: $" + totalSum.toFixed(2);
            }
        });
   