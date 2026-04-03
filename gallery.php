<?php
session_start();
?>
 
 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>packeges</title>
     <link rel="stylesheet" href="kba.css">
     <link rel="stylesheet" href="pack_drop_footer.css">
     <style>
     * {
         margin: 0px;
         padding: 0px;
         box-sizing: border-box;

         /* font-family: sans-serif; */
     }

     .l_b {
         background-color: antiquewhite;
         font-size: 16px;
         font-weight: 550;
         padding: 4px 12px;
         border: 2px solid #000;
         border-radius: 5px;
         outline: none;
         margin-left: 20px;
     }

     body::-webkit-scrollbar {
         display: none;

     }

     .cen {
         padding: 20px 0;
         font-size: 45px;
         font-weight: bold;
         font-style: italic;
     }

     .img-gal {
         width: 90%;
         margin: 30px auto 50px;
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         grid-gap: 50px;



     }

     .img-gal img {
         width: 300px;
         height: 300px;
         border: 3px solid;
         border-radius: 8px;
         box-shadow: 0px 2px 4px rgba(0, 0, 0, 2);
         /* cursor: pointer; */
     }

     .img-gal img:hover {
         /* transform:scale(0.8) rotate(15deg); */
         transform: scale(1.1) rotateY(10deg) rotateX(10deg);

         border-radius: 4px;
         box-shadow: 0 32px 75px rgba(68, 77, 136, 0.2);
     }

     .full-img {
         width: 80%;
         height: 100vh;
         background: rgba(0, 0, 0, 0.9);
         position: fixed;
         top: 0;
         left: 0;
         display: none;
         align-items: center;
         justify-content: center;

     }

     .full-img img {
         width: 100%;
         max-width: 500px;
         height: auto;
     }

     .full-img span {
         position: absolute;
         top: 5%;
         right: 5%;
         font-size: 30px;
         color: white;
         cursor: pointer;
     }
     </style>
 </head>

 <body>
     <header>

         <table>
             <tr>
                 <td><img src="adv.png" alt="Welcome Image"> </td>
                 <td>
                     <h2 style="color:white;"> Travel</h2>
                 </td>
             </tr>
         </table>

         <nav>
             <a href="main.php">Home</a>
             <a href="about.php">About us</a>
             <a href="packeges.php">Packages</a>
             <a href="gallery.php">Gallery</a>
             <a href="book.php">Book</a>
             <a href="contact.php">Contact Us</a>
         </nav>

         <div>
             <?php
            

                if(isset($_SESSION['u1'])){
                    echo '<span>welcome-'.($_SESSION['u1']).'</span>';
                    echo '<a href="logout.php" class="l_b">Logout</a>';
                }else{
                   echo ' <a href="login.php" class="l_b" style="color:black"> Login</a>';
                  echo ' <a href="register.php" class="l_b" style="background-color:antiquewhite ;color:black; ">Register</a>';
                   
                }
            ?>

         </div>

     </header>

     <div class="cen">
         <center> Gallery</center>
     </div>


     <div class="full-img" id="fullimgbox">
         <img src="n1.png" id="fullimg">
         <span onclick="cfullimg1()">x</span>
     </div>


     <div class="img-gal">
         <img src="photoes\k1.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k2.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k45.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k4.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k40.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k7.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k8.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k9.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k6.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k10.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k11.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k12.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k13.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k14.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k15.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k16.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k17.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k18.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k19.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k20.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k21.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k22.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k23.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k24.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k25.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k26.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k27.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k28.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k29.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k30.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k31.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k32.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k33.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k34.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k35.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k36.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k37.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k38.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k39.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k5.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k41.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k42.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k43.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k44.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k46.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k47.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k51.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k49.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k50.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k52.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k53.png" onclick="ofullimg2(this.src)">
         <img src="photoes\k3.png" onclick="ofullimg2(this.src)">
     </div>
     <script>
     var a = document.getElementById("fullimgbox");
     var b = document.getElementById("fullimg");

     function ofullimg2(pic) {
         a.style.display = "flex";
         b.src = pic;
     }

     function cfullimg1() {
         a.style.display = "none";
     }
     </script>

     <div class="footer">
         <!-- Left Content -->
         <div class="left-content">
             <p style="font-size: 25px; font-weight: bolder;">Wandering Tours & Travels Pvt. Ltd.</p>
             <p>
                 <b>Head Office Address:</b><br>
                 /G-6-7, River Palace,<br>
                 Near Navdi Ovara, Nanpura,<br>
                 Surat - 395001.<br>
                 Phone: 0261-4009797<br>
                 Email: contact@wandertravelsurat.com
             </p>
             <p>
                 <b>Ghod Dod Branch Address:</b><br>
                 U 3-4, Tribhuvan Complex,<br>
                 Opp. Shiv Shakti Sweets,<br>
                 Ghod Dod Road, Surat – 395001.<br>
                 Phone: 0261 2991005 & 0261 2991009<br>
                 Email: wandertourismgd@gmail.com
             </p>
         </div>

         <!-- Right Content -->
         <div class="right-content">
             <p><b>OTHER SERVICES</b></p>
             <p>
                 <span>&#187;</span>
                 Passport<br>
                 <span>&#187;</span>
                 Visa<br>
                 <span>&#187;</span>
                 International & Domestic Air Ticket<br>
                 <span>&#187;</span>
                 Travel Insurance<br>
                 <span>&#187;</span>
                 Car Rental<br>
                 <span>&#187;</span>
                 Car Go
             </p>
         </div>
     </div>


 </body>

 </html>