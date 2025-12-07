<?php
$name = $_POST['name'];
$mobile = $_POST['mobile']; 
$address = $_POST['address'];


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "riyon";  

$conn = new mysqli($servername, $username, $password, $dbname);


    $sql = "INSERT INTO user (name, mobile, address) VALUES ('$name', '$mobile', '$address')";
    // $conn->query($sql);
    

    if ($conn->query($sql) === TRUE) {
        return header("Location: index1.php");
    }else {
        echo "New record not created successfully";
    }



?>