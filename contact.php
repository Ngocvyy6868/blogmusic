<?php  
include "admin/database/database.php";
include "admin/database/blogcategories.php";
include "admin/database/settings.php";
include "admin/database/sliders.php";
include "admin/database/socials.php";
include "admin/database/about.php";
include "admin/database/links.php";
include "admin/database/subscribers.php";

$database = new database();
$db = $database->connect();

$settings = new settings($db);
$settings->id = 1;
$settings->read();

$blogcategories = new blogcategories($db);
$stmt_blogcategories = $blogcategories->readAll();

$socials = new socials($db);
$stmt_socials = $socials->readAll();

$links = new links($db);
$stmt_links = $links->readAll();

$about = new about($db);
$about->id = 1;
$about->read();

/*verify code*/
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Contact</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Mixtape template project">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="styles/bootstrap-4.1.2/bootstrap.min.css">
<link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.carousel.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.theme.default.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/animate.css">
<link rel="stylesheet" type="text/css" href="styles/contact.css">
<link rel="stylesheet" type="text/css" href="styles/contact_responsive.css">
</head>
<body>

<div class="super_container">
    
    <!-- Header -->
    <?php include"includes/header.php"; ?>

    <!-- Home -->

    <div class="home">
        <div class="home_inner">
            <!-- Image artist: https://unsplash.com/@yoannboyer -->
            <div class="parallax_background parallax-window" data-parallax="scroll" data-image-src="images/contact.jpg" data-speed="0.8"></div>
            <div class="home_container">
                <div class="home_content text-center">
                    <div class="home_subtitle">Just us</div>
                    <div class="home_title">Contact</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact -->

    <div class="contact">
        <div class="container">
            <div class="row">
                
                <!-- Contact Form -->
                <div class="col-lg-6">
                    <div class="contact_form_container">
                        <div class="contact_title">Send us a message</div>
                        <form action="#" class="contact_form" id="contact_form">
                            <input type="text" class="contact_input" placeholder="Name" required="required">
                            <input type="email" class="contact_input" placeholder="E-mail" required="required">
                            <input type="text" class="contact_input" placeholder="Subject">
                            <textarea class="contact_input contact_textarea" placeholder="Message" required="required"></textarea>
                            <button class="contact_button">Send Message</button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-6 contact_col">
                    <div class="contact_info">
                        <div class="contact_title">Where to find us</div>
                        <div class="contact_text">
                            <p>In vitae nisi aliquam, scelerisque leo a, volutpat sem. Vivamus rutrum dui fermentum eros hendrerit, id lobortis leo volutpat. Maecenas sollicitudin est in libero pretium interdum. Nullam volutpat dui sem, ac congue purus luctus nec. Curabitur luctus luctus erat, sit amet facilisis quam congue quis. Quisque ornare luctus erat id dignissim. Nullam ac nunc quis ex porttitor luctus.</p>
                        </div>
                        <div class="contact_info_list">
                            <ul>
                                <li class="d-flex flex-row align-items-start justify-content-start">
                                    <div><div>Address</div></div>
                                    <div><?php echo ($settings->contact_address) ?></div>
                                </li>

                                <li class="d-flex flex-row align-items-start justify-content-start">
                                    <div><div>Phone</div></div>
                                    <div><?php echo ($settings->contact_phone) ?></div>
                                </li>
                                <li class="d-flex flex-row align-items-start justify-content-start">
                                    <div><div>E-mail</div></div>
                                    <div><?php echo ($settings->contact_email) ?></div>
                                </li>
                            </ul>
                        </div>

                        <?php 
                        while($rows = $stmt_socials->fetch()){
                        ?>
                        <div class="social">
                            <ul class="d-flex flex-row align-items-center justify-content-start">
                                <?php echo $rows['icon'] ?>
                            </ul>
                        </div>
                        <?php 
                        }
                         ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include"includes/footer.php"; ?>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="styles/bootstrap-4.1.2/popper.js"></script>
<script src="styles/bootstrap-4.1.2/bootstrap.min.js"></script>
<script src="plugins/greensock/TweenMax.min.js"></script>
<script src="plugins/greensock/TimelineMax.min.js"></script>
<script src="plugins/scrollmagic/ScrollMagic.min.js"></script>
<script src="plugins/greensock/animation.gsap.min.js"></script>
<script src="plugins/greensock/ScrollToPlugin.min.js"></script>
<script src="plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
<script src="plugins/easing/easing.js"></script>
<script src="plugins/progressbar/progressbar.min.js"></script>
<script src="plugins/parallax-js-master/parallax.min.js"></script>
<script src="plugins/jPlayer/jquery.jplayer.min.js"></script>
<script src="plugins/jPlayer/jplayer.playlist.min.js"></script>
<script src="js/contact.js"></script>
</body>
</html>