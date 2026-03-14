<?php 
$blogcategories = new blogcategories($db);

if($_GET['id']){
  $blogcategories->id = $_GET['id'];
  $blogcategories->read();

}

if($_SERVER['REQUEST_METHOD']=='POST'){
  $blogcategories->title = $_POST['title'];
  $blogcategories->status = isset($_POST['status'])=='on'?1:0;
  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $blogcategories->updated_at = date("Y-m-d h:i:s", time());

  if($blogcategories->update()){
    $message = "Blog Categories updated successfully!!";
  }
}
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Blog Categories</h3>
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
      <a href="index.php?page=blogcategories_edit&id=<?php echo $_GET['id'] ?>">Edit</a>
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
        <form role="form" method="Post" action="index.php?page=blogcategories_edit&id=<?php echo $_GET['id'] ?>">
          <div class="form-group">
            <label>Title</label>
            <input name="title" class="form-control" value="<?php echo $blogcategories->title ?>">
            <div class="checkbox form-group">
              <label>
                <input type="checkbox" name="status"<?php echo $blogcategories->status==1?"checked":"" ?>>
                Status
              </label>
            </div>
            <div class="card-action" style="text-align: center;">
              <button type="submit" class="btn btn-success">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>