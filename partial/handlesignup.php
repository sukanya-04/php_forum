<?php
    $showError="false";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        include 'dbconnect.php';
        $user_email=$_POST['email'];
        $pass=$_POST['signuppassword'];
        $cpass=$_POST['signupcpassword'];

        $sql="SELECT * FROM users WHERE user_email='$user_email' ";
        $result=mysqli_query($conn,$sql);
        $numRows=mysqli_num_rows($result);
        if($numRows>0){
            $showError="Email already Exsists";
        }
        else{
            if($pass==$cpass){
                $hash=password_hash($pass,PASSWORD_DEFAULT);
                $sql=" INSERT INTO `users` ( `user_email`, `password`, `timestamp`)
                 VALUES ( '$user_email', '$hash', current_timestamp())";
                $result=mysqli_query($conn,$sql);
                if($result){
                    $showAlert=true;
                    header("location: /forum/index.php?signupsuccess=true");
                    exit();
                }
            }
            else{
                $showError="Password doesnot match";

            }
        }
        //header("location: /forum/index.php?signupsuccess=false&error=$showError");

    }
?>