<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>THIS IS THE LOG IN PAGE </h1>
    <form action="login.php" method="post">
           
            <label>username:</label><br>
            <input type="text" name="username" value="username"><br>
            <label>password:</label><br>
            <input type="password" name="password" value="password"><br>
            <input type="submit" name="login" value="Log in">
    </form>
    
</body>
</html>

<?php

    if(isset($_POST["login"])){

        

        $_SESSION["username"]= $username = $_POST["username"];
        $_SESSION["password"]= $password = $_POST["password"];

        if($password == "" || $username == "" ){
            echo "INVALID NO INPUT";
        }else{
             header("Location: index.php");

        }

        

       

    }

?>