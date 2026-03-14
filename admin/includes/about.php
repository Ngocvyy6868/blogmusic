<?php  
$about = new about($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
    $about->content = $_POST['content'];
    $about->footer = $_POST['footer'];
    
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $about->created_at = date("Y-m-d h:i:s",time());
    $about->updated_at = date("Y-m-d h:i:s",time());

    if($about->readAll()->rowCount()>0){
        $about->id = 1;        
        $about->update();
    }else{
        $about->create();
    }
    $message = "About page updated successfully!";
}
$about->id = 1;
$about->read();
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add About Page</h3>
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
      <a href="index.php?page=about">About Page</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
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
        <form role="form" method="Post" action="index.php?page=about">
          <div class="form-group">
            <label>Content</label>
            <textarea id="content" name="content"><?php echo @$about->content ?></textarea>
          </div>
          <div class="form-group">
            <label>Footer</label>
            <textarea id="footer" name="footer"><?php echo @$about->footer ?></textarea>
          </div>
          <div class="form-group">
            <div class="card-action" style="text-align: center;">
              <button type="submit" class="btn btn-success">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>