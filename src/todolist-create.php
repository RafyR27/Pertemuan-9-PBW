<?php 
    require '../config/koneksi.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $user_id = 1;

        $title = $_POST['title'];
        $description = $_POST['description'];
        $deadline = $_POST['deadline'];
        $priority = $_POST['priority'];

        $query = "INSERT INTO todolists (title, user_id, description, priority, deadline) VALUES (? , ? , ? , ?, ?)";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "sisss", $title, $user_id, $description, $priority, $deadline);

        if(mysqli_stmt_execute($stmt)){
            header("location: ../index.php?success=created");
            exit;
        } else {
            die("Error: " . mysqli_error($conn));
        }
    }
    
    
?>