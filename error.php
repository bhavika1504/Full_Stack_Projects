<?php
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
} else {
    $message = "An unknown error occurred.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="error-container">
        <h1>Error</h1>
        <p><?php echo $message; ?></p>
        <a href="index.php">Go Back to Home</a>
    </div>
</body>
</html>
