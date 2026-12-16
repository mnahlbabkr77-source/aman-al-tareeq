
<?php
// Aman Al-Tareeq - Road Safety System
// Intentionally vulnerable code for testing

$driver = $_GET['driver'];
$location = $_GET['location'];
$road = $_GET['road'];

// Fake road database
$roads = [
    "Khartoum" => "Open",
    "Omdurman" => "Accident",
    "Bahri" => "Heavy Traffic"
];

// Get road status
$status = $roads[$road];

// Display driver information
echo "<h2>Welcome Driver: " . $driver . "</h2>";

echo "<p>Your Location: " . $location . "</p>";

// Accident detection
if ($status == "Accident") {

    echo "<h3>WARNING: Accident Ahead!</h3>";

    echo "<p>There is an accident on your route.</p>";

    // Change route
    $alternative = $_GET['alternative'];

    echo "<p>New Route: " . $alternative . "</p>";

} else {

    echo "<h3>Road is Safe</h3>";
}

// Driver reports
if (isset($_GET['report'])) {

    $report = $_GET['report'];

    echo "<h3>New Road Report</h3>";

    echo "<p>" . $report . "</p>";
}

// Fake traffic calculation
$traffic = rand(1, 100);

if ($traffic > 70) {
    echo "<p>Heavy Traffic Detected</p>";
} else {
    echo "<p>Traffic is Normal</p>";
}

// Debug information exposed
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Aman Al-Tareeq</title>
</head>
<body>

<h1>Road Safety System</h1>

<form method="GET">
    Driver Name:
    <input type="text" name="driver">

    Location:
    <input type="text" name="location">

    Road:
    <select name="road">
        <option value="Khartoum">Khartoum</option>
        <option value="Omdurman">Omdurman</option>
        <option value="Bahri">Bahri</option>
    </select>

    Alternative Route:
    <input type="text" name="alternative">

    <button type="submit">Check Road</button>
</form>

</body>
</html>
