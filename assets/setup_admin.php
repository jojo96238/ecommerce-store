  <meta charset="UTF-8">
    <title>Create Admin Account</title>
</head>
<body>

<h1>Create Your Store Administrator</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password (at least 8 characters):</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <button type="submit">Create Admin Account</button>
</form>

</body>
</html>