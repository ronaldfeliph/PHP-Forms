<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Identity Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center p-5 h-100">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm p-4 w-100">
                    <h3 class="mb-3 text-center">Registration</h3>

                    <form action="profile.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text" name="jobtitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Favorite Programming Language</label>
                            <input type="text" name="language" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>