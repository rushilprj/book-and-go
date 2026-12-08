<?php
$servername= "localhost";
$username= "root";
$password= "";
$database="tms";


$conn =mysqli_connect ($servername,$username,$password,$database);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
 }
 else{
     echo "connection is successful"."<br>";
 }

if(isset($_POST['submit'])){
    $myname=$_POST['myname'];
    $email=$_POST['email'];
    $number=$_POST['number'];
    $subject=$_POST['subject'];
    $message=$_POST['message'];
   
      $request=" insert into tblcontacts(myname,email,number,subject,message) values ('$myname','$email', '$number','$subject','$message')";

    $result=mysqli_query($conn, $request);
    header('location:contact.php');
}
else{
       echo "something went wrong try again";
}



?>
