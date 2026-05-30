<?php

$Name=$_POST['Name'];
$Photo=$_FILES['photo']['name'];
$q="INSERT INTO `photo_tbl`(`Name`, `Photo`) VALUES ('$Name','$Photo')";
move_uploaded_file($_FILES['photo']['tmp_name'],"imageUpload/$Photo");
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
echo "Photo uploaded"

?>