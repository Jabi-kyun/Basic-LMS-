<?php
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>403 - Access Denied | Mini LMS</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .error-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
        }

        h1 {
            color: #e74c3c;
            font-size: 3em;
            margin: 0;
        }

        p {
            color: #7f8c8d;
            font-size: 1.2em;
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }

        .btn:hover {
            background: #34495e;
        }
    </style>
</head>

<body>
    <div class="error-container">
        <h1>403</h1>
        <p>You do not have permission to access this resource.</p>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>

</html>