<?php
    include('file/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <main>
        <?php
            @$section = $_GET['section'];
            @$query="SELECT * FROM product WHERE prosection = '$section' ORDER BY id DESC ";
            @$result= mysqli_query($conn, $query);
            if(mysqli_num_rows($result) > 0){
                while($row=mysqli_fetch_assoc($result)){
                    ?>

                    <div class="product">
            <div class="product_img"><a href="details.php?id=<?php echo $row['id'] ?>">
                <img src="uploads/img//<?php echo $row['Proimg']; ?>" >
                <span class="unvaillable"><?php echo $row['prounv'];?> </span>
                <a href=""></a>
            </div> 

            <div class="product_section">
                <a href="details.php?id=<?php echo $row['id'] ?>"><?php echo $row['prosection']; ?></a>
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
                <button class="qty_count_mins">-</button>
                <input type="number" id="quantity" name="" value="1" min="0" max="7">
                <button class="qty_count_add">+</button>
            </div><br>

            <div class="sabmit">
                <a href="">
                    <button class="addto_cart" type="submit" name="">
                        <i class="fa-solid fa-cart-shopping"> &nbsp; &nbsp;</i> اضف الى السلة
                    </button>
                </a>
            </div>
        </div>
            <?php        
                }
            }else{
                echo'<div class="notification">المنتج الذي تبحث عنه غير متوفر حاليا</div>';
            }
        ?>
    </main>
</body>
</html>