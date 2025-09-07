<?php
include "../db_conn.php";
// Function to sanitize input data
//function sanitizeInput($data) {
//    global $conn;
//    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
//}
 
// Function to handle form submissions
//function handleFormSubmission() {
  //  global $conn;
 
       if ($_SERVER["REQUEST_METHOD"] == "POST") {
            //Handle drugs form submission
            if (isset($_POST['supplier_id'])) {
                $supplierID = $_POST['supplier_id'];
                $supplierName = $_POST['supplier_name'];
                $contactperson = $_POST['contact_person'];
                $phoneNumber = $_POST['phone_number'];
                $email = $_POST['email'];
                
    
                // Add more drug fields as needed and insert into the 'drugs' table
                $sql = "INSERT INTO suppliers (supplier_id,supplier_name,contact_person,phone_number,email) VALUES ('$supplierID','$supplierName','$contactperson','$phoneNumber','$email')";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                echo "Supplier inserted Successfully";
            }
        // Handle suppliers form submission
        // Similar logic for other forms
         }
        // Redirect to prevent form resubmission on page refresh
        // header("Location: ".$_SERVER['PHP_SELF']);
        // exit();
     //}
 
// Call the function to handle form submissions
//handleFormSubmission();
?>