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



if(isset($_POST['booksend'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $number=$_POST['number'];
    $adress=$_POST['adress'];
    $fromdate=$_POST['fromdate'];
    $todate=$_POST['todate'];
    $destination=$_POST['destination'];
    $members=$_POST['members'];
    $package=$_POST['package'];
    $comment=$_POST['cmment'];

   
      $request=" insert into tblbooking(name, email,number,adress,fromdate,todate,destination,members,package,comment) values ('$name','$email', '$number','$adress','$fromdate','$todate','$destination','$members','$package','$comment')";
      $add="insert into tblusers(FullName,MobileNumber,EmailId) values ('$name','$number','$email')";
    if (mysqli_query($conn,  $request )){
    header('location:payment.php');
}
else{
       echo "something went wrong try again";
}
}
mysqli_query($conn);

?>