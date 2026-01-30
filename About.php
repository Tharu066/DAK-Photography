
<html>
<head>
   
    <title>About Us | DAK</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,700;1,700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>

        .vline {
    width: 4px;
    height: 100px;
    background-color: white;
    
}

.header {
    position:absolute;        
    top: 0;
    left: 0;
    margin-bottom:10px ;
    width: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 30px;
   /* background: rgba(0, 0, 0, 0.4);*/
}

.left {
    display: flex;
    align-items: center;
    gap: 100px;
}




.title {
    line-height: 1.1;
}

.title .dak {
    font-size: 55px;
    font-weight: bold;
    font-family: Arial;
    color:white;
    letter-spacing: 20px;
    text-align:center;
}

.title .photography {
    font-size: 16px;
    letter-spacing: 8px;
    font-family: Arial;
    color:white;
    text-align:center;
    
}


ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  display: flex;
  justify-content: flex-end;
   gap: 30px;
 
}

li {
  margin: 0;

}


.navibar a:link, a:visited {
  display: block;
  width: 138px;
  text-align: center;
  font-family: Arial;
  font-weight: bold;
  font-size: 18px;
  padding: 8px 15px;
  text-decoration: none;
  text-transform: uppercase;
  color: white;
  padding: 6px 10px;
  transition: background-color 0.3s ease;
 
}

.navibar a:hover, .navibar a:active {
  background-color:red;
border-radius: 4px;
color:white;

}






.social img {
    width: 75px;  
    height: 75px;      
    margin-left: -10px;
    
  
}


.social {
    display: flex;
    align-items: center;
     margin-right: 30px;
}




        /* CSS STYLES - DARK BLUE THEME */
       * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a192f; 
            color: #e6f1ff;
            line-height: 1.7;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
            align-items: center;
        }

        /* PHOTO SLIDER ANIMATION CODE */
        .about-image {
            position: relative;
            width: 100%;
            height: 500px; /* Fixed height to keep layout stable */
            border-radius: 8px;
            box-shadow: 20px 20px 0px #112240; 
            overflow: hidden;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            animation: imageSlider 12s infinite; /* 12 seconds total loop */
        }

        /* Timing logic for 3 photos */
        .about-image img:nth-child(2) { animation-delay: 4s; }
        .about-image img:nth-child(3) { animation-delay: 8s; }

        @keyframes imageSlider {
            0% { opacity: 0; }
            5% { opacity: 1; }   /* Fade in */
            30% { opacity: 1; }  /* Stay visible */
            35% { opacity: 0; }  /* Fade out */
            100% { opacity: 0; }
        }

        /* TEXT CONTENT STYLING */
        .subtitle {
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.85rem;
            color: #64ffda; 
            margin-bottom: 15px;
            display: block;
            font-weight: 600;
        }

        .title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            line-height: 1.1;
            margin-bottom: 30px;
            color: #ccd6f6; 
        }

        .description {
            margin-bottom: 25px;
            color: #8892b0; 
            font-size: 1.15rem;
        }

        /* STATS SECTION */
        .stats {
            display: flex;
            gap: 50px;
            margin: 40px 0;
            border-top: 1px solid #233554;
            padding-top: 35px;
        }

        .number {
            display: block;
            font-size: 2rem;
            font-weight: 600;
            color: #64ffda; 
            margin-bottom: 5px;
        }

        .label {
            font-size: 0.75rem;
            color: #a8b2d1;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .btn {
            display: inline-block;
            padding: 18px 40px;
            background-color: transparent;
            color: #64ffda;
            border: 1.5px solid #64ffda;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-weight: 600;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: rgba(100, 255, 218, 0.1);
            transform: translateY(-3px);
        }

        @media (max-width: 992px) {
            .about-grid { grid-template-columns: 1fr; text-align: center; }
            .stats { justify-content: center; }
            .about-image { max-width: 90%; margin: 0 auto; height: 400px; }
        }

        /* Style for footer */

.footer {
    background-color: #000000;
    color: white;
    margin-top: 40px;
    padding: 50px 20px 20px 20px;
    font-family: 'Poppins', sans-serif;
    width:100%;
}

.part1 {
    display: flex;
    justify-content: space-around; 
    flex-wrap: wrap; 
    max-width: 100%;
    margin: 0 auto;
    border-bottom: 1px solid #333;
    padding-bottom: 30px;
    text-align:center;
}

.titles {
    color: goldenrod;
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
    text-align: center;
}

div.links{
    display: flex;
    flex-direction: column;
    justify-items: center;
    align-items: center;
}

div.link {
    display: flex;
    margin-bottom: 12px;
    gap: 10px;
}

div.contact{
    display: flex;
    flex-direction: column;
    justify-items: center;
    align-items: center;
}

.icon{
    justify-content: center;
    align-content: center;
}

div.link i {
    color: goldenrod;
    width: 20px;
}

div.link a {
    color: #bbb; 
    text-decoration: none;
    transition: 0.3s;
    text-align: center;
}

div.link a:hover {
    color: goldenrod;
    transform:scale(1.05,1.05);
}

.part2 {
    text-align: center;
    padding-top: 20px;
    font-size: 0.9rem;
    color: #777;
}




    </style>
</head>
<body>

    <!--HTML code for header-->
    <div class="header">

  
    <div class="left">
        <div class="logo">
            <img src="DAK.png" width="95px" height="90px">
        </div>


    <div class="vline"></div>


        <div class="title">
            <div class="dak">DAK</div>
            <div class="photography">Photography</div>
        </div>
    </div>

 
    <div class="navibar">
        <ul>
            <li><a href="Home.php">Home</a></li>
            <li><a href="About.php">About us</a></li>
            <li><a href="Album.php">Albums</a></li>
            <li><a href="BookNow.php">Book Now</a></li>
        </ul>
    </div>

    
    <div class="social">
        <a href="https://www.facebook.com">
            <img src="facebook.png" >
        </a>
        <a href="https://www.instagram.com">
            <img src="instagram.png" >
        </a>
    </div>

</div>

    <main class="container">
        <section class="about-grid">
            
            <div class="about-image">
                <img src="WhatsApp Image 2025-12-28 at 12.36.35 PM.jpeg" alt="Team 1">
                <img src="WhatsApp Image 2025-12-28 at 1.09.36 PM.jpeg" alt="Team 2">
                <img src="WhatsApp Image 2025-12-28 at 1.09.35 PM.jpeg" alt="Team 3">
            </div>

            <div class="about-content">
                <span class="subtitle">Since 2022</span>
                <h1 class="title">About Us</h1>
                
                <p class="description">
                    We are a passionate team of creators focused on high-end visual storytelling. Our studio blends technical expertise with a deep appreciation for the art of the moment.
                </p>
                
                <p class="description">
                    From large-scale events to intimate portraits, we pride ourselves on a professional workflow that puts your vision first.
                </p>

                <div class="stats">
                    <div class="stat-item">
                        <span class="number">100+</span>
                        <span class="label">Events</span>
                    </div>
                    <div class="stat-item">
                        <span class="number">4000+</span>
                        <span class="label">Photos</span>
                    </div>
                    <div class="stat-item">
                        <span class="number">03</span>
                        <span class="label">Awards</span>
                    </div>
                </div>

                <a href="BookNow.php" class="btn">Capture Now</a>
            </div>

        </section>
    </main>

       <div class="footer">
            <div class="part1">
                <div class="icon">
                    <img src="DAK.png" width="152px" height="135px">
                </div>
                <div class="links">
                    <div class="titles"> Links </div>
                    <div class="link"><a href="Home.php">Home</a></div>
                    <div class="link"><a href="About.php">About Us</a></div>
                    <div class="link"><a href="Album.php">Albums</a></div>
                    <div class="link"><a href="BookNow.php">Book Now</a></div>
                </div>
                <div class="contact">
                    <div class="titles">Get In Touch</div>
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