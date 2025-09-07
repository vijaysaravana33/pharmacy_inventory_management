<?php 
   $sql ="SELECT * from drugs";
   $result = $conn->query($sql);
//    $result = $conn->prepare($query);
//    $result->execute();
   ?>
<!DOCTYPE html>
<html lang="en">
<title>Display Data</title>
<body>
<table align="center" border="1px" style="width:600px; line-height:40px;">  
                          <tr> 
                            <th colspan="4"><h2>Drug Details</h2><th>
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
                        </body>
                        </html>