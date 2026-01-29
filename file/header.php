<?php
    $host="localhost";
    $username="root";
    $password="";
    $dbname ="shopping";
    
    $conn = mysqli_connect($host , $username , $password , $dbname);
    if(isset($conn)){
        echo "اتصال ناجخ بقاعذة البيانات";
    }else{
        echo"لم يتم الاتصال بقاعذة البيانات";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- begin header -->
    <header>
        <div class="logo">
            <h1>Shopping</h1>
            <img src="img/shopping5.jpg" alt="logo">
        </div>

        <div class="search">
            <div class="search_bar">
                <form action="search.php" method="get">
                    <input type="text" class="search_input" placeholder="ادخل كلمة البحث" name="search">
                    <button class="button_search" name="btn_search"> بحث</button>
                </form>

            </div>
        </div>
    </header>
    <!-- end header -->

    <!-- begin social -->
    <nav>
        <div class="social">
            <ul>
                <li><a href="https://www.facebook.com/profile.php?id=100012637594885" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
                <li><a href="https://www.whatsapp.com/?lang=fr" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
                <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="https://www.youtube.com/" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
            </ul>
        </div>
    <!-- end social -->
    <!-- begin section -->
    <div class="section">
        <ul>
            <li><a href="index.php" >الرئيسية</a></li>
             
                <?php
                    $query="SELECT * FROM section ";
                    $result= mysqli_query($conn,$query);
                    while($row=mysqli_fetch_assoc($result)){
                        ?>
                    
                    <li><a href="section.php?section=<?php echo $row['Sectionname']; ?>">
                        <?php echo $row['Sectionname'];?>
                    </a></li>
                <?php
                }
                ?>
        </ul>
    </div>
    
    </nav>
    <div class="last-post">
        <h4>مضاف حديثا</h4>
        <ul>
        <?php
            $query="SELECT * FROM product ORDER BY ID DESC  LIMIT 2";
            $result=mysqli_query($conn,$query);
            while($row=mysqli_fetch_assoc($result)){    
        ?>
            <li><a href="details.php?id=<?php echo $row['id']; ?>">
                    <span class="span-img">
                        <img src="uploads/img//<?php echo $row['Proimg']; ?>" alt="img">
                    </span>
                </a>
            </li>
            <?php
                }
            ?>
        </ul>

        <!-- begin cart -->
            <div class="cart">
                <ul>
                    <?php 
                        $select_icon="SELECT * FROM cart WHERE user_id='$user_id'";
                        $result=mysqli_query($conn,$select_icon);
                        if($result){
                            $row_count= mysqli_num_rows($result);
                        }else{
                            $row_count= 0;
                        }
                    ?>
                    <li><a href="user/logout.php"><i class="fa-solid fa-user"></i></a></li>
                    <li class="cart-icon"><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
                        <span class="cart-count"><?php echo $row_count ?></span>
                    </li>
                </ul>

            </div>

        <!-- end cart -->
    </div> <!-- end section -->
