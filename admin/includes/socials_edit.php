<?php 
$socials = new socials($db);

if($_GET['id']){
  $socials->id = $_GET['id'];
  $socials->read();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
  $socials->title = $_POST['title'];
  $socials->icon = $_POST['icon'];
  $socials->url = $_POST['url'];

  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $socials->updated_at = date("Y-m-d h:i:s", time());

  if($socials->update()){
    $message = "Socials links updated successfully!!";
  }
}
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Socials Links</h3>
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
      <a href="index.php?page=socials">Socials Links</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
    <li class="nav-item">
      <a href="index.php?page=socials_add">Edit</a>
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
        <form role="form" method="Post" action="index.php?page=socials_edit&id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data">
            <div class="form-group">
              <label>Title</label>
              <input name="title" class="form-control" value="<?php echo $socials->title ?>">
            </div>
            <div class="form-group">
              <label>Icon</label>
              <input name="icon" class="form-control" value="<?php echo htmlspecialchars($socials->icon) ?>">
            </div>
            <div class="form-group">
              <label>URL</label>
              <input  name="url" class="form-control" value="<?php echo $socials->url ?>">
            </div>
            <div class="card-action" style="text-align: center;">
            <button type="submit" class="btn btn-success">Submit</button>
          </div>
        </form>
    </div>
  </div>
</div>  