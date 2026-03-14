<?php 
$subscribers = new subscribers($db);

if(!empty($_GET['verify'])){
    $subscribers = new subscribers($db);
    $subscribers->verified_token = $_GET['verify'];
    $stmt_subscribers = $subscribers->checkRequestVerified();
    
    /*Verification matched*/
    if($stmt_subscribers->rowCount()>0){
        $row = $stmt_subscribers->fetch();
        $subscribers->status = 1;
        $subscribers->verified_token = "verified";
        $subscribers->email = $row['email'];
        $subscribers->updated_at = date("Y-m-d h:i:s", time());
        $subscribers->id = $row['id'];
        $subscribers->update();
    }
}

//  delete
if(!empty($_GET['id'])){
  $subscribers->id = $_GET['id'];
  if($subscribers->delete()){
    $message = "Delete successfully!!";
  }
}

//  read
$stmt_subscribers = $subscribers->readAll();
?>
<div class="page-header">
<h3 class="fw-bold mb-3">Subscribers</h3>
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
    <a>Subscribers</a>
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
      <a class="btn btn-primary btn-round ms-auto" href="index.php?page=subscribers_add">
        <i class="fa fa-plus"></i>
        Send Email to All Subscribers 
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="basic-datatables" class="display table table-striped table-hover">
          <thead>
            <tr>
              <th>Id</th>
              <th>Email</th>
              <th>Verified Token</th>
              <th style="text-align: center;">Status</th>
              <th style="text-align: center;">Created Date</th>
              <th style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            while($rows = $stmt_subscribers->fetch()){
            ?>
            <tr>
              <td><?php echo $rows['id'] ?></td>
              <td><?php echo $rows['email'] ?></td>
              <td style="text-align: center;">
                <?php echo $rows['verified_token'] ?>
              </td>
              <td style="text-align: center;">
                <div class="checkbox">
                    <label>
                        <input type="checkbox" <?php echo $rows['status']?"checked":"" ?>>
                    </label>
                </div>
                <?php //echo $rows['status'] ?>       
              </td>
              <td style="text-align: center;"><?php echo $rows['created_at'] ?></td>
              <td style="text-align: center;">
                <a href="index.php?page=subscribers&id=<?php echo $rows['id'] ?>">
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