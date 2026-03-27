<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "con_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if(empty($name) || empty($email) || empty($phone) || empty($message)){
        echo "<script>
                alert('Please fill all details!');
                window.history.back();
              </script>";
    } 
    else {

        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $message);

        if($stmt->execute()){

            echo "<script>
                    alert('Message Sent Successfully!');
                    window.location.href='index.php';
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