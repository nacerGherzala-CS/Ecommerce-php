<?php
session_start();
include('../include/connected.php');

//التحقق من تسجيل الدخول للمستخدم

if(isset($_SESSION['user_id'])){
    echo '<script> alert("انت مسجل في المتجر بالفعل"); 
            window.location.href="index.php";
          </script>';
}

//post تخزين القيم المدخلة في المتغيرات عن طريق ال

if ($_SERVER['REQUEST_METHOD']== "POST") {
    $username =$_POST['username'];
    $password =$_POST['password'];


    // انشاء استعلام للتحقق من وجود مستخدم قام بالتسجيل في المتجر ام لا

$user_query= "SELECT * FROM users WHERE username='$username' AND password='$password' ";
$result = mysqli_query($conn,$user_query);

if (mysqli_num_rows($result) > 0) {
    // استرجاع بيانات المستخدم

    $user_data = mysqli_fetch_assoc($result);

    // المستخدم في الجلسة id  تخزين 
    $_SESSION['user_id'] = $user_data['id'];
    echo '<script> alert("تم تسجيل الدخول بنجاح"); 
            window.location.href="../index.php";
          </script>';
}else {
    echo '<script> alert("  اسم المستخدم او الرمز السري غير صحيح  "); </script>';
}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>تسجيل مستخدم</title>
</head>

<body>
    <div class="user-container">
        <h2> تسجيل الدخول </h2>
        <form action="login.php" method="post">
            <div class="input-singup">
                <input type="text" name="username" placeholder="ادخل اسم المستخدم" required>
            </div>
            
            <div class="input-singup">
                <input type="password" name="password" placeholder="ادخل الرقم السري" required>
            </div>

            <button type="submit" class="btn">تسجيل الان</button>
        </form>

        <div class="footer">
            <p>ليس لديك حساب بالفعل ؟ <a href="singup.php">تسجيل مستخدم جديد</a></p>
        </div>
    </div>
</body>

</html>