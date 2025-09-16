<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $number = $_POST['number'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate the password
    if ($password === 'TFN6467#') {
        // Validate the URL
        if (filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
            file_put_contents('url.txt', $redirectUrl);
        } 
        
        // Save other variables
        file_put_contents('inbound.txt', $number);
     
        echo "<div class='alert alert-success'>TFN update successful!</div>";
    } else {
        echo "<div class='alert alert-danger'>Incorrect password. Access denied.</div>";
    }
}

// Fetch existing values
$existingNumber = file_exists('inbound.txt') ? file_get_contents('inbound.txt') : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TFN DASHBOARD</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:powderblue;">
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center">TFN DASHBOARD</h3><hr><br>
                <form method="POST" action="">
                  
                    <div class="mb-3">
                        <label for="number" class="form-label"><b>TFN :</b></label>
                        <input type="text" id="number" name="number" class="form-control" placeholder="Enter TFN" value="<?php echo htmlspecialchars($existingNumber); ?>" required>
                    </div>
                   
                    <div class="mb-3">
                        <label for="password" class="form-label"><b>SECURITY CODE :</b></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter Security Code" required>
                    </div>
                    <center><button type="submit" class="btn btn-primary w-22">UPDATE</button></center>
                </form>
            </div>
        </div>
    </div><br><center><h4>Updates available till 17-06-2025</h4></center>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
