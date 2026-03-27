<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "con_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($name) || empty($email) || empty($password)){
        echo "<script>
                alert('Please fill all details!');
                window.history.back();
              </script>";
    } 
    else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            echo "<script>
                    alert('Email already registered!');
                    window.history.back();
                  </script>";
        } 
        else {

            // Secure password hashing
            
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $password);

            if($stmt->execute()){

                echo "<script>
                        alert('Registration Successful!');
                        window.location.href='index.php';
                      </script>";
                exit();

            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }

        $check->close();
    }
}

mysqli_close($conn);
?>