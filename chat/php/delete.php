<?php
include "../db_conn.php";

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
       if (isset($_POST['drug_id'])) {
            $drugID = $_POST['drug_id'];
            $sql1 = "DELETE from drugs  WHERE drug_id='$drugID'";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute();
            echo "Drug deleted Successfully";
     }
     if (isset($_POST['supplier_id'])) {
        $supplierID = $_POST['supplier_id'];
        $sql2 = "DELETE from suppliers  WHERE supplier_id='$supplierID'";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute();
        echo "Supplier deleted Successfully";
 }
    }
     ?>