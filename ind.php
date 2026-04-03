<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user-login and Register</title>
    <!-- <link rel="stylesheet" href="abc.css"> -->
    <style>
        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-decoration: none;
    font-family: poppins;
}

header{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
    background-color: #30475e;
     color: white; 
     padding: 20px 0; 
     
    
}
 header nav a{
    color: white;
    margin-right:30px;
    font-weight: 500;
} 

header div.login_reg button{
    background-color:#75cfb8;
    font-size: 16px;
    font-weight: 550;
    padding: 4px 12px;
    border: 2px solid #000;
    border-radius: 5px;
    outline: none;
    margin-left: 20px;
}

header div.login_reg button:last-child{
    background-color: antiquewhite;
}

div.popup-con{
    position:fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba (0,0,0,0.2);
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    display: none;
 

}
 div.popup-con div.popup{
    background-color: #f0f0f0;
    width:350px;
    border-radius: 5px;
    padding: 20px 25px 30px 25px;
} 

 div.popup-con div.popup h2{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    color: #30475e;

 } 
div.popup-con div.popup h2 button{
    border: none;
    background-color:transparent;
    outline: none;
    font-size: 18px;
    font-weight: 550;
    color: #797775;
}
div.popup-con div.popup input{
        width:100%;
        margin-bottom: 20px;
        background-color: transparent;
        border: none;
        border-bottom: 2px solid #30475e;
        border-radius: 0;
        padding: 5px 0;
        font-weight: 550;
        font-size: 17px;
        outline: none;
}
div.popup-con div.popup button.login_btn{
    font-weight: 550;
    font-size: 15px;
    background-color: #30475e;
    color: white;
   padding: 4px 10px;
   border: none;
   outline: none;
}

div.popup-con div.popup button.res_btn{
    font-weight: 550;
    font-size: 15px;
    background-color: #30475e;
    color: white;
   padding: 4px 10px;
   border: none;
   outline: none;
}


        .error {
            color: red;
        }
        .background-image {
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            overflow: hidden;
           
        }
        div.user{
            color: #30475e ;
            background-color: #75cfb8;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: 500;

        }
        div.user a{
            color: white ;
            font-weight: 500;
        } 
    </style>

</head>
<body>
    <header>
        <h2> Tour-Travel</h2>
        <nav>
            <a href="#">Home</a>
            <a href="#">Abour Us</a>
            <a href="#">Places/Services</a>
            <a href="#">Hotels</a>
            <a href="#">Blog</a>
            <a href="#">Contact Us</a>
        </nav>
        

       
      
        <?php
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            echo "
            <div class='user'>
            {$_SESSION['u1']}-<a href='logout.php'>Logout</a>
            </div>
            ";
        } else {
            echo "
            <div class='login_reg'>
            <button type='button' onclick=\"popup('login_pop')\">Login</button>
            <button type='button' onclick=\"popup('reg_pop')\">Register</button>
            </div>
            ";
        }
        ?>
         <!-- <div class="login_reg">
            <button type="button" onclick="popup('login_pop')">Login</button>
            <button type="button" onclick="popup('reg_pop')">Register</button>
        </div> -->
    </header>

   

    <div class="popup-con" id="login_pop">
        <div class="popup">
            <form action="lo_re.php" method="POST">
                <h2>
                    <span>User Login</span>
                    <button type="reset" onclick="popup('login_pop')">X</button>
                </h2>
                <input type="text" placeholder="E-mail or Username" name="e_u">
                <input type="Password" placeholder="Password" name="p1">
                <button type="Submit" class="login_btn" name="login">LOGIN</button>
            </form>
            <!-- <img src="img2.png" alt="nature" class="background-image"> -->
        </div>
    </div>
    <div class="popup-con" id="reg_pop">
    

        <div class="popup">
            <form action="lo_re.php" method="POST">

          
           
                <h2>
                    <span>User Register</span>
                    <button type="reset" onclick="popup('reg_pop')">X</button>
                </h2>
               
               
            <?php  $u_err = $p_err =$c_err=$r_err=$e_err="";?>
                <input type="text" placeholder="Username" name="u1">
                <span class="error" name="u_err" <?php echo $u_err; ?>></span>

                <input type="Password" placeholder="Password" name="p1">
                <span class="error"  name="p_err" <?php echo $p_err; ?>></span>

                <input type="Password" placeholder="Re-enter the Password" name="r1">
                <span class="error"  name="r_err" <?php echo $r_err; ?>></span>

                <input type="text" placeholder="E-mail" name="e1">
                <span class="error"  name="e_err" <?php echo $e_err; ?>></span>

                <input type="text" placeholder="Contect Number" name="c1">
                <span class="error"  name="c_err" <?php echo $c_err; ?>></span>
                
                <button type="Submit" class="res_btn" name="reg">REGISTER</button>
            </form>
            
        </div>
       
    </div>
    <?php
   
        if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']==true)
        {
            echo "<h1>welcome to this website</h1>";
          //  echo "<h1>welcome to this website- $_SESSION[u1]</h1>";
        }
    ?>


    <script>
         function popup(pop_name)
         {
           get_popup=document.getElementById(pop_name);

           if(get_popup.style.display=="flex")
           {
                get_popup.style.display="none";
           }
           else{
                 get_popup.style.display="flex";
           }
         }

    </script>
   
   <img src="img4.png" alt="nature" class="background-image">
</body>
</html>

 <!-- <?php
    session_start();

    $u1 = $p1 = "";
    $u_err = $p_err = "";
    $valid = true;
    if (isset($_COOKIE['username'])) {
        $u1 = $_COOKIE['username'];
    }
    if (isset($_COOKIE['password'])) {
        $p1 = $_COOKIE['password'];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (empty($_POST["u1"])) {
            $u_err = "Please Enter Username";
            $valid = false;
        } else {
            $u1 = $_POST["u1"];
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $u1)) {
                $u_err = "Only Contain Letters, Numbers & Underscores";
                $valid = false;
            }
        }

        if (empty($_POST["p1"])) {
            $p_err = "Please Enter Password";
            $valid = false;
        } else {
            $p1 = $_POST["p1"];
            if (!preg_match('/^[a-zA-Z][a-zA-Z0-9!@#$%^&*-+]{7,}$/', $p1)) {
                $p_err = "At Least 8 Characters & Start With a Letter";
                $valid = false;
            }
        }
        if ($valid) {
            include("conn.php");
    
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }
    
            $u1=$_POST['u1'];
            $p1=$_POST['p1'];
    
            $query = "SELECT * FROM `reg` WHERE `u1` = '$u1'"; 
            $result = mysqli_query($con, $query);
    
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
    
                if ($row['p1'] === $p1) {
                    $_SESSION['Login_success'] = "Successfully Login";
                    
                 
                    if (isset($_POST["rem"])) {
                        setcookie("username", $u1); 
                    } else {
                        setcookie("username", "");
                    }
    
                    header("Location: page1.php");
                  
                } else {
                    $p_err = "Invalid Password";
                }
            } else {
                $u_err = "Invalid Username";
            }
            
            // Close connection
            mysqli_close($con);
        }
            
        
    }

    ?> -->