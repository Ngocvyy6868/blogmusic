<?php  
$users = new users($db);

//  delete
if(!empty($_GET['id'])){
    $users->id = $_GET['id'];
    $users->read();

    if($users->image){
        deleteImage($users->image,"../images/users/");
    }

    if($users->delete()){
        $message = "Deleted successfully!";
    }
}

//  read
$stmt_users = $users->readAll();
?>
<div class="page-header">
<h3 class="fw-bold mb-3">Add New Users</h3>
<ul class="breadcrumbs mb-3">
  <li>
    <a href="index.php">
      <i class="icon-home"></i>
    </a>
  </li>
  <li class="separator">
    <i class="icon-arrow-right"></i>
  </li>
  <li class="nav-item">
    <a>Users</a>
  </li>
</div>

<!-- row -->
<?php  
if(!empty($message)){
?>
<div class="alert alert-success">
    <?php echo $message ?>
</div>
<?php  
}
?>
   
<div class="row">
<div class="col-md-12">
  <div class="card">
    <div class="card-header">
      <a class="btn btn-primary btn-round ms-auto" href="index.php?page=users_add">
        <i class="fa fa-plus"></i>
        Add 
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="basic-datatables" class="display table table-striped table-hover">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Created Date</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php  
                while($rows = $stmt_users->fetch()){
                ?>
                <tr class="odd gradeX">
                    <td><?php echo $rows['id'] ?></td>
                    <td>
                        <img src="<?php echo "../images/users/".$rows['image'] ?>" width="80px" alt="">
                        <?php //echo $rows['image'] ?>
                            
                    </td>
                    <td><?php echo $rows['name'] ?></td>
                    <td><?php echo $rows['username'] ?></td>
                    <td><?php echo userRole($rows['role']) ?></td>
                    <td style="text-align: center;">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" <?php echo $rows['status']?"checked":"" ?>>
                            </label>
                        </div>
                        <?php //echo $rows['status'] ?>
                            
                    </td>
                    <td class="center" style="text-align: center;"><?php echo $rows['created_at'] ?></td>

                    <td class="center" style="text-align: center;">
                        <a href="index.php?page=users_edit&id=<?php echo $rows['id'] ?>">
                        <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg"data-original-title="Edit Task">
                            <i class="fa fa-edit">Edit</i>
                        </button></a>
                        <a href="index.php?page=users&id=<?php echo $rows['id'] ?>">
                            <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger"data-original-title="Remove">
                                <i class="fa fa-times">Delete</i>
                            </button>
                        </a>
                    </td>
                </tr>
                <?php 
                
                }
                ?>
            </tbody>
        </table>
      </div>
    </div>
  </div>
</div>