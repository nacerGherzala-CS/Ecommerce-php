<?php
    session_start();
    // الاتصال بقاعدة البيانات
    include('../include/connected.php');

    // التحقق اذا كان هناك مستخدم موجود
    if (isset($_SESSION['user_id'])) {
        // حذف كل السيشن التي تم خفظها في المتصفح
        session_unset();
        // تحطيم و تدمير و انهاء الجلسة
        session_destroy();
        echo '<script> alert("تم تسجيل الخروج"); window.location.href="login.php"; </script>';
    }else {
        echo '<script> alert(" لم تقم بتسجيل الدخول بعد "); window.location.href="login.php"; </script>';
    }




?>