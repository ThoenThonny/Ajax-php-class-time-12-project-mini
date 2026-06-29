<?php
    session_start();
    if(time()> $_SESSION['EXPIRE_TIME']){
        session_unset();
        session_destroy();
        header('location: login.php');
    }
    if(!$_SESSION['LOGGEG_IN']){
         header('location: login.php');
    }
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>


<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        display: flex;
        width: 100%;
        height: auto;
        overflow-x: hidden;
    }
     

    /* Sidebar */
    .sidebar {
        width: 250px;
        height: 100vh;
        background: #1e293b;
        color: white;
        position: fixed;
        padding-top: 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
    }

    .menu {
        list-style: none;
        padding: 0;
    }

    .menu li {
        padding: 10px 20px;
    }

    .menu li a {
        color: white;
        text-decoration: none;
        display: block;
        transition: 0.3s;
        padding: 10px;
    }

    .menu li a:hover {
        background: #334155;
        border-radius: 5px;
        padding: 10px;
    }

    .menu button {
        width: 100%;
    }

    /* Content */
    .contain {
        margin-left: 250px;
        padding: 20px;
        width: 100%;
       
        min-height: 100vh;
    }
</style>


</head>

<body>


<!-- Sidebar -->
<div class="sidebar">
    <h2>My Panel</h2>
    <ul class="menu">
        <li><a href="#" data-page="./pages/dashboard.php">Dashboard</a></li>
        <li><a href="#" data-page="./pages/add_course.php">Add Course</a></li>
        <li><a href="#" data-page="./pages/view_all.php">View All Course</a></li>
        <li><button class="btn btn-danger mt-3" id="btn-logout">Logout</button></li>
    </ul>
</div>

<!-- Content -->
<div class="contain" id="content">
   <?php include './pages/dashboard.php'?>
</div>r

</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function(){
        $(".menu a").click(function(e){
            e.preventDefault();
            let runpage = $(this).data("page");
            $.ajax({
                url:runpage,
                method: 'GET',
                success:function(res){
                    $("#content").html(res);
                },
                error:function(err){
                    console.log(err);
                }
            })
        })

        $("#btn-logout").click(function(e){
            e.preventDefault();
            $.ajax({
                url: './auth.php',
                method:'POST',
                dataType:'json',
                data:{
                    action:'logout'
                },
                success:function(res){
                    if(res.status === 'success'){
                        window.location.href='./login.php';
                    }
                },
                error:function(err){
                    console.log(err);
                }
            })
        })
    })
</script>