<?php
    //بدء جلسة
    session_start();

    //حذف
    session_unset();

    //تدمير
    session_destroy();

    //اعادة التوجيه للمستخدم
    header('location:admin.php');

?>