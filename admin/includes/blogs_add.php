<?php 
$blogcategories = new blogcategories($db);
$stmt_category = $blogcategories->readAll();

$blogs = new blogs($db);

if($_SERVER['REQUEST_METHOD']=='POST'){
  $blogs->id_user=1;
  $blogs->title = $_POST['title'];
  $blogs->content = $_POST['content'];
  $blogs->id_category = $_POST['id_category'];

  // upload image
  if(!empty($_FILES['image']['name'])){
    $upload_file_name = uploadImage($_FILES['image'],"../images/blogs/");
    $blogs->image = $upload_file_name;
  }

  date_default_timezone_set('Asia/Ho_Chi_Minh');
  $blogs->created_at = date("Y-m-d h:i:s", time());
  $blogs->updated_at = date("Y-m-d h:i:s", time());

  if($blogs->create()){
    $message = "New Blogs post added successfully!!";
  }
}
 ?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Add New Blogs</h3>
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
        <form role="form" method="Post" action="index.php?page=blogs_add" enctype="multipart/form-data">
          <div class="form-group">
            <div class="form-group">
              <label>Selects</label>
                <select class="form-control form-select" name="id_category">
              <?php 
                while($rows = $stmt_category->fetch()){
              ?>
                <option value="<?php echo $rows['id'] ?>"><?php echo $rows['title'] ?></option>
              <?php 
              }
              ?>
              </select>
            </div>
            <div class="form-group">
              <label>Title</label>
              <input name="title" class="form-control">
            </div>
            <div class="form-group">
              <label>File</label><br>
              <input type="file" name="image"/>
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