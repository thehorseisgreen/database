<?php
  $host = 'localhost';
  $db = 'root';
  $pass = '';
  $dbname = 'IT67';

  $conn =new mysqli($host, $db, $pass, $dbname);
  mysqli_set_charset($conn, "utf8");

  if(!$conn){
    die("เชื่อมต่อไม่สำเร็จ" . mysql_connect_error());
  }
?>