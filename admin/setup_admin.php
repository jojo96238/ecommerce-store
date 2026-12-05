
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 8) {
        $message = "Please enter a username and a password of at least 8 characters.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO admins (username, password) VALUES (?, ?)"
        );

        if (!$stmt) {
            $message = "Database error: " . $conn->error;
        } else {

            $stmt->bind_param("ss", $username, $hashedPassword);

            if ($stmt->execute()) {
                $message = "SUCCESS! Admin account created.";
            } else {
                $message = "ERROR: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin Account</title>
</head>
<body>

<h1>Create Store Administrator</h1>

<h3><?php echo htmlspecialchars($message); ?></h3>

<form method="POST" action="setup_admin.php">

    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password (minimum 8 characters):</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <button type="submit">Create Admin Account</button>

</form>

</body>
</html>
