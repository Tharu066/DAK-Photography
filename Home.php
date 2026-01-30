<html>
<head>
<title>Home</title>
<link rel="icon" type="image/x-icon" href="DAK.png">
<link rel = "stylesheet" href ="HomeStyle.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<div class="header">

  
    <div class="left">
        <div class="logo">
            <img src="DAK.png" width="95" height="90">
        </div>


	<div class="vline"></div>


        <div class="title">
            <div class="dak">DAK</div>
            <div class="photography">Photography</div>
        </div>
    </div>

 
    <div class="navibar">
        <ul>
             <ul>
            <li><a href="Home.php">Home</a></li>
            <li><a href="About.php">About us</a></li>
            <li><a href="Album.php">Albums</a></li>
            <li><a href="BookNow.php">Book Now</a></li>
        </ul>
        </ul>
    </div>

    
    <div class="social">
        <a href="https://www.facebook.com/share/1ARrEy27wy/">
            <img src="facebook.png" >
        </a>
        <a href="https://www.instagram.com">
            <img src="instagram.png" >
        </a>
    </div>

</div>
</div>

<div class = "mid">
	<div class = "text_box">
	<pre><p>	At DAK Photography, the focus is on creating powerful visual stories 
	that reflect genuine emotion and timeless beauty. 
	From spontaneous moments to carefully 
	planned compositions, every photograph is taken 
	with attention to detail, creativity, and technical excellence. 
	The goal is not just to capture images, but to create 
	meaningful memories that speak with depth, clarity, and purpose.
	Whether capturing milestones, portraits, or candid moments, 
	each session is approached with dedication and passion, 
	ensuring every image reflects a unique story.
	</p></pre>
</div>
<div class = "slideshow">
<img class="slide" src="slide1.jpeg">
  <img class="slide" src="slide2.jpeg">
  <img class="slide" src="slide3.jpeg">
   <img class="slide" src="slide4.jpeg">
</div>
</div>



<a href="About.php" class="btn">SEE MORE</a>

<script>
let index = 0;
const slides = document.querySelectorAll(".slide");

function showSlides() {
  slides.forEach(slide => slide.classList.remove("active"));
  slides[index].classList.add("active");
  index = (index + 1) % slides.length;
  setTimeout(showSlides, 3000); // change every 3 seconds
}

showSlides();
</script>

   <div class="footer">
            <div class="part1">
                <div class="icon">
                    <img src="DAK.png" width="152px" height="135px">
                </div>
                <div class="links">
                    <div class="title"> Links </div>
                    <div class="link"><a href="Home.php">Home</a></div>
                    <div class="link"><a href="About.php">About Us</a></div>
                    <div class="link"><a href="Album.php">Albums</a></div>
                    <div class="link"><a href="BookNow.php">Book Now</a></div>
                </div>
                <div class="contact">
                    <div class="title">Get In Touch</div>
                    <div class="link"><i class="fa-solid fa-phone"></i><a href="tel:+94723302270">072 3302270</a></div>
                    <div class="link"><i class="fa-brands fa-whatsapp"></i><a href="https://wa.me/94723302270" target="_blank">072 3302270</a></div>
                    <div class="link"><i class="fa-solid fa-envelope"></i><a href="mailto:reshangimanshakkd@gmail.com">reshangimanshakkd@gmail.com</a></div>
                </div>
            </div>
            <div class="part2">
                <p>&copy; <span id="year"></span> | DAK Photography | All rights reserved.</p>
            </div>
        </div>
        <script>
        document.getElementById("year").innerHTML = new Date().getFullYear();
        </script>

</body>
</html>
