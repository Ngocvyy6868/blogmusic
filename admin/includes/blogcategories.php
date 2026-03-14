<?php 
$blogcategories = new blogcategories($db);

//  delete
if(!empty($_GET['id'])){
  $blogcategories->id = $_GET['id'];
  if($blogcategories->delete()){
    $message = "Delete successfully!!";
  }
}

//  read
$stmt_categories = $blogcategories->readAll();
?>
<div class="page-header">
<h3 class="fw-bold mb-3">Blog Categories</h3>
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
    <a>Blog Categories</a>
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
      <a class="btn btn-primary btn-round ms-auto" href="index.php?page=blogcategories_add">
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
              <th>Title</th>
              <th style="text-align: center;">Status</th>
              <th style="text-align: center;">Created Date</th>
              <th style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            while($rows = $stmt_categories->fetch()){
            ?>
            <tr>
              <td><?php echo $rows['id'] ?></td>
              <td><?php echo $rows['title'] ?></td>
              <td style="text-align: center;">
                <div class="checkbox">
                  <label>
                    <input type="checkbox"<?php echo $rows['status']?"checked":"" ?>>
                  </label>
                </div>
                <?php //echo $rows['status'] ?>
                </td>
              <td style="text-align: center;"><?php echo $rows['created_at'] ?></td>
              <td style="text-align: center;">
                <a href="index.php?page=blogcategories_edit&id=<?php echo $rows['id'] ?>">
                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg"data-original-title="Edit Task">
                    <i class="fa fa-edit">Edit</i>
                  </button>
                </a>
                <a href="index.php?page=blogcategories&id=<?php echo $rows['id'] ?>">
                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger"data-original-title="Remove">
                    <i class="fa fa-times">Delete</i>
                  </button>
                </a>
              </div>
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