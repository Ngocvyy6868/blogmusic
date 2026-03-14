<?php  
$sliders = new sliders($db);
$stmt_sliders = $sliders->readAll();


?>
<div class="home">
        <div class="home_slider_container">
            
            <!-- Home Slider -->
            <div class="owl-carousel owl-theme home_slider">
                
                <!-- Slide -->
                <?php 
                while($rows = $stmt_sliders->fetch()){
                ?>
                <div class="owl-item">
                    <div class="background_image" style="background-image: url('images/sliders/<?php echo $rows['image'] ?>');">
                        
                </div>
                <div class="home_container">
                    <div class="home_container_inner d-flex flex-column align-items-center justify-content-center">
                    <div class="home_content text-center">
                                <div class="home_subtitle"><?php echo $rows['title'] ?></div>
                                <div class="home_title"><h1>Love is all around</h1></div>
                                <div class="home_link"><a href="#">Listen on Soundcloud</a></div>
                    </div>
                </div>
            </div>
                </div>
        <?php  
        }
        ?>      
                <?php 
                while($rows = $stmt_sliders->fetch()){
                ?>
                <div class="owl-item">
                    <div class="background_image" style="background-image: url('images/sliders/<?php echo $rows['image'] ?>');"></div>

                    <div class="row s-hero__slide-content animate-this" style="height:525px; min-height:525px;">
                        <div class="column">
                            
                            <h1 class="s-hero__slide-text">
                                <a href="#0">
                                    <?php echo $rows['title'] ?>
                                </a>
                            </h1>
                        </div>
                    </div>

                </div>
        <?php  
        }
        ?>

                <?php 
                while($rows = $stmt_sliders->fetch()){
                ?>
                <div class="owl-item">
                    <div class="background_image" style="background-image: url('images/sliders/<?php echo $rows['image'] ?>');"></div>

                    <div class="row s-hero__slide-content animate-this" style="height:525px; min-height:525px;">
                        <div class="column">
                            
                            <h1 class="s-hero__slide-text">
                                <a href="#0">
                                    <?php echo $rows['title'] ?>
                                </a>
                            </h1>
                        </div>
                    </div>

                </div>
        <?php  
        }
        ?>
                
            </div>
        </div>
    </div>