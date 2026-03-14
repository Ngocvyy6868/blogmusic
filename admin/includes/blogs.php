<?php 
$blogcategories = new blogcategories($db);
$blogs = new blogs($db);

//  delete blogs
  if(!empty($_GET['id'])){
    $blogs->id = $_GET['id'];
    $blogs->read();

    // delete image
    if($blogs->image){
      deleteImage($blogs->image,"../images/blogs/");
    }

    if($blogs->delete()){
      $message = "Delete successfully!!";
    }
}

if($_SESSION['user_role']==0){
    /*Read all blog posts by id_user*/
    $blogs->id_user = $_SESSION['user_id'];
    $stmt_categories = $blogs->readUserId();
}else{
    /*Read all blog posts*/
    $stmt_categories = $blogs->readAll();
}


?>
<div class="page-header">
  <h3 class="fw-bold mb-3">Blog Music</h3>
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
    <a>Blog Music</a>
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
      <a class="btn btn-primary btn-round ms-auto" href="index.php?page=blogs_add">
        <i class="fa fa-plus"></i>
        Add 
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="basic-datatables" class="display table table-striped table-hover">
          <thead>
            <tr>
              <th>Id</th>
              <th>Image</th>
              <th>Blogs</th>
              <th>Title</th>
              <th style="text-align: center;">Status</th>
              <th style="text-align: center;">Created Date</th>
              <th style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            while($rows = $stmt_categories->fetch()){
            ?>
            <tr class="odd gradeX">
              <td><?php echo $rows['id'] ?></td>
              <td style="text-align: center;">
                  <img src="<?php echo "../images/blogs/".$rows['image'] ?>" style="width: 80px;">
                </td>
                <td>
                    <?php 
                         $blogcategories->id = $rows['id_category']; 
                         $blogcategories->read();
                         echo $blogcategories->title;
                    ?>
                        
                </td>
              <td><?php echo $rows['title'] ?></td>
              <td style="text-align: center;">
                <div class="checkbox">
                  <label>
                    <input type="checkbox"<?php echo $rows['status']?"checked":"" ?>>
                  </label>
                </div>
                <?php //echo $rows['status'] ?>
                </td>
              <td style="text-align: center;"><?php echo $rows['created_at'] ?></td>
              <td style="text-align: center;">
                <a href="index.php?page=blogs_edit&id=<?php echo $rows['id'] ?>">
                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg"data-original-title="Edit Task">
                    <i class="fa fa-edit">Edit</i>
                  </button>
                </a>
                <a href="index.php?page=blogs&id=<?php echo $rows['id'] ?>">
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