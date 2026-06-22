<?php
include("../connection.php");
include("header.php");
$query = "SELECT * FROM category";
$result = mysqli_query($con,$query);
$info = mysqli_fetch_all($result,MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <title>Show category</title>
</head>
<body>
    <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>cate_id</th>
                                            <th>cate_name</th>
                                            
                                        </tr>
                                    </thead>
                                        <tr>        
                                       </tr>
                                    <tbody>
                                        <?php
                                        foreach ($info as $data) {
                                        ?>
                                        <tr>
                                            <td><?php
                                            echo $data['cate_id']
                                            ?></td>
                                            <td><?php
                                            echo $data['cate_name']
                                            ?></td>
                                            
                                           <?php
                                           }
                                           ?> 
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

<!-- Page level plugins -->
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Page level custom scripts -->
<script src="js/demo/datatables-demo.js"></script>
</body>
</html>
<?php
include("footer.php");
?>