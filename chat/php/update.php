<?php
include "../db_conn.php"; 
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
       if (isset($_POST['drug_id'])) {
            $drugID = $_POST['drug_id'];
            $drugName = $_POST['drug_name'];
            $manufacturer = $_POST['manufacturer'];
            $unitprice = $_POST['unit_price'];
            $quantityinstock = $_POST['quantity_in_stock'];
            $expirydate = $_POST['expiration_date'];
 
            // Add more drug fields as needed and insert into the 'drugs' table
            $sql1 = "UPDATE drugs SET drug_name='$drugName',manufacturer='$manufacturer',unit_price='$unitprice',quantity_in_stock='$quantityinstock',expiration_date='$expirydate' WHERE drug_id='$drugID'";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute();
            echo "Drug updated Successfully";
     }
     if (isset($_POST['supplier_id'])) {
            $supplierID = $_POST['supplier_id'];
            $supplierName = $_POST['supplier_name'];
            $contactperson = $_POST['contact_person'];
            $phoneNumber = $_POST['phone_number'];
            $email = $_POST['email'];
            $sql2 = "UPDATE suppliers SET supplier_name='$supplierName',contact_person='$contactperson',phone_number='$phoneNumber',email='$email'WHERE supplier_id='$supplierID' ";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->execute();
            echo "Supplier updated Successfully";
  }
    }

     ?>