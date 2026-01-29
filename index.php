<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo '<script> alert("يرجى تسجيل الدخول اولا لاضافة المنتج الى السلة");
                window.location.href="user/login.php";  
              </script>';
    }
    $user_id = $_SESSION['user_id'];
    if ($user_id <= 0) {
        echo '<script> alert(" مستخدم غير صحيح ");
                window.location.href="user/login.php";  
              </script>';
    }
?>

<?php

    include('file/header.php');

?>

<!-- begin product -->
<main>
    <?php
        @$query="SELECT * FROM product";
        @$result=mysqli_query($conn,$query);
        while(@$row=mysqli_fetch_assoc($result)){    
    ?>
        <div class="product">
            <div class="product_img"><a href="details.php?id=<?php echo $row['id'] ?>">
                <img src="uploads/img//<?php echo $row['Proimg']; ?>" >
                <span class="unvaillable"><?php echo $row['prounv'];?> </span>
                <a href=""></a>
            </div> 

            <div class="product_section">
                <a href="section.php?section=<?php echo $row['prosection'] ?>"><?php echo $row['prosection']; ?></a>
            </div>

            <div class="product_name">
                <a href="details.php?id=<?php echo $row['id'] ?>"> <?php echo $row['proname']; ?></a>
            </div>

            <div class="product_price">
                <a href="details.php?id=<?php echo $row['id'] ?>"><?php echo $row['proprice']; ?>$ &nbsp; السعر</a>
            </div>

            <div class="product_description">
                <a href="details.php?id=<?php echo $row['id'] ?>"><i class="fa-solid fa-eye"></i>لتفاصيل المنتج اظغط هنا</a>
            </div>

            <div class="qty_input">
                <form action="cart.php?action<?php echo $row['id']; ?>" method="post">
                <button class="qty_count_mins">-</button>
                <input type="number" id="quantity" name="quantity" value="1" min="0" max="7">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="h_name" value="<?php echo $row['proname']; ?>">
                <input type="hidden" name="h_price" value="<?php echo $row['proprice']; ?>">
                <input type="hidden" name="h_img" value="<?php echo $row['Proimg']; ?>">

                <button class="qty_count_add">+</button>
            </div><br>

            <div class="sabmit">
                <a href="">
                    <button class="addto_cart" type="submit" name="add" value="add_cart">
                        <i class="fa-solid fa-cart-shopping"> &nbsp; &nbsp;</i> اضف الى السلة
                    </button>
                </a>
            </div>

            </form>
        </div>

        
        <!-- ______________________ -->

        

    <?php
        }
    ?>
    </main><!-- end product --> <br>

<?php
    include('file/footer.php');
?>