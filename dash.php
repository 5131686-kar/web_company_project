<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "con_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit'])){

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $resume = trim($_POST['resume']);

    if(empty($name) || empty($email) || empty($resume)){
        echo "<script>
                alert('Please fill all details!');
                window.history.back();
              </script>";
    }
    else{

        // Insert application safely using prepared statement
        $stmt = $conn->prepare("INSERT INTO job_applications (name, email, resume_link) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $resume);

        if($stmt->execute()){

            echo "<script>
                    alert('Application Submitted Successfully!');
                    window.location.href='dashboard.php';
                  </script>";
            exit();

        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

mysqli_close($conn);
?>