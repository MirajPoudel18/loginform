<?php
 $insert= false;
 if(isset($_POST["name"])){
    $server ="localhost";
    $username = "root";
    $password= "";
    $database="trip";

    //$con = mysqli_connect($server,$username,$password);
    $con = mysqli_connect($server, $username, $password,$database);
    if(!$con){
        die("connection to this database failed due to".mysqli_connect_error());
    }
    $name= $_POST['name'];
    $age= $_POST['age'];
    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $desc= $_POST['desc'];
    $sql="INSERT INTO `trip`.`trips` ( `username`, `age`, `email`, `phone`, `discription`) VALUES ('$name',
     '$age', '$email', '$phone', '$desc');";
    //echo $sql;
    if($con->query($sql)==true){
        //echo "sucess";
        $insert=true;

    }
    else{
        echo "failed";
    }
    $con->close();
 }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome to travel form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>welcome to travel form</h1>
        <p> enter the details </p>
          <?php
        if($insert == true){
        echo "<p class='submitMsg'>Thanks for submitting your form. We are happy to see you joining us for the US trip</p>";
        }
    ?>
        
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Username">
            <input type="text" name="age" id="age" placeholder="Age">
            <input type="email" name="email" id="email" placeholder="email">
            <input type="phone" name="phone" id="phone" placeholder="phone">
            <textarea name="desc" id="desc" cols="20" rows="10"></textarea>
            <button class="btn">submit</button>
        </form>
    </div>
    <script src="script.js"></script>
    <!-- INSERT INTO `trips` (`sn`, `username`, `age`, `email`, `phone`, `discription`) VALUES ('1', 'Miraj Poudel', '19', 'tisis@gmail.com', '9788888888', 'hi i a miraj'); -->
</body>
</html>

    
