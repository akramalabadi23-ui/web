<?php
session_start();
$pagek3 = basename($_SERVER['PHP_SELF']);
include("inc/settings.php");
?>
<!DOCTYPE html>
<html dir="rtl">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Rare Scripts</title>
    <link rel="icon" href="images/logo.png" />
    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Main Templete Css File -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/aos.css">
</head>

<body>
    <!-- Start loader -->
    <div class="loader_bg">
        <div class="loader"></div>
    </div>
    <!-- End loader -->
    <!-- start button to move up page  -->
    <span class="up-btn-div">
        <a class="up-btn active"><i class="fa-solid fa-arrow-up"></i></a>
    </span>
    <!-- end button to move up page  -->
    <!-- start discordapp-btn  -->
    <a href="https://discord.gg/KdjArdWFYj" target="_blank">
        <span class="discord-btn">
            <i class="fa-brands fa-discord"></i>
        </span>
    </a>
    <!-- end discordapp-btn  -->

    <!-- Start Nav -->
    <nav id="mainNav">
        <div class="container">
            <div class="logoname">
                <a href="index.php"><img src="images/logo.png" alt="website_logo" class="logo"></a>
                <span style="margin-right: 2px;">Rare Scripts</span>
            </div>
            <div id="menu">
                <a href="index.php" class="<?php if($pagek3 == 'index.php'){ echo ' active"';}?>">الرئيسيه</a>
                <?php 
if(isset($_SESSION["username"])){
include("inc/config.php");
$Query1 = $k3con->prepare( "SELECT id,username,credits FROM accounts WHERE username=?" );
$Query1->bind_param('s', $_SESSION['username']);
$Query1->execute();
$Query1Result = $Query1->get_result();
if ($Query1Result->num_rows > 0) {
$row = $Query1Result->fetch_assoc();
$id = $row["id"];
$username = $row["username"];
$credits = $row["credits"];
}
    ?>
                <a href="characters.php" class="<?php if($pagek3 == 'characters.php'){ echo ' active"';}?>">الشخصيات</a>
                <a href="apply.php" class="<?php if($pagek3 == 'apply.php'){ echo ' active"';}?>">التقديمات
                    <a class="loginbtn">
                        <pre> <?php echo $credits ?> <i class="fa-solid fa-coins"></i></pre>
                    </a>
                    <a href="logout.php" class="loginbtn"> تسجيل الخروج </a>
                    <?php }else{ ?>
                    <a href="login.php" class="loginbtn <?php if($pagek3 == 'login.php'){ echo ' active"';}?>"> تسجيل
                        دخول</a>
                    <?php } ?>

            </div>
            <!-- mobile icon -->
            <div id="menuIcon">
                <div class="up"></div>
                <div class="middle"></div>
                <div class="bottom"></div>
            </div>
        </div>
    </nav>
    <section id="navPhone">
        <div id="menu">
            <a href="index.php" class="<?php if($pagek3 == 'index.php'){ echo ' active"';}?>">الرئيسيه</a>
            <?php 
if(isset($_SESSION["username"])){
    ?>
            <a href="apply.php" class="<?php if($pagek3 == 'apply.php'){ echo ' active"';}?>">التقديمات</a>
            <a href="characters.php" class="<?php if($pagek3 == 'characters.php'){ echo ' active"';}?>">الشخصيات</a>
            <a class="loginbtn">
                <pre> <?php echo $credits ?> <i class="fa-solid fa-coins"></i></pre>
            </a>
            <a href="logout.php" class="loginbtn"> تسجيل الخروج </a>
            <?php }else{ ?>
            <a href="login.php" class="loginbtn <?php if($pagek3 == 'login.php'){ echo ' active"';}?>"> تسجيل دخول </a>
            <?php } ?>
        </div>
        <div class="icons">
            <div class="row">
                <a href="#" target="blank"> <i class="fa-brands fa-discord"></i> </a>
            </div>
        </div>
    </section>
    <!-- End Nav -->