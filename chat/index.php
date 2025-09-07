<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management System</title>
    <style>
        /* ... (CSS styles remain the same) ... */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
 
        .tab {
            display: none;
        }
 
        .active-tab {
            display: block;
        }
 
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
 
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<?php
//include "../db_conn.php"; 
$conn = mysqli_connect("localhost", "root", "", "pharmacy_management");
$sql ="SELECT * from drugs";
$result = $conn->query($sql);
$sql1 ="SELECT * from suppliers";
$result1 = $conn->query($sql1);
?>
<body>
 
<h2>Pharmacy Management System</h2>
<button onclick="openTab('Insert drugsTab')">Insert Drugs</button>
<button onclick="openTab('Update drugsTab')">Update Drugs</button>
<button onclick="openTab('Delete drugsTab')">Delete Drugs</button>
<button onclick="openTab('Insert suppliersTab')">Insert Suppliers</button>
<button onclick="openTab('Update suppliersTab')">Update Suppliers</button>
<button onclick="openTab('Delete suppliersTab')">Delete Suppliers</button>
<button onclick="openTab('displayTab')" >Home</button>
 
 
<!-- Drugs Tab -->
<div id="Insert drugsTab" class="tab active-tab">
    <h3>Drugs Table</h3>
    <!-- Add form for adding drugs -->
    <form action="php/save.php" id="addDrugForm" method="post">
        <label for="drugID">Drug ID:</label>
        <input type="number" id="drugID" name="drug_id" ></br>
        <label for="drugName">Drug Name:</label>
        <input type="text" id="drugName" name="drug_name" required></br>
        <label for="manufacturer">Manufacturer:</label>
        <input type="text" id="manufacturer" name="manufacturer" required></br>
        <label for="unitprice">Unit Price:</label>
        <input type="number" id="unitprice" name="unit_price" required></br>
        <label for="quantityinstock">Quantity in Stock:</label>
        <input type="number" id="quantityinstock" name="quantity_in_stock" required></br>
        <label for="expirydate">Expiry Date:</label>
        <input type="date" id="expirydate" name="expiration_date" required></br>
        <input type="submit" value="Add Drug" name="Add Drug">
       
    </form>
 
</div>
<div id="Update drugsTab" class="tab active-tab">
    <h3>Drugs Table</h3>
    <form action="php/update.php" id="addDrugForm" method="post">
        <label for="drugID">Drug ID:</label>
        <input type="number" id="drugID" name="drug_id" ></br>
        <label for="drugName">Drug Name:</label>
        <input type="text" id="drugName" name="drug_name" required></br>
        <label for="manufacturer">Manufacturer:</label>
        <input type="text" id="manufacturer" name="manufacturer" required></br>
        <label for="unitprice">Unit Price:</label>
        <input type="number" id="unitprice" name="unit_price" required></br>
        <label for="quantityinstock">Quantity in Stock:</label>
        <input type="number" id="quantityinstock" name="quantity_in_stock" required></br>
        <label for="expirydate">Expiry Date:</label>
        <input type="date" id="expirydate" name="expiration_date" required></br>
        <input type="submit" value="Update" name="Update">
    </form>
</div>
<div id="Delete drugsTab" class="tab active-tab">
    <h3>Drugs Table</h3>
    <form action="php/delete.php" id="addDrugForm" method="post">
        <label for="drugID">Drug ID:</label>
        <input type="number" id="drugID" name="drug_id" ></br>
        <input type="submit" value="Delete Drug" name="Delete">
    </form>
</div>
<!-- Suppliers table -->
<div id="Insert suppliersTab" class="tab active-tab" method="post">
    <h3>Suppliers Table</h3>
   
    <form id="addSupplierForm" action="php/save.php" method="post">
        <label for="supplierID">Supplier ID:</label>
        <input type="number" id="supplierID" name="supplier_id" required></br>
        <label for="supplierName">Supplier Name:</label>
        <input type="text" id="supplierName" name="supplier_name" required></br>
        <label for="contactperson">Contact Person:</label>
        <input type="text" id="contactperson" name="contact_person" required></br>
        <label for="phonenumber">Phone Number:</label>
        <input type="text" id="phonenumber" name="phone_number" required></br>
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required></br>
        <input type="submit" value="Add Supplier" name="Add Supplier">
    </form>
</div>

<div id="Update suppliersTab" class="tab active-tab" method="post">
    <h3>Suppliers Table</h3>
   
    <form id="addSupplierForm" action="php/update.php" method="post">
        <label for="supplierID">Supplier ID:</label>
        <input type="number" id="supplierID" name="supplier_id" required></br>
        <label for="supplierName">Supplier Name:</label>
        <input type="text" id="supplierName" name="supplier_name" required></br>
        <label for="contactperson">Contact Person:</label>
        <input type="text" id="contactperson" name="contact_person" required></br>
        <label for="phonenumber">Phone Number:</label>
        <input type="text" id="phonenumber" name="phone_number" required></br>
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required></br>
        <input type="submit" value="Update" name="Update">      
    </form>  
</div>
<div id="Delete suppliersTab" class="tab active-tab" method="post">
    <h3>Suppliers Table</h3>
   
    <form id="addSupplierForm" action="php/delete.php" method="post">
        <label for="supplierID">Supplier ID:</label>
        <input type="number" id="supplierID" name="supplier_id" required></br>
        <input type="submit" value="Delete Supplier" name="Delete">
 
    </form>   
</div>
<!-- Home page -->
<div id="displayTab" class="tab active-tab" method="post">
    <h3>Product Details </h3>
  
    <table align="center" border="1px" style="width:600px; line-height:40px;">  
                          <tr> 
                            <th colspan="7"><h2>Drug Details</h2><th>
    </tr>
    <t> 
                               <th>Drug ID</th>  
                               <th>Drug Name</th>  
                               <th>Manufacturer</th>  
                               <th>Unit Price</th> 
                               <th>Quantity in Stock</th> 
                               <th>Expiry Date</th> 
                          </t>  
                        
                        <?php  
                          while($row = mysqli_fetch_assoc($result))  
                          {  
                          ?>  
                          <tr>  
                               <td><?php echo $row["drug_id"]; ?></td>  
                               <td><?php echo $row["drug_name"];?></td>  
                               <td><?php echo $row["manufacturer"]; ?></td>  
                               <td><?php echo $row["unit_price"]; ?></td> 
                               <td><?php echo $row["quantity_in_stock"]; ?></td> 
                               <td><?php echo $row["expiration_date"]; ?></td>  
                          </tr>  
                          <?php  
                         }  
                          ?> 
                     </table> 
                     <br>
                     <table align="center" border="1px" style="width:600px; line-height:40px;">  
                          <tr> 
                            <th colspan="5"><h2>Supplier Details</h2><th>
    </tr>
    <t> 
                               <th>Supplier ID</th>  
                               <th>Supplier Name</th>  
                               <th>Contact Person</th>  
                               <th>Phone Number</th> 
                               <th>Email</th> 
                          </t>  
                        
                        <?php  
                          while($row1 = mysqli_fetch_assoc($result1))  
                          {  
                          ?>  
                          <tr>  
                               <td><?php echo $row1["supplier_id"]; ?></td>  
                               <td><?php echo $row1["supplier_name"];?></td>  
                               <td><?php echo $row1["contact_person"]; ?></td>  
                               <td><?php echo $row1["phone_number"]; ?></td> 
                               <td><?php echo $row1["email"]; ?></td>  
                          </tr>  
                          <?php  
                         }  
                          ?> 
                     </table> 
                     

</div>

 
<script>
    function openTab(tabId) {
        // Hide all tabs
        var tabs = document.getElementsByClassName("tab");
        for (var i = 0; i < tabs.length; i++) {
            tabs[i].classList.remove("active-tab");
        }
 
        // Show the selected tab
        document.getElementById(tabId).classList.add("active-tab");
    }

</script> 
 
</body>
</html>