<?php
// Database connection settings
$servername = "localhost"; // Usually localhost
$username = "root"; // XAMPP default user
$password = ""; // XAMPP default password is empty
$dbname = "electrozone"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values and secure them
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (full_name, email, message)
            VALUES ('$full_name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Your message has been sent successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f9f9f9; 
        }
        h2 {
            text-align: center; 
            font-size: 36px; 
            font-weight: bold; 
            color: #333; 
            margin-top: 30px;
        }
        form { 
            width: 400px; 
            margin: 40px auto; 
            padding: 20px; 
            background: white; 
            border-radius: 10px; 
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        input, textarea { 
            width: 100%; 
            padding: 12px; 
            font-size: 16px; 
            margin: 10px 0; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
            box-sizing: border-box;
        }
        button { 
            padding: 12px; 
            background: #007BFF; 
            color: white; 
            font-size: 18px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            width: 100%;
        }
        button:hover { 
            background: #0056b3; 
        }
    </style>
</head>
<body>

<h2>Contact Us</h2>
<form method="POST" action="">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
    <button type="submit">Send Message</button>
</form>

</body>
</html>