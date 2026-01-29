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

<?php
@$add = $_POST['add'];
if (isset($_POST['add'])) {
    @$ID = $_POST['id'];
    @$productname = $_POST['h_name'];
    @$productprice = $_POST['h_price'];
    @$productimg = $_POST['h_img'];
    @$productquantity = $_POST['quantity'];
    @$product_id = $_POST['product_id'];

    // التحقق من اذا كان المنتج موجود في قاعدة البيانات ام لا
    @$add_cart = "SELECT * FROM cart WHERE name='$productname' AND user_id='$user_id'";
    @$result = mysqli_query($conn, $add_cart);

    if (mysqli_num_rows($result) > 0) {
        echo '<script> alert("المنتج مضاف مسبقا لم تتم الاضافة")</script>';
    } else {
        // اضافة المنتج الى السلة اذا لم تتم اضافته مسبقا
        if ($user_id > 0) {
            @$insert_cart = "INSERT INTO cart (product_id,name,price,img,quantity,user_id) VALUES('$product_id','$productname'
            ,'$productprice','$productimg','$productquantity','$user_id')";


            if (mysqli_query($conn, $insert_cart) === TRUE) {
                echo '<script> alert("تمت اضافة المنتج الى السلة بنجاح ")</script>';
            } else {
                echo '<script> alert("لم تمت اضافة المنتج الى السلة حدث خطا ما ")</script>';
            }
        }
    }
}

//start delete 
@$delete_c = $_POST['delete_c'];
if (isset($_POST['delete_c'])) {
    $ID = $_POST['id'];
    if ($ID > 0) {
        $query = "DELETE FROM cart WHERE id='$ID' AND user_id='$user_id'";
        $delete = mysqli_query($conn, $query);
        if ($delete) {
            echo '<script> alert("تم الحذف بنجاح")</script>';
        } else {
            echo '<script> alert("لم يتم الحذف")</script>';
        }
    }
}

//start update
if (isset($_POST['update_quantity'])) {
    @$product_id = $_POST['product_id'];
    @$new_quantity = $_POST['quantity'];
    @$user_id = $_POST['user_id'];
    @$update_q = "UPDATE cart SET quantity = '$new_quantity' WHERE id='$product_id' AND user_id= '$user_id'";
    if (mysqli_query($conn, $update_q)) {
        echo '<script> alert("تم تحديث الكمية بنجاح") </script>';
    } else {
        echo '<script> alert("لم يتم تحديث الكمية هناك خطا ما") </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة التسوق</title>
</head>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    h3 {
        font-family: Arial, sans-serif;
        color: black;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #fff;
        color: #333;
    }

    .cart_container {
        width: 80%;
        margin: 50 auto;
        background-color: #fff;
        padding: 20px;
        box-shadow: rgba(0, 0, 0, 0.2);
        /* direction: rtl; */
    }

    .cont_head {
        direction: rtl;
        padding: 5px;
        width: 100%;
        height: 100px;
        background-color: rgba(168, 168, 236);
    }

    .cont_head img {
        width: 70px;
        height: 70px;
        float: left;
        border-radius: 20px;
        background-color: #fff;
    }

    .cont_head h1 {
        float: left;
        margin: 20px;
    }

    .cart_table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .cart_table th,
    td {
        padding: 15px;
        text-align: center;
        border: 1px solid #ddd;
    }

    .cart_table th {
        background-color: #d3d8e4;
    }

    .cart_table img {
        width: 70px;
        height: 70px;

    }

    .cart_table td input {
        width: 50px;
        padding: 5px;
        text-align: center;
    }

    .remove {
        direction: ltr;
        background-color: #0a79a5;
        color: white;
        border: none;
        padding: 10px 10px;
        cursor: pointer;
    }

    .remove:hover {
        background-color: #0c7feb;
    }

    .cart_total h6 {
        color: black;
        font-size: large;
    }

    .cart_total button {
        margin-top: 10px;
        padding: 10px 30px;
        transition: transform 0.3s ease;
    }

    .cart_total button a {
        text-decoration: none;
        color: #fff;
    }

    .cart_total button:hover {
        transform: scale(1.07);
        background-color: #0c7feb;
    }

    .cart_total {
        direction: rtl;
    }
</style>

<body>
    <div class="cart_container">
        <div class="cont_head">
            <img src="img/cart.png" alt="">
            <h1>nacer.gherzala</h1>
        </div>

        <!-- start table -->
        <table class="cart_table">
            <tr>
                <th>صورة المنتج</th>
                <th>رقم المنتج</th>
                <th>اسم المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الاجمالي</th>
                <th>حذف</th>
                <th>تعديل</th>
            </tr>

            <?php
            @$query = "SELECT * FROM cart WHERE user_id='$user_id'";
            @$result = mysqli_query($conn, $query);
            $total = 0;

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {


            ?>

                    <tr>
                        <td><img src="uploads/img//<?php echo $row['img']; ?>" alt=""></td>
                        <td>
                            <h3><?php echo $row['product_id']; ?></h3>
                        </td>
                        <td>
                            <h3> <?php echo $row['name']; ?></h3>
                        </td>
                        <td><input value="<?php echo $row['quantity']; ?>"></td>
                        <td>
                            <h3><?php echo $row['price']; ?>$</h3>
                        </td>
                        <td>
                            <h3><?php echo number_format($row['quantity'] * $row['price'], 2); ?>$</h3>
                        </td>
                        <!--start delete-->
                        <td>
                            <form action="cart.php" method="post">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button class="remove" type="submit" name="delete_c"><i class="fa-solid fa-trash"></i> حذف</button>
                            </form>
                        </td>
                        <!--start update-->
                        <td>
                            <form action="cart.php" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $row['id'] ?>;">
                                <input type="number" name="quantity" value="<?php echo $row['quantity'] ?>;" "required">
                                <button class="remove" type="submit" name="update_quantity"><i class="fa-solid fa-pen-to-square"></i> تعديل</button>
                            </form>
                        </td>

                <?php
                    $total += $row['quantity'] * $row['price'];
                }
            }
                ?>

                    </tr>
        </table>
        <!-- end table -->

        <div class="cart_total">
            <h6><?php echo number_format($total, 2); ?>$ <span id="total">المجموع</span></h6>
            <button type="submit" class="remove"><a href="login.php">
                    <h2>اتمام الطلب</h2>
                </a></button>
        </div>
    </div>
</body>

</html>