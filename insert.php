<?php
include("db.php");

// Check if the required data is present in the URL
if (isset($_POST['product_id']) && isset($_POST['user']) && isset($_POST['contact'])) {
    
    // Sanitize inputs to prevent basic SQL injection
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $user       = mysqli_real_escape_string($conn, $_POST['user']);
    $contact    = mysqli_real_escape_string($conn, $_POST['contact']);
    $qty        = mysqli_real_escape_string($conn, $_POST['qty']);

    // Prepare the SQL query
    $sql = "INSERT INTO orders (product_id, customer_name, contact_number, quantity) 
            VALUES ('$product_id', '$user', '$contact', '$qty')";

    if (mysqli_query($conn, $sql)) {
        // Success! Redirect back to the products page with a success message
        echo "<script>
                alert('Order Placed Successfully!');
                window.location.href='index.php';
              </script>";
    } else {
        // Error handling
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    // If someone tries to access insert.php directly without submitting the form
    header("Location: index.php");
}

mysqli_close($conn);
?>