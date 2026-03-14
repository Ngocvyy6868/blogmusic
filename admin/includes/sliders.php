<?php 
$sliders = new sliders($db);
$stmt_sliders = $sliders->readAll();

//  delete sliders
if(!empty($_GET['id'])){
  $sliders->id = $_GET['id'];
  $sliders->read();

  if ($sliders->image) {
    deleteImage($sliders->image,"../images/sliders/");
  }

  if($sliders->delete()){
    $message = "Delete successfully!!";
  }
}

//  read sliders
$stmt_sliders = $sliders->readAll();
?>
<div class="page-header">
<h3 class="fw-bold mb-3">Add New Sliders</h3>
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
    <a>Sliders</a>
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
      <a class="btn btn-primary btn-round ms-auto" href="index.php?page=sliders_add">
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
              <th style="text-align: center;">Title</th>
              <th style="text-align: center;">Created Date</th>
              <th style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            while($rows = $stmt_sliders->fetch()){
            ?>
            <tr>
              <td><?php echo $rows['id'] ?></td>
              <td>
                <img src="../images/sliders/<?php echo $rows['image'] ?>" width="80px">
              </td>
              <td><?php echo $rows['title'] ?></td>
              <td style="text-align: center;"><?php echo $rows['created_at'] ?></td>
              <td style="text-align: center;">
                <a href="index.php?page=sliders_edit&id=<?php echo $rows['id'] ?>">
                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg"data-original-title="Edit Task">
                    <i class="fa fa-edit">Edit</i>
                  </button>
                </a>
                <a href="index.php?page=sliders&id=<?php echo $rows['id'] ?>">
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