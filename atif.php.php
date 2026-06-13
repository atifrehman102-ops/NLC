<?php
session_start();
$server = "localhost";
$user = "root";
$password = "";
$database = "NLC_Logistics";

$conn = new mysqli($server, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login
if (!isset($_SESSION['username'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === "atif" && $password === "1234") {
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid login!";
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login - NLC Logistics</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head>
    <body>
    <div class="container mt-5">
        <h3 class="text-center">Login to NLC Logistics Dashboard</h3>
        <form method="post" class="mt-3">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
            <?php if(isset($error)) echo "<p class='text-danger mt-2'>$error</p>"; ?>
        </form>
    </div>
    </body>
    </html>
    <?php
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>NLC Logistics Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center">NLC Logistics Dashboard</h2>
    <p class="text-end">Welcome, <?php echo $_SESSION['username']; ?> 
       <a href="?logout=true" class="btn btn-danger btn-sm">Logout</a></p>

    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#drivers">Drivers</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#vehicles">Vehicles</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#trips">Trips</a></li>
    </ul>

    <div class="tab-content mt-3">
        <!-- Drivers -->
        <div class="tab-pane fade show active" id="drivers">
            <h4>Available Drivers</h4>
            <table class="table table-bordered">
                <thead><tr><th>ID</th><th>Name</th><th>CNIC</th><th>Contact</th><th>License</th></tr></thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM Available_Drivers_View";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['DriverID']}</td>
                            <td>{$row['DriverName']}</td>
                            <td>{$row['CNIC']}</td>
                            <td>{$row['ContactNo']}</td>
                            <td>{$row['LicenseNo']}</td>
                          </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- Vehicles -->
        <div class="tab-pane fade" id="vehicles">
            <h4>Vehicles</h4>
            <table class="table table-striped">
                <thead><tr><th>ID</th><th>Number</th><th>Type</th></tr></thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM Vehicles";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['VehicleID']}</td>
                            <td>{$row['VehicleNumber']}</td>
                            <td>{$row['VehicleType']}</td>
                          </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- Trips -->
        <div class="tab-pane fade" id="trips">
            <h4>Trip Report</h4>
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Driver</th><th>Vehicle</th><th>Type</th>
                <th>Source</th><th>Destination</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM Trip_Report_View";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['TripID']}</td>
                            <td>{$row['DriverName']}</td>
                            <td>{$row['VehicleNumber']}</td>
                            <td>{$row['VehicleType']}</td>
                            <td>{$row['SourceLocation']}</td>
                            <td>{$row['Destination']}</td>
                            <td>{$row['StartDate']}</td>
                            <td>{$row['EndDate']}</td>
                            <td>{$row['TripStatus']}</td>
                          </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>