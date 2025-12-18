<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Page</title>
</head>
<body>
    <h1>
    <?php
        echo "Server Hostname: " . gethostname();
    ?>
    </h1>
</body>
</html>