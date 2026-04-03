<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="kba.css"> 
    <link rel="stylesheet" href="pack_drop_footer.css"> 

    <style>
        /* body{
          
            background-color:lightgray; 
        } */
        .l_b{
            background-color:antiquewhite ;
            font-size: 16px;
            font-weight: 550;
            padding: 4px 12px;
            border: 2px solid #000;
            border-radius: 5px;
            outline: none;
            margin-left: 20px;
           }
           body::-webkit-scrollbar{
            display: none;

            }
            .cen{
             padding:20px 0; 
            font-size:45px;
            font-weight: bold;
            
            }
                .fon{
            font-size:17px;
            font-family:Sans-Serif;            
         }
         .about-con{
          display: flex;  
        
       
       

    } 
    .ab{
         width: 250px; 
        /* background-color: antiquewhite; */
        border: 3px solid;
        border-radius: 8px;
        overflow: hidden;
         box-shadow: 0px 2px 4px rgba(0,0,0, 2); 
         margin: 70px;  

    }
    
    .about-con{
        padding: 16px;

    }
    .about-con p{
        font-size: 15px;
        margin-bottom: 8px;
        font-weight:bolder;
    }
    .ab img{
        width: 100%;
    }

    .footer {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 20px 50px;
      background-color:#1D2951;
      color:white;
    }

    .footer .left-content,
    .footer .right-content {
      flex: 1;
    }

    .footer .left-content {
      margin-right: 20px;
    }

    .footer .left-content p,
    .footer .right-content p {
      margin: 0 0 15px;
    }

    .footer .left-content p b,
    .footer .right-content p b {
      font-size: 20px;
    }

    .footer .right-content {
      text-align: center;
    }

    .footer .right-content p {
      line-height: 1.8;
    }

        

   
        
     
               
    </style>
</head>
<body>
<header>
        <table><tr>
                <td><img src="photoes/adv.png" alt="Welcome Image"> </td>
                <td><h2 style="color:white;">   Travel</h2></td>
                </tr>
        </table>
    
        <nav>
            <a href="main.php">Home</a>
            <a href="about.php">About us</a>
            <!-- <a href="packeges.php">Packages</a> -->
            <div class="dropdown">
            <a href="#" class="dropdown-toggle">Packages</a>
                <ul class="dropdown-menu">
                    <li><a href="admin/family.php">Family</a></li>
                    <li><a href="adv.php">Adventure</a></li>
                    <li><a href="solo.php">Solo</a></li>
                    <li><a href="hony.php">Honeymoon</a></li>
                </ul>
            </div>
            <a href="gallery.php">Gallery</a>
            <a href="book.php">Book</a>
            <a href="">Contact Us</a>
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

    <img src="photoes\ab.png" height="270px" width="100%" /><br><br><br>


   <div style="padding:5px ;margin:10px; "> <h3><p style="text-align:center; font-size:23px; color:#008ECC;">It’s all about the beautiful moments<br>
   <p style="text-align:center;font-size:30px;color:#008ECC;">Why Wandering Tours & Travel Pvt Ltd ?<br><br>
   <p style="text-align:center;font-size:20px;margin-left:180px;margin-right:180px;">Experience the contrasting flavours of this fascinating and diverse country with Wandering Tours & Travels, Best travel agency in Surat.
 We are a small, family run travel company with our head office located in Surat.
  We have been providing expert travel solutions to our domestic and overseas clients for over five years. 
  Our diverse range of destinations covers India’s top tourist spots as well as World’s Best Locations.
  </style></p>
    </h3>
     </div>

     <table>

        <tr>
           
            <td>
            <div style="margin-left:35px;background-color:#D1EAF0;padding:15px;">
            <div  style="font-weight: bold;font-size:35px;color:#008ECC;"> <p>Wandering Tours & Travels : </p></div><br>
                
                    <div class="fon">
                    <p>Wandering Tours & Travel is a Leading Tour Operator and Travel Agent established in 2005.</p><br>
                   <p>Our mission is to provide exceptional travel experiences through meticulous planning, dedicated service, and a deep understanding<br>
                     of our clients’ needs. also  inspire and enable travelers to explore the world with ease and excitement.</P><br>
                     <p>Regular maintenance and keeping feedbacks from our clients so proper facilities can provide.</p><br>
                 
                   <p>We believe that travel is not just about reaching a destination  but about creating lasting memories <br>and discovering new perspectives along the way.</p>
                   
                </div>
            
            </td>
            <td> <img src="photoes\ab1.png"  width="600" height="450" style="padding:25px 0; "></td>
        </tr>
</table> <br>
    
           <br> <div  style="text-align:center;font-size:45px;color:#008ECC;font-weight:bolder;"> <p>Why Choose Us??</p></div><br>
                
                

<div class="about-con">

        <div class="ab">
            <img src="photoes\best.png">
            <div class="about-con">
                <p> BEST DESTINATION</p>
            </div>
        </div>
        <div class="ab">
           <img src="photoes\price.png">
            <div class="about-con">
                <p>AFFORDABLE PRICES </p>
            </div>
        </div>
        <div class="ab">
           <img src="photoes\hotel.png">
            <div class="about-con">
                <p>HOTEL BOOKING</p>
            </div>
        </div>
        <div class="ab">
           <img src="photoes\tra.png">
            <div class="about-con">
                <p>TOUR & TRAVEL SERVICES</p>
            </div>
        </div>
  
    </div> 

<table>

<tr>
    <td> <img src="photoes\n2.png"  width="400" height="450" style="margin-left:15px;padding:25px 0; "></td>
    <td>
    <div style="background-color:#D1EAF0;padding:5px;">
    <div  style="margin-left:5px; font-weight:bolder;font-size:35px;color:008ECC;">Our Values :</div><br>
        
            <div class="fon">
            <h4>Customer-Centricity: </h4><p>Our customers are at the heart of everything we do.<br>
                 We listen, understand, and respond to their needs with empathy and dedication that their experience with us is exceptional at every touchpoint.</p><br>
            <h4>Collaboration: </h4><p>We value teamwork and believe that collaboration drives success. By working together and leveraging diverse perspectives, we achieve more<br> innovative and effective solutions.<P><br>
            <h4>Innovation : </h4><p>We believe in the power of creativity and continuous improvement.<br>
                By fostering an environment that encourages new ideas and embraces change, we strive to stay ahead of industry trends  solutions.</p><br>
            <br><br>
        </div>
    
    </td>
</tr>
</table> <br><br>

<div class="footer">
    <!-- Left Content -->
    <div class="left-content" style="margin-left:100px;">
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