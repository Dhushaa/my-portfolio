<?php
// Database config
$host = "localhost";
$username = "root";
$password = "";  // default for XAMPP
$database = "portfolio_db";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $message = $_POST["message"];

  // Sanitize input
  $email = htmlspecialchars($email);
  $message = htmlspecialchars($message);

  // Insert into DB
  $stmt = $conn->prepare("INSERT INTO contact_messages (email, message) VALUES (?, ?)");
  $stmt->bind_param("ss", $email, $message);

  if ($stmt->execute()) {
    echo "<script>
      alert('Message sent successfully!');
      window.location.href = 'index.html';
    </script>";
  } else {
    echo "<script>
      alert('Failed to send message. Please try again.');
      window.location.href = 'index.html';
    </script>";
  }

  $stmt->close();
  $conn->close();
}
?>
