<?php
    include('../include/connected.php')
?>

<?php
    @$proname =  $_POST['proname'];
    @$proprice = $_POST['proprice'];
    @$prosection = $_POST['prosection'];
    @$prodescription = $_POST['prodescription'];
    @$prosize = $_POST['prosize'];
    @$prounv = $_POST['prounv'];
    @$proadd = $_POST['proadd'];

    //img start 
    @$imageName = $_FILES['Proimg']['name'];
    @$imageTmp = $_FILES['Proimg']['tmp_name'];
    //img end 

    if(isset($proadd)){
        if(empty($proname) || empty($proprice) || empty($prosection) || empty($prodescription)
         || empty($prosize)   ){
            echo '<script> alert("الرجاء ملئ جميع الحقول");</script>';
        }else{
           $Proimg=rand(0,5000)."_".$imageName;
           move_uploaded_file($imageTmp,"../uploads/img//".$Proimg);
        
        $query="INSERT INTO product(proname,Proimg,proprice,prosection,prodescription,prosize,prounv)
        VALUES('$proname','$Proimg','$proprice','$prosection','$prodescription','$prosize','$prounv')";
        $result=mysqli_query($conn,$query);
        if(isset($result)){
            echo '<script> alert("تمت اضافة المنشور بنجاح");</script>';
        }else{
            echo '<script> alert("لم تمت اضافة المنشور ");</script>';
        }
    }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اضافة منتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <center>
        <main>
            <div class="form_product">
                <h1>اضافة منتج</h1>
                <form action="addprodut.php" method="post" enctype="multipart/form-data">
                    <label for="name">عنوان المنتج</label>
                    <input type="text" name="proname" id="name">

                    <label for="picture">صورة المنتج</label>
                    <input type="file" name="Proimg" id="picture">

                    <label for="price">سعر المنتج</label>
                    <input type="text" name="proprice" id="price">

                    <label for="description">تفاصيل المنتج</label>
                    <input type="text" name="prodescription" id="description">

                    <label for="size">الاحجام المتوفرة</label>
                    <input type="text" name="prosize" id="size">


                    <!-- start section -->
                    <div>  
                    <label for="form_control">الاقسام </label>
                    <select name="prosection" id="form_control">
                        <?php
                            $query="SELECT * FROM section";
                            $result=mysqli_query($conn,$query);
                            while($row=mysqli_fetch_assoc($result)){
                                echo '<option name="section">' .$row['Sectionname'].'</option>';
                            }

                        ?>

                        
                    </select>
                    </div><!-- end section --> <br>
                    <input class="button" type="submit" name="proadd" value="اضف المنتج الان">
                </form>
            </div>
        </main>
    </center>
</body>
</html>