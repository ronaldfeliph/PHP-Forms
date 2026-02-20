<?php
session_start();
if($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$_SESSION["username"] = htmlspecialchars($_POST["username"]);
$_SESSION["jobtitle"] = htmlspecialchars($_POST["jobtitle"]);
$_SESSION["language"] = htmlspecialchars($_POST["language"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Created</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center p-5 h-100">
            <div class="col-md-6">
                <div class="card shadow-sm p-4">
                    <h3 class="text-success text-center">Registration Successful</h3>

                    <p class="mt-3"><strong>Username:</strong> <?=$_SESSION["username"]; ?></p>
                    <p><strong>Job Title:</strong> <?=$_SESSION["jobtitle"]; ?></p>
                    <p><strong>Favorite Programming Language:</strong> <?=$_SESSION["language"]; ?></p>

                    <a href="index.php" class="btn btn-secondary mt-3">Register Another</a>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>