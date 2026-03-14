<?php
$settings = new settings($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($settings->readAll()->rowCount() > 0) {
        $settings->id = 1;
        $settings->read();
        if (!empty($_FILES['site_logo']['name'])) {
            $settings->site_logo = updateImage($_FILES['site_logo'], $settings->site_logo, "../images/");
        }
        if (!empty($_FILES['site_favicon']['name'])) {
            $settings->site_favicon = updateImage($_FILES['site_favicon'], $settings->site_favicon, "../images/");
        }
        $settings->site_name = $_POST['site_name'];
        $settings->site_timezone = $_POST['site_timezone'];
        $settings->site_map = $_POST['site_map'];
        $settings->site_footer = $_POST['site_footer'];
        $settings->contact_email = $_POST['contact_email'];
        $settings->contact_phone = $_POST['contact_phone'];
        $settings->contact_address = $_POST['contact_address'];

        if ($_POST['site_timezone']) {
            date_default_timezone_set($_POST['site_timezone']);
        }
        $settings->created_at = date("Y-m-d h:i:s", time());
        $settings->updated_at = date("Y-m-d h:i:s", time());
        $settings->update();
    } else {
        if (!empty($_FILES['site_logo']['name'])) {
            $settings->site_logo = uploadImage($_FILES['site_logo'], "../images/");
        }
        if (!empty($_FILES['site_favicon']['name'])) {
            $settings->site_favicon = uploadImage($_FILES['site_favicon'], "../images/");
        }
        $settings->site_name = $_POST['site_name'];
        $settings->site_timezone = $_POST['site_timezone'];
        $settings->site_map = $_POST['site_map'];
        $settings->site_footer = $_POST['site_footer'];
        $settings->contact_email = $_POST['contact_email'];
        $settings->contact_phone = $_POST['contact_phone'];
        $settings->contact_address = $_POST['contact_address'];

        if ($_POST['site_timezone']) {
            date_default_timezone_set($_POST['site_timezone']);
        }
        $settings->created_at = date("Y-m-d h:i:s", time());
        $settings->updated_at = date("Y-m-d h:i:s", time());
        $settings->create();
    }
    $message = "Settings page updated successfully!";
}
$settings->id = 1;
$settings->read();
?>
<div class="page-header">
    <h3 class="fw-bold mb-3">Settings Page</h3>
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
      <a href="index.php?page=settings">Settings</a>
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

            <form role="form" method="Post" action="index.php?page=settings" enctype="multipart/form-data">


                <div class="form-group">
                    <label for="input-6"> Site Name</label>
                    <input type="text" name="site_name" value="<?php echo $settings->site_name ?>"
                        class="form-control form-control-rounded" id="input-6">
                </div>
                <?php
                if ($settings->site_logo) {
                    ?>
                    <div class="form-group">
                        <img src="<?php echo "../images/" . $settings->site_logo; ?>" width="150px" alt="">
                    </div>
                    <?php
                }
                ?>
                <div class="form-group">
                    <label>Site Logo</label><br>
                    <input type="file" name="site_logo">
                </div>

                <?php
                if ($settings->site_favicon) {
                    ?>
                    <div class="form-group">
                        <img src="<?php echo "../images/" . $settings->site_favicon; ?>" width="150px" alt="">
                    </div>
                    <?php
                }
                ?>
                <div class="form-group">
                    <label for="input-7"> Site Favicon</label><br>
                    <input type="file" name="site_favicon">
                </div>

                <div class="form-group">
                    <label for="input-9">Site Map</label>
                    <input type="text" name="site_map" value="<?php echo htmlspecialchars($settings->site_map) ?>" class="form-control form-control-rounded" >
                </div>

                <div class="form-group">
                    <label for="exampleSelectGender">Site Timezone</label>
                    <select value="Asia/Ho_Chi_Minh" name="site_timezone" class="form-control form-select">
                        <option value="">Select Timezone</option>
                        <?php
                        foreach (setTimezone() as $key => $value) {
                            ?>
                            <option value="<?php echo $key ?>" <?php echo $key == $settings->site_timezone ? "selected" : "" ?>>
                                <?php echo $value ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="input-6"> Site Footer</label>
                    <input type="text" name="site_footer" value="<?php echo $settings->site_footer ?>"
                        class="form-control form-control-rounded" >
                </div>

                <div class="form-group">
                    <label for="input-6"> Mail</label>
                    <input type="text" name="contact_email" value="<?php echo $settings->contact_email ?>"
                        class="form-control form-control-rounded" >
                </div>

                <div class="form-group">
                    <label for="input-6"> Phone</label>
                    <input type="text" name="contact_phone" value="<?php echo $settings->contact_phone
                        ?>" class="form-control form-control-rounded" >
                </div>

                <div class="form-group">
                    <label for="input-6"> Address</label>
                    <input type="text" name="contact_address" value="<?php echo $settings->contact_address ?>"
                        class="form-control form-control-rounded" >
                </div>

                <div class="form-group">
                <div class="card-action" style="text-align: center;">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>

            </form>
        </div>
    </div>
</div>