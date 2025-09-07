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
            $sql1 = "INSERT INTO drugs (drug_id,drug_name,manufacturer,unit_price,quantity_in_stock,expiration_date) VALUES ('$drugID','$drugName','$manufacturer','$unitprice','$quantityinstock','$expirydate')";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute();
            echo "Drug inserted Successfully";

     }
        if (isset($_POST['supplier_id'])) {
          $supplierID = $_POST['supplier_id'];
          $supplierName = $_POST['supplier_name'];
          $contactperson = $_POST['contact_person'];
          $phoneNumber = $_POST['phone_number'];
          $email = $_POST['email'];
          

          // Add more drug fields as needed and insert into the 'drugs' table
          $sql2 = "INSERT INTO suppliers (supplier_id,supplier_name,contact_person,phone_number,email) VALUES ('$supplierID','$supplierName','$contactperson','$phoneNumber','$email')";
          $stmt2 = $conn->prepare($sql2);
         // echo "Supplier prep Successfully";
          $stmt2->execute();
          echo "Supplier inserted Successfully";
      }
      
      
    //  if ($_SERVER["REQUEST_METHOD"] == "POST"&& !empty( $_GET['drug_id'] )) {
    //   $sql="select * from drugs;
    //   $res=mysql_query( $sql, $con );
    //   $stmt = $conn->prepare($sql);
    //   $stmt->execute();

    //            if( $stmt1 ){
    //                while( $rs=mysql_fetch_object( $stmt ) ){
    //                    echo $rs->drugID, $rs->drugName, $rs->manufacturer, $rs->unitprice,$rs->quantityinstock, $rs->expirydate;
    //                }
    //            } else {
    //                echo 'no results';
    //            }

      
   }
?>