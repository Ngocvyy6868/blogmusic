<?php 
$terms = new terms($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
  $terms->content = $_POST['content'];

  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $terms->created_at = date("Y-m-d h:i:s", time());
  $terms->updated_at = date("Y-m-d h:i:s", time());

  if($terms->readAll()->rowCount()>0){
    $terms->id = 1;
    $terms->update();
  }else{
    $terms->create();
  }
  $message = "Terms page updated successfully!!";
}
$terms->read();
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add Terms Page</h3>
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
      <a href="index.php?page=terms">Terms Page</a>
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
        <form role="form" method="Post" action="index.php?page=terms">
          <div class="form-group">
            <label>Content</label>
            <textarea id="content" name="content"><?php echo $terms->content ?></textarea>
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