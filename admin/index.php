<?php 
session_start();
include"database/database.php";
include"database/blogcategories.php";
include"database/blogs.php";
include"database/sliders.php";
include"database/links.php";
include"database/socials.php";
include"database/about.php";
include"database/contact.php";
include"database/terms.php";
include"database/settings.php";
include"database/mailsettings.php";
include "database/comments.php";
include"database/subscribers.php";
include"database/users.php";
include"helper/help_function.php";

/*Check session user_id*/
if(empty($_SESSION['user_id'])){
    header("location:login.php");
}


$database = new database();
$db = $database->connect();

$settings = new settings($db);
$settings->id = 1;
$settings->read();



$page = isset($_GET['page'])?$_GET['page']:'dashboard';
 ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kaiadmin - Bootstrap 5 Admin Dashboard</title>
    <title><?php echo $settings->site_name ?></title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport"/>
    <title><?php echo $settings->site_name ?></title>

    <link rel="icon" href="<?php echo "../images/" . $settings->site_favicon ?>">

    <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon"/>

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>

    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- icon -->
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link href="assets/css/app-style.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" integrity="sha384-4LISF5TTJX/fLmGSxO53rV4miRxdg84mZsxmO8Rx5jGtp/LbrixFETvWa5a6sESd" crossorigin="anonymous">


    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />
    <!-- input css -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

  </head>
  <body>
    <div class="wrapper form-group">
      <!-- Sidebar -->
      <?php 
      include"includes/sidebar.php";
       ?>
      <!-- End Sidebar -->

      <!-- logo -->
      <div class="main-panel">
        <div class="main-header ">
          <div class="main-header-logo ">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>

      <!-- Navbar Header -->
      <?php 
      include"includes/header.php";
       ?>
      <!-- End Navbar -->
      </div>


        <!-- dashboard -->
        <div class="container">
          <div class="page-inner">
            <?php 
            if($page == 'dashboard'){
              include "includes/dashboard.php";
            }
            // blocategories
            else if($page == 'blogcategories'){
              include "includes/blogcategories.php";
            }else if($page == 'blogcategories_add'){
              include "includes/blogcategories_add.php";
            }else if($page == 'blogcategories_edit'){
              include "includes/blogcategories_edit.php";
            }
            // blogs
            else if($page == 'blogs'){
              include "includes/blogs.php";
            }else if($page == 'blogs_add'){
              include "includes/blogs_add.php";
            }else if($page == 'blogs_edit'){
              include "includes/blogs_edit.php";
            }

            // sliders
            else if($page == 'sliders'){
              include "includes/sliders.php";
            }else if($page == 'sliders_add'){
              include "includes/sliders_add.php";
            }else if($page == 'sliders_edit'){
              include "includes/sliders_edit.php";
            }

            // socials
            else if($page == 'socials'){
              include "includes/socials.php";
            }else if($page == 'socials_add'){
              include "includes/socials_add.php";
            }else if($page == 'socials_edit'){
              include "includes/socials_edit.php";
            }

            // links
            else if($page == 'links'){
              include "includes/links.php";
            }else if($page == 'links_add'){
              include "includes/links_add.php";
            }else if($page == 'links_edit'){
              include "includes/links_edit.php";
            }

            // about
            else if($page == 'about'){
              include "includes/about.php";
            }

            // contact
            else if($page == 'contact'){
              include "includes/contact.php";
            }

            // terms
            else if($page == 'terms'){
              include "includes/terms.php";
            }

            // settings
            else if($page == 'settings'){
              include "includes/settings.php";
            }

            // mail settings
            else if($page == 'mailsettings'){
              include "includes/mailsettings.php";
            }

            // subscribers
            else if($page == 'subscribers'){
              include "includes/subscribers.php";
            }else if($page == 'subscribers_add'){
              include "includes/subscribers_add.php";
            }

            // comments
            else if($page == 'comments'){
              include "includes/comments.php";
            }

            // users
            else if($page == 'users'){
              include "includes/users.php";
            }else if($page == 'users_add'){
              include "includes/users_add.php";
            }else if($page == 'users_edit'){
              include "includes/users_edit.php";
            }

             ?>
        <!-- end dashboard -->

        </div>
        <!-- footer -->
        <?php 
        include"includes/footer.php";
         ?>
        <!-- end footer -->

      <!-- Custom template | don't include it in your project! -->
      <?php 
      include"includes/custom_template.php";
       ?>
      <!-- End Custom template -->
</div>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });

      // Add Row
        $("#add-row").DataTable({
          pageLength: 5,
        });

        var action =
          '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

        $("#addRowButton").click(function () {
          $("#add-row")
            .dataTable()
            .fnAddData([
              $("#addName").val(),
              $("#addPosition").val(),
              $("#addOffice").val(),
              action,
            ]);
          $("#addRowModal").modal("hide");
        });
      });
    </script>

    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>


    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="assets/js/setting-demo.js"></script>
    <script src="assets/js/demo.js"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });

    </script>
    <!-- include summernote css/js-->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>    
    <script>
      $(document).ready(function() {
          $('#summernote').summernote({
          placeholder: 'Input Content',
          tabsize: 4,
          height: 100
          });
      });
      $(document).ready(function() {
          $('#content').summernote({
          placeholder: 'Input Content',
          tabsize: 4,
          height: 100
          });
      });
      $(document).ready(function() {
          $('#footer').summernote({
          placeholder: 'Input Content',
          tabsize: 4,
          height: 100
          });
      });
        function sendMail(){
          var title = document.getElementById("title").value;
          var content = document.getElementById("content").value;
          var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function(){
              if(this.readyState == 4 && this.status == 200){
                  //console.log("this.responseText");
                  //alert(this.responseText);
                  if(this.responseText == "success"){
                      document.getElementById("msg").innerHTML = "<div class='alert alert-success'>Mail has been send to all Users successfully!</div>";
                  }else{
                      document.getElementById("msg").innerHTML = "<div class='alert alert-warning'>No user available to send email</div>";
                  }                
              }
          }
          xhttp.open("POST","mail/sendmail.php",true);
          xhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
          xhttp.send("title="+title+"&content="+content);
        }
    </script>
  </body>
</html>
