<?php
include 'connect.php';?>

<!DOCTYPE html>
<html lang="en"><title>Crud OP</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">
</head>
<body>
    <div class="container">
        <button class="btn btn-primary my-5"><a href= "user.php"
        class="text-light" >Add User</a>
        </button>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Created</th>
      <th scope="col">Action</th>

    </tr>
  </thead>
  <tbody>

  <?php

    $sql=" Select * from `crud`";
    $result=mysqli_query($con,$sql);
    if($result){
        $row=mysqli_fetch_assoc($result);
        while($row=mysqli_fetch_assoc($result)){
            $id=$row['id'];
            $name=$row['name'];
            $email=$row['email'];
            $created=$row['created'];
            echo '<tr>
            <th scope="row">'.$id.'</th>
            <td>'.$name.'</td>
            <td>'.$email.'</td>
            <td>'.$created.'</td>
            <td>
            <button class="btn btn-primary"><a href="edit.php? edit='.$id.'" class="text-light" >Edit</a></button>
            <button class="btn btn-danger"><a href="delete.php? deleteid='.$id.'" class="text-light" >Delete</a></button>
            
            </td>
            </tr>';

            

            

        }
     
    }
  ?>

  </tbody>
</table>
    </div>
    
</body>
</html>