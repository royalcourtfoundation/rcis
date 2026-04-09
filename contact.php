<?php include_once('conn.php') ?>

<!---Insert Product--->
<?php 
if(isset($_POST['contactSubmit']))
{
	$name = $_POST['name'];
	$mobile = $_POST['phone'];
	$email = $_POST['email'];	
  $message = $_POST['message'];	
	$query = mysqli_query($conn,"insert into contact(name,mobile,email,message,submitDate) values('$name','$mobile','$email','$message',NOW())");
	if($query){
	$msg = '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Successfully Submitted!</strong>  </div>';
	}
else
{
	$msgError = '<div class="alert alert-danger"> <button type="button" class="close" data-dismiss="alert">&times;</button><strong>Some Server Error! </strong> </div>';
}
}
?>





<!doctype html>
<html lang="en">

<!-- Mirrored from entiretimes.com/html/school/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 05 Jun 2021 12:00:30 GMT -->
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Fav Icon -->
<link rel="shortcut icon" href="favicon.ico">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="css/bootstrap.min.css">
<link href="css/all.css" rel="stylesheet">
<link href="css/owl.carousel.css" rel="stylesheet">

<!-- <link rel="stylesheet" href="css/switcher.css"> -->
<link rel="stylesheet" href="rs-plugin/css/settings.css">
<!-- Jquery Fancybox CSS -->
<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.min.css" media="screen" />
<link href="css/animate.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet"  id="colors">
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
<title>International School System</title>
</head>
<body>

<!--Header Start-->
<?php
include('header.php')
?>
<!--Header End--> 

<!-- Inner Heading Start -->
<div class="innerHeading-wrap">
  <div class="container">
    <h1>Contact Us</h1>
  </div>
</div>
<!-- Inner Heading End --> 

<!-- Inner Content Start -->
<div class="innerContent-wrap">
  <div class="container">
    <div class="cont_info ">
      <div class="row">
        <div class="col-lg-3 col-md-6 md-mb-30">
          <div class="address-item style">
            <div class="address-icon"> <i class="fas fa-phone-alt"></i> </div>
            <div class="address-text">
              <h3 class="contact-title">Call Us</h3>
              <ul class="unorderList">
                <li><a href="tel:77701234567">+91 9807-549-801</a></li>
                
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 md-mb-30">
          <div class="address-item style">
            <div class="address-icon"> <i class="far fa-envelope"></i> </div>
            <div class="address-text">
              <h3 class="contact-title">Mail Us</h3>
              <ul class="unorderList">
                <li><a href="https://mail.google.com/mail/u/0/" target="_bank">info@royalcourt.in</a></li>
                
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 sm-mb-30">
          <div class="address-item">
            <div class="address-icon"> <i class="far fa-clock"></i> </div>
            <div class="address-text">
              <h3 class="contact-title">Opening Hours</h3>
              <ul class="unorderList">
                <li>Mon - Fri : 10am to 2pm</li>
                
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="address-item">
            <div class="address-icon"> <i class="fas fa-map-marker-alt"></i> </div>
            <div class="address-text">
              <h3 class="contact-title">Address</h3>
              <p> Mahanagar, Lucknow</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-7"> 
        
        <!-- Register Start -->
        <div class="login-wrap">
          <div class="contact-info login_box">
            <div class="contact-form loginWrp registerWrp">
              <form id="contactForm" method="post">
                <div class="row">
                <div class="col-lg-5"> <h3>Get In Touch</h3> </div>
                <div class="col-lg-7">
                <?php if(isset($msg)){echo $msg;}?>
                <?php if(isset($msgError)){ echo $msgError;}?>
                </div>
                </div>            
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <input type="text" name="name" class="form-control" placeholder="Type Name" required>
                    </div>
                  </div>  

                  <div class="col-lg-6">
                    <div class="form-group">
                     
                      <input name="phone" class="form-control" placeholder="Phone" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" type = "number" maxlength = "10" required/>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <input type="email" name="email" class="form-control" placeholder="Email Address">
                    </div>
                  </div>
                  
                  <div class="col-lg-12">
                    <div class="form-group">
                      <textarea name="message" class="form-control" placeholder="Message" require></textarea>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <button type="submit" class="default-btn btn send_btn" name="contactSubmit"> Submit <span></span></button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- Register End --> 

        <!---Message Area-->

<!---Message Area-->
      </div>
      <div class="col-lg-5">
        <div class="map">
          <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3021674.414950062!2d41.11423519392498!3d42.30298232333148!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40440cd7e64f626b%3A0x4f907964122d4ac2!2sGeorgia!5e0!3m2!1sen!2s!4v1545313690667" width="100%" height="511" frameborder="0" style="border:0" allowfullscreen=""></iframe> -->
        
            <!-- <iframe src="https://goo.gl/maps/nyjWDnveYUmhhzHG7" width="100%" height="511" frameborder="0" style="border:0" allowfullscreen=""></iframe> -->

              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.610166936441!2d80.95760431504435!3d26.8841239831398!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399957df53da4057%3A0xfd50101acde8da14!2sRahim%20Nagar!5e0!3m2!1sen!2sin!4v1622987898542!5m2!1sen!2sin" width="100%" height="511" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Inner Content Start --> 



<!-- Footer Start -->
<?php
include('footer.php')
?>
<!-- Footer End --> 

<!--Copyright Start-->
<div class="footer-bottom text-center">
  <div class="container">
    <div class="copyright-text">Copyright © International School System 2020. All Rights Reserved</div>
  </div>
</div>
<!--Copyright End--> 

<!-- Js --> 
<script src="js/jquery.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/popper.min.js"></script> 
<script src="rs-plugin/js/jquery.themepunch.tools.min.js"></script> 
<script src="rs-plugin/js/jquery.themepunch.revolution.min.js"></script> 
<!-- Jquery Fancybox --> 
<script src="js/jquery.fancybox.min.js"></script> 
<!-- Animate js --> 
<script src="js/animate.js"></script> 
<script>
  new WOW().init();
</script> 
<!-- WOW file --> 
<script src="js/wow.js"></script> 
<!-- general script file --> 
<script src="js/owl.carousel.js"></script> 
<script src="js/script.js"></script>
</body>

<!-- Mirrored from entiretimes.com/html/school/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 05 Jun 2021 12:00:30 GMT -->
</html>