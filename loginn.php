<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "con_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        echo "<script>
                alert('Please fill all details!');
                window.history.back();
              </script>";
    } 
    else {

        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $row = $result->fetch_assoc();

            if(password_verify($password, $row['password'])){

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];

                echo "<script>
                        alert('Login Successful!');
                        window.location.href='dashboard.php';
                      </script>";
                exit();

            } else {
                echo "<script>
                        alert('Invalid Password!');
                        window.history.back();
                      </script>";
            }

        } else {
            echo "<script>
                    alert('Email not registered!');
                    window.history.back();
                  </script>";
        }

        $stmt->close();
    }
}

mysqli_close($conn);
?>