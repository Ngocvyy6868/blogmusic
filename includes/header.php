<?php  
$sliders = new sliders($db);
$stmt_sliders = $sliders->readAll();
?>
<header class="header">
    <div class="header_content d-flex flex-row align-items-center justify-content-center">
        <div class="logo">
            <a href="index.php" class="logo">            
            <img style="width: 75px; height: 75px;" src="images/<?php echo $settings->site_logo ?>" alt="">
            </a>
        </div>
        <div class="log_reg">
            <ul class="d-flex flex-row align-items-start justify-content-start">
                <li><a href="#">Login</a></li>
                <li><a href="#"><?php echo $settings->site_name ?></a></li>
            </ul>
        </div>
        <nav class="main_nav">
            <ul class="d-flex flex-row align-items-start justify-content-start">
                <li class="active"><a href="index.php">Home</a></li>
                <li class="has-children">
                    <a href="#0" title="">Categories</a>
                    <ul >
                        <?php  
                        while($rows = $stmt_blogcategories->fetch()){
                        ?>
                        <li><a href="#"><?php echo $rows['title'] ?></a></li>
                        <?php  
                        }
                        ?>
                    </ul>
                </li>
                <li><a href="terms.php" title="">Terms</a></li>
                <li><a href="about.php" title="">About</a></li>
                <li><a href="contact.php" title="">Contact</a></li>
            </ul>
        </nav>
        <div class="hamburger ml-auto">
            <div class="d-flex flex-column align-items-end justify-content-between">
                <div>dadd</div>
                <div>adsda</div>
                <div>adae</div>
            </div>
        </div>
    </div>
</header>