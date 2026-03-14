<?php 
$sliders = new sliders($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
  $sliders->title = $_POST['title'];
  $sliders->image = uploadImage($_FILES['image'],"../images/sliders/");
  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $sliders->created_at = date("Y-m-d h:i:s", time());
  $sliders->updated_at = date("Y-m-d h:i:s", time());

  if($sliders->create()){
    $message = "New Sliders added successfully!!";
  }
}
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add New Sliders</h3>
  <ul class="breadcrumbs mb-3">
    <li class="nav-home">
      <a href="index.php">
        <i class="icon-home"></i>
      </a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
    <li class="nav-item">
      <a href="index.php?page=sliders">Sliders</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
    <li class="nav-item">
      <a href="index.php?page=sliders_add">Add</a>
    </li>
  </ul>
</div>

<!-- input -->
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
      <div class="col-lg-12">
        <form role="form" method="Post" action="index.php?page=sliders_add" enctype="multipart/form-data">
            <div class="form-group">
              <label>Title</label>
              <input name="title" class="form-control">
            </div>
            <div class="form-group">
              <label>Image</label><br>
              <input type="file" name="image">
            </div>
            <div class="card-action" style="text-align: center;">
            <button type="submit" class="btn btn-success">Submit</button>
          </div>
        </form>
    </div>
  </div>
</div>  