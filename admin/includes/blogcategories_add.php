<?php 
$blogcategories = new blogcategories($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
  $blogcategories->title = $_POST['title'];
  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $blogcategories->created_at = date("Y-m-d h:i:s", time());
  $blogcategories->updated_at = date("Y-m-d h:i:s", time());

  if($blogcategories->create()){
    $message = "New Blog Categories added successfully!!";
  }
}
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add New Blog Categories</h3>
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
      <a href="index.php?page=blogcategories">Blog Categories</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
    <li class="nav-item">
      <a href="index.php?page=blogcategories_add">Add</a>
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
        <form role="form" method="Post" action="index.php?page=blogcategories_add">
            <div class="form-group">
              <label>Title</label>
              <input name="title" class="form-control">
            </div>
            <div class="card-action" style="text-align: center;">
            <button type="submit" class="btn btn-success">Submit</button>
          </div>
        </form>
    </div>
  </div>
</div> 
</div> 