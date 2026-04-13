<?php
include 'connect.php';
$id=$_GET[ 'edit' ]; 
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql= "update `crud`set id=$id, name='$name', email='$email', password='$password'
    where id=$id";
    $result=mysqli_query($con,$sql);

    if($result){
        echo "EDIT succesfully";
        //header('location:display.php');
    }else {
        die(mysqli_error($con));
    }
}

?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">

    <title>Crud OP</title>
</head>

<body>
    <div class="container my-5">
        <form method="post">
            <div class="mb-3">
                <label> Name </label>
                <input type="text" class="form-control"
                    placeholder="Enter your name" name="name">
            </div>
            <div class="mb-3">
                <label> Email </label>
                <input type= email class="form-control"
                    placeholder="Enter your email" name ="email">
            </div>
            <div class="mb-3">
                <label> Password </label>
                <input type="text" class="form-control"
                    placeholder="Enter password" name="password">
            </div>

            <button type="submit" class="btn btn-primary" name = submit >Edit</button>
        </form>
    </div>


</body>

</html>