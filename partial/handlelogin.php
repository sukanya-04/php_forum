<?php
$showError="false";
if($_SERVER['REQUEST_METHOD']=="POST"){
    include 'dbconnect.php';
    $email=$_POST['loginemail'];
    $pass=$_POST['loginpass'];
    $sql="select * from users where user_email='$email'";
    $result=mysqli_query($conn,$sql);
     $numRows=mysqli_num_rows($result);
        if($numRows==1){
            $row=mysqli_fetch_assoc($result);
                if(password_verify($pass,$row['password'])){
                    session_start();
                    $_SESSION['loggedin']=true;
                    $_SESSION['sno']=$row['sno'];
                    $_SESSION['useremail']=$email;
                }
                header("Location:/forum/index.php");
        }
        else{
            header("Location:/forum/index.php");

        }
}

?>