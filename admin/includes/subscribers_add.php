<div class="page-header">
<h3 class="fw-bold mb-3">Send Mail to All Subscribers</h3>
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
    <a>Send Mail to All Subscribers</a>
  </li>
</div>

<!-- /. ROW  -->
<div id="msg">
    <!-- Show message -->
</div> 
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="col-lg-12">
        <form role="form" method="Post" action="index.php?page=subscribers_add" enctype="multipart/form-data">
            <div class="form-group">
              <label>Subject</label>
              <input name="title" class="form-control" id="title" placeholder="Enter title">
            </div>
            <div class="form-group">
              <label>Content</label>
              <input name="content" id="content" name="content" class="form-control">
            </div>
            <div class="card-action" style="text-align: center;">
            <button type="button" onclick="sendMail()" class="btn btn-success">Submit</button>
          </div>
        </form>
    </div>
  </div>
</div>  
