<?php  
$socials = new socials($db);
$stmt_socials = $socials->readAll();
?>
<footer class="footer">
    <div class="footer_container d-flex flex-xl-row flex-column align-items-start justify-content-start">
        <div class="newsletter_container">
            <div class="newsletter_title"><h2>Subscribe to our newsletter</h2></div>
            <form action="#" id="newsletter_form" class="newsletter_form">
                <input type="email" class="newsletter_input" placeholder="Your E-mail" required="required" onclick="btn_subscribe()">
                <button class="newsletter_button">Subscribe</button>
            </form>
        </div>
        <div class="footer_lists d-flex flex-sm-row  flex-column align-items-start justify-content-start ml-xl-auto">

            <!-- Useful Links -->
            <div class="footer_list">
                <div class="footer_list_title">Useful Links</div>
                <ul>
                    <?php  
                    while($rows = $stmt_links->fetch()){
                    ?>
                    <li><a href="<?php echo $rows['url'] ?>"><?php echo $rows['title'] ?></a></li>
                    <?php  
                    }
                    ?>
                </ul>
            </div>

            <!-- Mixtape -->
            <div class="footer_list">
                <div class="footer_list_title">Follow Us</div>
                <ul>
                    <?php
                    while($rows = $stmt_socials->fetch()){
                    ?>
                    <li><a href="<?php echo $rows['url'] ?>" target="_blank"><?php echo $rows['title'] ?></a></li>
                    <?php  
                    }
                    ?>
                </ul>
            </div>

            <!-- Connect -->
            <div class="footer_list">
                <div class="footer_list_title">Connect</div>
                <ul>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Shippings</a></li>
                    <li><a href="#">Jobs</a></li>
                    <li><a href="#">Social Media</a></li>
                    <li><a href="#">Soundcloud</a></li>
                </ul>
            </div>


        </div>

    </div>
<div class="column large-3 medium-6 tab-12 s-footer__info" style="text-align: center;">
                <h3>About Our Site</h3>
                <p>
                <?php echo $settings->site_footer ?>
                </p>
                </div>
</footer>

<script>
function btn_subscribe(){
    var email = document.getElementById("email").value;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            if(this.responseText == 'success'){
                document.getElementById('email').value = "";
                document.getElementById('msg').innerHTML = "Please check your email to verify account.";
            }else if(this.responseText == 'resend_mail'){
                document.getElementById('email').value = "";
                document.getElementById('msg').innerHTML = "Verification link has been sent to your email.";
            }else if(this.responseText == 'already_subscriber'){
                document.getElementById('email').value = "";
                document.getElementById('msg').innerHTML = "You has already been subscribed with this email";
            }else{
                document.getElementById('msg').innerHTML = "Your account has been actived.";
            }
            //console.log(this.responseText);
        }
    }
    xhttp.open("Post","subscriber.php",true);
    xhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
    xhttp.send('email='+email);
}

</script>