<?php
    session_set_cookie_params(604800); // 7day
    session_start();
    include('./db.php');

    $action = $_POST['action']?? '';
    // check user expire session
    if(isset($_SESSION['LOGGEG_IN'])){
        if(time()> $_SESSION['EXPIRE_TIME']){
            session_unset();
            session_destroy();
            echo json_encode(
                [
                    'message'=>'Your Login is Expiretime'
                ]
            );
        }
        else{
        $_SESSION['EXPIRE_TIME'] = time() + 604800;
    }
    }

    // register
    if($action === 'register'){
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "INSERT INTO `users`(`user_name`, `user_email`, `user_password`) VALUES ('$name','$email','$password')";
        $conn->query($sql);

        echo json_encode([
            'status' => 'success',
            'message' => 'Register successfuly'
        ]);
    }

    // login

    if($action=== 'login'){
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "SELECT * FROM `users` WHERE user_email= '$email' ";
        $result = $conn->query($sql);
        $user = mysqli_fetch_assoc($result);

        if($user && $user['user_password'] === $password){
            $_SESSION['LOGGEG_IN'] = true;
             $_SESSION['EXPIRE_TIME'] = time() + 604800;
            echo json_encode([
                'status' => 'success',
                'message' => 'Login successfuly'
            ]);
        }else{
             echo json_encode([
                'status' => 'error',
                'message' => 'login faild'
            ]);
        }
    }

    // logout

    if($action === 'logout'){
        session_unset();
        session_destroy();

        echo json_encode([
            'status' => 'success'
        ]);
    }

?>