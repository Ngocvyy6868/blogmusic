<?php  
$links = new links($db);

if($_GET['id']){
    $links->id = $_GET['id'];
    $links->read();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $links->title = $_POST['title'];
    $links->url = $_POST['url'];
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $links->updated_at = date("Y-m-d h:i:s",time());

    if($links->update()){
        $message = "Menu link updated successfully!";
    }
}

?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Links Menu</h3>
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
      <a href="index.php?page=links">Links Menu</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
  </ul>
</div>
<!-- /. ROW  -->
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
            <form role="form" method="Post" action="index.php?page=links_edit&id=<?php echo $_GET['id'] ?>">
                <div class="form-group">
                <div class="form-group">
                    <label>Title</label>
                    <input class="form-control" name="title" value="<?php echo $links->title ?>">                                
                </div>                            
                <div class="form-group">
                    <label>URL</label>
                    <input class="form-control" name="url" value="<?php echo $links->url ?>">                                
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