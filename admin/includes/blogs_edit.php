<?php
$blogcategories = new blogcategories($db);
$stmt_category = $blogcategories->readAll();

$blogs = new blogs($db);

if($_GET['id']){
    $blogs->id = $_GET['id'];
    $blogs->read();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    
    $blogs->id_user = $_SESSION['user_id'];

    $blogs->title = $_POST['title'];
    $blogs->content = $_POST['content'];
    $blogs->id_category = $_POST['id_category'];
    $blogs->status = isset($_POST['status'])=="on"?1:0;

    /*Update image*/
    if(!empty($_FILES['image']['name'])){
        if($blogs->image){
            $upload_file_name = updateImage($_FILES['image'],$blogs->image,'../images/blogs/');
        }else{
            $upload_file_name = uploadImage($_FILES['image'],'../images/blogs/');
        }
        
        $blogs->image = $upload_file_name;
    }

    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $blogs->updated_at = date("Y-m-d h:i:s",time());

    if($blogs->update()){
        $message = "Blog post updated successfully!";
    }
}

?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Edit New Blogs</h3>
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
      <a href="index.php?page=blogs">Blogs Music</a>
    </li>
    <li class="separator">
      <i class="icon-arrow-right"></i>
    </li>
    <li class="nav-item">
      <a href="index.php?page=blogs_add">Add</a>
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
        <form role="form" method="Post" action="index.php?page=blogs_edit&id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data">
          <div class="form-group">
            <div class="form-group">
              <label>Selects</label>
                <select class="form-control form-select" name="id_category">

              <?php 
                while($rows = $stmt_category->fetch()){
              ?>
                <option value="<?php echo $rows['id'] ?>"<?php echo $rows['id']==$blogs->id_category?"selected":"" ?>><?php echo $rows['title'] ?></option>
              <?php 
              }
              ?>
              </select>
            </div>
            <div class="form-group">
              <label>Title</label>
              <input name="title" class="form-control" value="<?php echo $blogs->title ?>">
            </div>
            <div class="form-gruop">
              <img src="<?php echo "../images/blogs/".$blogs->image ?>" width=  "200px">
            </div>
            <div class="form-group">
              <label>File Input</label><br>
              <input type="file" name="image"/>
            </div>
            <div class="checkbox form-group">
              <label>
                <input name="status" type="checkbox" <?php echo $blogs->status==1?"checked":"" ?>>Status
              </label>
            </div>
            <div class="form-group">
              <label for="comment">Text</label>
              <textarea id="summernote" class="form-control" rows="3" name="content">
              </textarea>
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