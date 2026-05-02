<?php

    session_start();

    include '../database.php';

    if(isset($_POST["register"])) {

        if(!empty($_POST['username']) && !empty($_POST['password']) && $_POST['name']) {

            $username = $_POST["username"];
            $name = $_POST["name"];
            $password = $_POST["password"];

            $check_query = "SELECT * FROM login_info WHERE username = '$username'";
            $check_result = mysqli_query($conn, $check_query);

            if (mysqli_num_rows($check_result) > 0) {
                header("Location: index.html?error=4");
            }
            else {

                $_SESSION["username"] = $_POST["name"];

                $sql = "INSERT INTO login_info (name, username, password) VALUES ('$name', '$username', '$password')";
    
                mysqli_query($conn, $sql);
                
                $result = mysqli_query($conn, "SELECT * FROM login_info WHERE username = '$username'");
                $user = mysqli_fetch_assoc($result);
                $_SESSION["user_id"] = $user["id"];
    
                header("Location: app.php");
            }
        }
        else if(empty($_POST['username'])) {
            header("Location: index.html?error=2");
        }
        else if(empty($_POST['name'])) {
            header("Location: index.html?error=2");
        }
        else if(empty($_POST['password'])) {
            header("Location: index.html?error=3");
        }
    }
    else if(isset($_POST["login"])) {

        if(!empty($_POST['username']) && !empty($_POST['password']) && $_POST['name']) {

            $username = $_POST['username'];
            $password = $_POST['password'];

            $query = "SELECT * FROM login_info WHERE username = '$username' AND password = '$password'";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) == 1) {
                $_SESSION["username"] = $_POST["name"];

                $user = mysqli_fetch_assoc($result);
                $_SESSION["user_id"] = $user["id"];

                header("Location: app.php");
            } else {
                header("Location: index.html?error=1");
            }

        }
        else if(empty($_POST['username'])) {
            header("Location: index.html?error=2");
        }
        else if(empty($_POST['name'])) {
            header("Location: index.html?error=2");
        }
        else if(empty($_POST['password'])) {
            header("Location: index.html?error=3");
        }

    }
?>