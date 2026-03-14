<?php  
$comments = new comments($db);

/*Delete comment*/
if(!empty($_GET['id'])){
    $comments->id = $_GET['id'];
    if($comments->delete()){
        $message = "Deleted successfully!";
    }
}

/*Read all comments*/
$stmt_categories = $comments->readAll();
?>
<div class="page-header">
<h3 class="fw-bold mb-3">Comments</h3>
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
    <a>Comments</a>
  </li>
</div>
<!-- /. ROW  -->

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
        <div class="card-body">
            <div class="table-responsive">
                <table id="basic-datatables" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Comment</th>
                        <th>Id Parent Comment</th>
                        <th>Id Blog</th>                     
                        <th>Email</th>
                        <th style="text-align: center;">Created Date</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php  
                    while($rows = $stmt_categories->fetch()){
                    ?>
                    <tr class="odd gradeX">
                        <td><?php echo $rows['id'] ?></td>
                        <td><?php echo $rows['comment'] ?></td>
                        <td><?php echo $rows['id_parent_comment'] ?></td>
                        <td><?php echo $rows['id_blog'] ?></td>
                        
                        <td><?php echo $rows['email'] ?></td>                                
                        <td class="center" style="text-align: center;"><?php echo $rows['created_at'] ?></td>
                        <td class="center" style="text-align: center;">
                            <a href="index.php?page=comments&id=<?php echo $rows['id'] ?>" class="btn btn-link btn-danger">
                                <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger"data-original-title="Remove">
                                    <i class="fa fa-times">Delete</i>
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
</div>
