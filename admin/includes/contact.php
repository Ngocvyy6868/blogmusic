<?php 
$contact = new contact($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
  $contact->content = $_POST['content'];

  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $contact->created_at = date("Y-m-d h:i:s", time());
  $contact->updated_at = date("Y-m-d h:i:s", time());

  if($contact->readAll()->rowCount()>0){
    $contact->id = 1;
    $contact->update();
  }else{
    $contact->create();
  }
  $message = "Contact page updated successfully!!";
}
$contact->read();
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add Contact Page</h3>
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
      <a href="index.php?page=contact">Contact Page</a>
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
        <form role="form" method="Post" action="index.php?page=contact">
          <div class="form-group">
            <label>Content</label>
            <textarea id="content" name="content"><?php echo $contact->content ?></textarea>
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