<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>

   <style>
      table, th, td {
  border: 1px solid black;
}
   </style>
</head>
<body>
   <h1>Register Form</h1>
   <form action="form.php" method="post">
      <label >Name:</label>
      <input type="text" name="name"><br><br>
      <label>Mobile:</label>
      <input type="tel" name="mobile"><br><br>
      <label>Address:</label>
      <input type="text" name="address"><br><br>
      <input type="submit" value="Submit">
   </form>

   <div>
      <table>
         <tr>
            <th>id</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Address</th>
         </tr>
         
        <?php
         // 1. Database connection details
         $servername = "localhost";
         $username   = "root";
         $password   = "";
         $dbname     = "riyon";

         // 2. Create connection
         $conn = new mysqli($servername, $username, $password, $dbname);

         // 3. Check connection
         if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
         }
         // 4. Fetch data from the database
         $sql = "SELECT id, name, mobile, address FROM user";
         $result = $conn->query($sql);

         if($result->num_rows > 0) {
             while($row = $result->fetch_assoc()) {
                   echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . $row['name'] . "</td>
                            <td>" . $row['mobile'] . "</td>
                            <td>" . $row['address'] . "</td>
                         </tr>";

         }
      }else{
            echo "<tr><td colspan='4'>No records found</td></tr>";
           
         }
         

         ?>

      </table>
   </div>
</body>
</html>