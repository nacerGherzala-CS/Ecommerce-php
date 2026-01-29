<?php
    session_start();
    include('../include/connected.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php
        if(!isset($_SESSION['EMAIL '])){
            header('location : ../index.php');
        }else{

        ?>
        <?php
            @$Sectionname = $_POST['Sectionname'];
            @$secadd = $_POST['secadd'];
            @$id =$_GET['id'];
            if(isset($secadd)){
                if(empty($Sectionname)){
                    echo'<script> alert("الحقل فارغ الرحاء ملئ الحقل");</script>';
                }elseif($Sectionname < 50){
                    echo '<script> alert("اسم القسم طويل جدا");</script>';
                }else{
                    $query="INSERT INTO section (Sectionname)VALUES('$Sectionname')";
                    $result = mysqli_query($conn,$query);
                    echo '<script> alert("تمت اضافة القسم بنجاح ");</script>';
                }
            }
        ?>

        <?php
            if(isset($id)){
                $query="DELETE FROM section WHERE id='$id'";
                $delet= mysqli_query($conn,$query);
                if(isset($delet)){
                    echo'<script> alert("تم الحذف بنجاح"); </script>';
                }else{
                    echo '<script> alert("لم يتم حذف القسم"); </script>';
                }
            }
        ?>

<!-- sidebar start -->
    <div class="sidebar_container">
        <div class="sidebar">
            <h1>لوحة تحكم الادارة</h1>
            <ul>
                <li><a href="../index.php" target="_blank">الصفحة الرئيسية <i class="fa-solid fa-house"></i></a></li>
                <li><a href="product.php" target="_blank">صفحة المنتجات <i class="fa-solid fa-shirt"></i></a></li>
                <li><a href="addprodut.php" target="_blank">اضافة منتج <i class="fa-solid fa-folder-plus"></i></a></li>
                <li><a href="..index.php" target="_blank">معلومات الاعضاء <i class="fa-solid fa-users"></i></a></li>
                <li><a href="..index.php" target="_blank">طلبات الزبائن <i class="fa-solid fa-folder-open"></i></a></li>
                <li><a href="logout.php" target="_blank">تسجيل الخروج <i class="fa-solid fa-right-from-bracket"></i></a></li>
            </ul>
        </div>
        <!-- section start -->
            <div class="content_sec">
                <form action="adminpanel.php" method="post">
                    <label for="section">اضافة قسم جديد</label>
                    <input type="text" name="Sectionname" id="section">
                    <br>
                    <button class="add" type="submit" name="secadd">اضافة القسم</button>
                </form><br>
                <!-- table start -->
                 <table dir="rtl">
                    <tr>
                        <th>الرقم التسلسلي</th>
                        <th>اسم القسم</th>
                        <th>حذف القسم</th>
                    </tr>
                    <tr>
                        <?php
                        $query="SELECT * FROM section";
                        $result= mysqli_query($conn , $query);
                        while($row=mysqli_fetch_assoc($result)){
                            ?>
                        
                        
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['Sectionname'];?></td>
                        <td><a href="adminpanel.php?id=<?php echo $row['id']; ?>"><button type="submit" class="delet">حذف القسم</button></a></td>
                    </tr>
                    <?php
                        }
                    ?>
                 </table>
                <!-- table end -->
            </div>
        <!-- section end -->
    </div>
<!-- sidebar end -->









<?php
//close else
}
?>

</body>
</html>