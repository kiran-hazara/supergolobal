<?php
session_start();

if (isset($_SESSION['LoggedIn']) == true) {

    if ($_SESSION['LoggedIn'] == "YES") {
        header("Location: profile.php");
        exit;
    }
}



$nameOriginal = "great@gmail.com";
$passwordOriginal = "123456";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if(empty($_POST['username']) == true){
        $_SESSION['username_err'] = "username is required";
        header("Location: login_form.php");
        exit;
    }
    

    $email = $_POST['email'];
    $pwd   = $_POST['pwd'];
    $user = $_POST['username'];

    if ($email  == $nameOriginal && $pwd == $passwordOriginal) {
        $_SESSION["LoggedIn"] = "YES";
        $_SESSION['username']     =$user;
        


        header("Location: profile.php");
        exit;
    } else {
        $_SESSION["login_error"] = "email or password is wrong";

        header("Location: login_form.php");
        exit;
    }
} else {

    $_SESSION["LoggedIn"] = "NO";

    header("Location: login_form.php");
    exit;
}
?>
