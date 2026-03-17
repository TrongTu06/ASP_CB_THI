<?php
include "myfunct.php";
$maSV = $_GET['masv'];
delSinhVien($maSV);
header("Location: listsv.php");
  
