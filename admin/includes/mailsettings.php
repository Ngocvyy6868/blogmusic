<?php  
$mailsettings = new mailsettings($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
    $mailsettings->email = $_POST['email'];
    $mailsettings->mail_server = $_POST['mail_server'];
    $mailsettings->mail_username = $_POST['mail_username'];
    $mailsettings->mail_password = $_POST['mail_password'];
    $mailsettings->mail_port = $_POST['mail_port'];
    
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $mailsettings->created_at = date("Y-m-d h:i:s",time());
    $mailsettings->updated_at = date("Y-m-d h:i:s",time());

    if($mailsettings->readAll()->rowCount()>0){
        $mailsettings->id = 1;        
        $mailsettings->update();
    }else{
        $mailsettings->create();
    }
    $message = "Mail settings page updated successfully!";
}
$mailsettings->id = 1;
$mailsettings->read();
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Mail Settings Page</h3>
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
      <a href="index.php?page=mailsettings">Mail Settings</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
  </ul>
</div>

<!-- /. ROW  -->
<?php
if (!empty($message)) {
    ?>
    <div class="alert alert-success">
        <?php echo $message ?>
    </div>
<?php
}
?>

<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <form role="form" method="Post" action="index.php?page=mailsettings" enctype="multipart/form-data">
                <div class="form-group">
                   <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" value="<?php echo $mailsettings->email ?>">
                    </div>
                    <div class="form-group">
                        <label>Mail Server</label>
                        <input type="text" name="mail_server" class="form-control" value="<?php echo $mailsettings->mail_server ?>">
                    </div>
                    <div class="form-group">
                        <label>Mail Username</label>
                        <input type="text" name="mail_username" class="form-control" value="<?php echo $mailsettings->mail_username ?>">
                    </div>
                    <div class="form-group">
                        <label>Mail Password</label>
                        <input type="password" name="mail_password" class="form-control" value="<?php echo $mailsettings->mail_password ?>">
                    </div>
                    <div class="form-group">
                        <label>Mail Port</label>
                        <input type="text" name="mail_port" class="form-control" value="<?php echo $mailsettings->mail_port ?>">
                    </div>
                <div class="form-group">
                <div class="card-action" style="text-align: center;">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>

            </form>
        </div>
    </div>
</div>