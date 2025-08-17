<?php
$conn = mysqli_connect("localhost", "root", "", "win");
if (!$conn) {
    echo "Database connection failed: " . mysqli_connect_error();
    exit;
}

if (isset($_POST['submit'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname'] ?? '');
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname'] ?? '');
    $email     = mysqli_real_escape_string($conn, $_POST['email'] ?? '');

    $sql = "INSERT INTO users (firstname, lastname, email)
            VALUES ('$firstname', '$lastname', '$email')";
    if(empty($firstname)){
        echo 'firstnamerequired';
    }if(empty($firstname)){
        echo 'firstnamerequired';}
    if(empty($email)){
        echo 'emailrequired';}
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo'must input validate email';
    }    
    else{
        if(mysqli_query($conn, $sql)){
            header('location: '. $_SERVER['PHP_SELF']);
        }else{
            echo 'error'.mysqli_error($conn);
        }

    }           
    
    
}







