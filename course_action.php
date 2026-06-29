<?php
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

    if($action === 'add'){
        $name = $_POST['name']?? '';
        $description = $_POST['description']?? '';
        $type = $_POST['type']?? '';
        $terms = $_POST['terms']?? '';
        $course_time = $_POST['course_time']?? '';
        $price = $_POST['price']?? 0;

        $image_name = $_FILES['image']['name'] ?? '';
        $image_tmp  = $_FILES['image']['tmp_name'] ?? '';
        $folder = './upload/'. $image_name;
        move_uploaded_file($image_tmp,$folder);

        $sql = "INSERT INTO `course_tbl`( `name`, `desriptoin`, `type`, `terms`, `coures_time`, `price`, `image`) VALUES
         ('$name','$description','$type','$terms','$course_time',$price,'$image_name')";

        $result = $conn->query($sql);

        if($result){
            echo json_encode([
                'status'=>'success',
                'message'=>'Add Course Successfuly'
            ]);
        }
    }

    if($action==='view'){
        $sql = "SELECT * FROM `course_tbl`";
        $result = $conn->query($sql);
        $data = [];
        while($row = mysqli_fetch_assoc($result)){
            $data[] = [
                    'id'=>$row['id'],
                    'name'=>$row['name'],
                    'description'=>$row['desriptoin'],
                    'type'=>$row['type'],
                    'terms'=>$row['terms'],
                    'time'=>$row['coures_time'],
                    'price'=>$row['price'],
                    'image'=>$row['image']
            ];
        }
        if($data){
            echo json_encode([
                'status'=>'success',
                'data'=>$data
            ]);
        }
    }

    if($action === 'update'){
        $id = $_POST['id']?? '';
        $name = $_POST['name']?? '';
        $description = $_POST['description']?? '';
        $type = $_POST['type']?? '';
        $terms = $_POST['terms']?? '';
        $course_time = $_POST['course_time']?? '';
        $price = $_POST['price']?? 0;

        if(!empty($_FILES['image']['name'])){
            $old_data = "SELECT * FROM `course_tbl` WHERE id = $id";
            $run_sql = $conn->query($old_data);
            $row = mysqli_fetch_assoc($run_sql);
            $old_image = "./upload/". $row['image'];
            if(file_exists($old_image)){
                unlink($old_image);
            }
            
            $image_name = $_FILES['image']['name'] ?? '';
            $image_tmp  = $_FILES['image']['tmp_name'] ?? '';
            $folder = './upload/'. $image_name;
            move_uploaded_file($image_tmp,$folder);

            $sql = "UPDATE `course_tbl` SET
             `name`='$name',
             `desriptoin`='$description',
             `type`='$type',
             `terms`='$terms',
             `coures_time`='$course_time',
             `price`=$price,
             `image`='$image_name' WHERE id = $id";
        }else{
            $sql = "UPDATE `course_tbl` SET
             `name`='$name',
             `desriptoin`='$description',
             `type`='$type',
             `terms`='$terms',
             `coures_time`='$course_time',
             `price`=$price WHERE id = $id";
        }

        $result = $conn->query($sql);
        if($result){
            echo json_encode([
                'status'=>'success',
                'message'=>'Update Course Successfuly'
            ]);
        }
    }


    if($action === 'delete'){
         $id = $_POST['id']?? '';
         $old_data = "SELECT * FROM `course_tbl` WHERE id = $id";
            $run_sql = $conn->query($old_data);
            $row = mysqli_fetch_assoc($run_sql);
            $old_image = "./upload/". $row['image'];
            if(file_exists($old_image)){
                unlink($old_image);
            }

        $sql = "DELETE FROM `course_tbl` WHERE id=$id";
        $result = $conn->query($sql);
        if($result){
            echo json_encode([
                'status'=>'success',
                'message'=>'Delete Course Successfuly'
            ]);
        }
    }
?>