<?php
    $host="localhost";
    $username="root";
    $password="";
    $dbname ="shopping";
    
    @$conn = mysqli_connect($host , $username , $password , $dbname);
    if(isset($conn)){
        echo "اتصال ناجخ بقاعذة البيانات";
    }else{
        echo"لم يتم الاتصال بقاعذة البيانات";
    }

?>