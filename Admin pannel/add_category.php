<?php
include("../connection.php");
include("header.php");
if(isset($_POST['btn'])){
$name = $_POST['txtname'];
$query = "INSERT INTO category ('cate_name') VALUES ('$name')";
$result = mysqli_query($con,$query);

}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add category</title>
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Add new category</h1>
                            </div>
                            <form class="user" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <input type="text" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="category Name" name="txtname">
                                    </div>
                                        <input type="Submit" class="btn btn-primary btn-user btn-block mt-3" value="Add category" name="btn">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
   <?php
   include("footer.php");
   ?>
</body>
</html>