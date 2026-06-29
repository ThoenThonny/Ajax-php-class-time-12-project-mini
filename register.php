<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Form</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            
            height: 100vh;
        }
        .register-box {
            max-width: 400px;
            margin: auto;
            margin-top: 80px;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2 class="text-center mb-4">Register</h2>

    <form>
        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input id="name" type="text" class="form-control" placeholder="Enter your name" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input id="email" type="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input id="password" type="password" class="form-control" placeholder="Enter password" required>
        </div>

        <!-- Button -->
        <button id="btn-register" type="button" class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">
        Already have an account? <a href="./login.php">Login</a>
    </p>
</div>

</body>
</html>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function(){
        $("#btn-register").click(function(){
            let Name = $("#name").val();
            let Email = $("#email").val();
            let Password = $('#password').val();

            $.ajax({
                url:'./auth.php',
                method:'POST',
                dataType: 'json',
                data:{
                    action : 'register',
                    name:Name,
                    email: Email,
                    password: Password
                },
                success: function(res){
                    if(res.status === 'success'){
                        alert(res.message)
                        window.location.href = './login.php';
                    }
                },
                error: function(err){
                    console.log(err);
                }
            })
        })
    })
</script>