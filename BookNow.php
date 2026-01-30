<html>
    <head>
        <title>
            Book Now
        </title>

        <link rel="stylesheet" type="text/css" href="BookNowStyle.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>

    <script>

        function checkForm(book){
            var name=document.getElementById("name").value;
            var email=document.getElementById("email").value;
            var telephone=document.getElementById("telephone").value;
            var city=document.getElementById("city").value;
            var contact = document.querySelectorAll(".contact:checked");
            var emailPattern = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
            var telPattern=/^[0-9]{10}$/;
            var selectedDate = new Date(document.getElementById("date").value);
            var today = new Date();
            today.setHours(0, 0, 0, 0);

            if(name==""){
                alert("Please enter your full name");
                return false;
            }
            else if(email==""){
                alert("Please enter your Email");
                return false;
            }
            else if(!emailPattern.test(email)){
                alert("Please enter valid Email");
                return false;
            }
            else if(selectedDate < today){
            alert("Please select a future date. Past dates are not allowed.");
            return false;
            }
            else if(telephone==""){
                alert("Please enter your phone number");
                return false;
            }
            else if(!telPattern.test(telephone)){
                alert("Please enter valid phone number");
                return false;
            }
            else if(city==""){
                alert("Please enter your city");
                return false;
            }
            else if(contact.length==0){
                alert("Please choose the preferred method to contact");
                
                return false;
            }
            
             
            else{
                alert("Thank You!\n\nYour booking request has been sent successfully. We will contact you within 24 hours.");
            }
        }

        

        function autoExpand(textarea){
            textarea.style.height="auto";
            textarea.style.height=textarea.scrollHeight+"px";
        }

        

    </script>

    <body class="contact">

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
             <ul>
            <li><a href="Home.php">Home</a></li>
            <li><a href="About.php">About us</a></li>
            <li><a href="Album.php">Albums</a></li>
            <li><a href="BookNow.php">Book Now</a></li>
        </ul>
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



        <!--HTML code for form-->
        <div class="form">
            <h1>LET'S CREATE SOMETHING BEAUTIFUL</h1>
            <form name="book" action="insert.php" method="post" onsubmit="return checkForm(this)">

                <table  cellpadding="10%">
                    <tr>
                        <td width="50%">
                            <label>
                                Full Name
                                <br>
                                <input type="text" id="name" name="name" placeholder="Enter your full name">
                            </label>
                        </td>
                        <td width="50%">
                            <label>
                                Inquiry Type
                                <br>
                                <select id="inquiry" name = "inquiry">
                                    <option value="wedding">
                                        Wedding
                                    </option>
                                    <option value="landscape">
                                        Landscape
                                    </option>
                                    <option value="event">
                                        Event
                                    </option>
                                    <option value="baby">
                                        Baby
                                    </option>
                                    <option value="wildlife">
                                        Widelife
                                    </option>
                                    <option value="nature">
                                        Nature
                                    </option>
                                    <option value="other">
                                        Other
                                    </option>
                                </select>
                            </label>
                        </td>
                    </tr>

                    <tr>
                        <td width="50%">
                            <label>
                                Email Address
                                <br>
                                <input type="email" id="email" name="email" placeholder="user@example.com">
                            </label>
                        </td>
                        <td width="50%">
                            <label>
                                Desired Date (Optional)
                                <br>
                                <input type="date" id="date" name="date">
                                <br>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label>
                                Phone Number
                                <br>
                                <input type="tel" id="telephone" name="telephone" placeholder="XXXXXXXXXX">
                            </label>
                        </td>
                        <td width="50%" rowspan="2">
                                <label>Preferred method to contact</label>
                                <br>
                                <label>
                                <input type="checkbox" class="contact" name="contact[]" value="email">By Email
                                </label>
                                <br>
                                <label>
                                <input type="checkbox" class="contact" name="contact[]" value="call">By Call
                                </label>
                                <br>
                                <label> 
                                <input type="checkbox" class="contact" name="contact[]" value="sms">By SMS
                                </label>
                        </td>
                    
                    </tr> 
                    
                    <tr>
                        <td>
                            <label>
                                Your City
                                <br>
                                <input type="text" id="city" name="city" placeholder="Enter your city">
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="2">
                            <label>
                                Describe Your Vision
                                <br>
                                <textarea name="comment" cols="100%" oninput="autoExpand(this)" placeholder="Tell me about your style, location ideas, or the vibe you're going for...."></textarea>
                                
                            </label>
                        </td>
                    </tr>
                    <tr align="center">
                        <td>
                            <button type="submit" name="submit" class="submit">
                                <i class="fas fa-paper-plane"></i> Request 
                            </button>
                        </td>
                        <td>
                            <button type="reset" class="reset">
                                <i class="fas fa-sync-alt"></i> Clear All 
                            </button>
                        </td>
                    </tr>
                </table>

            </form>
        </div>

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