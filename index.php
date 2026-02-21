<?php

session_start();

?>
<?php

include("header.html")

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="index.php" method="post">
         <p>This is the homepage the shit u do here is the summary</p>
        <input type="submit" name="logout" value="Log out">
    </form>
    
</body>
</html>

<?php
    if(isset($_POST["logout"])){
        session_destroy();
        header("Location: login.php");
    }

?>

<?php

include("footer.html");

?>


