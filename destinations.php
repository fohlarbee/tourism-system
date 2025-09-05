<?php
session_start();
require_once("db.php");

// Fetch destinations
$sqlDest = "SELECT * FROM destinations";
$resultDest = mysqli_query($conn, $sqlDest);
$destinations = [];
while ($row = mysqli_fetch_assoc($resultDest)) {
    $destinations[] = $row;
}

// Fetch facilities
$sqlFac = "SELECT f.*, d.name AS destination_name FROM facilities f 
           JOIN destinations d ON f.destination_id = d.id";
$resultFac = mysqli_query($conn, $sqlFac);
$facilities = [];
while ($row = mysqli_fetch_assoc($resultFac)) {
    $facilities[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tourism Management - Destinations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <style>
    #map { height: 550px; border-radius: 10px; margin-top: 20px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Plateau State Tourism</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="booking.php">Booking</a></li>
        <li class="nav-item"><a class="nav-link active" href="destinations.php">Destinations</a></li>
        <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php if (isset($_SESSION['user_name'])): ?>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Content -->
<div class="container mt-5">
  <h2 class="text-center">Explore Destinations & Nearby Facilities</h2>
  <p class="text-center">Click markers to see details about destinations and closest facilities.</p>
  <div id="map"></div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
  <p>&copy; <?php echo date('Y'); ?> Plateau State Tourism. All Rights Reserved.</p>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  var map = L.map('map').setView([9.8965, 8.8583], 9);

  // Base map
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  // Destination markers
  var destinations = <?php echo json_encode($destinations); ?>;
  destinations.forEach(function(place) {
    L.marker([place.latitude, place.longitude], {icon: L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/684/684908.png', iconSize:[30,30]})})
      .addTo(map)
      .bindPopup("<b>" + place.name + "</b><br>" + place.description);
  });

  // Facility markers
  var facilities = <?php echo json_encode($facilities); ?>;
  facilities.forEach(function(fac) {
    let iconUrl = "";
    if (fac.type === "Hotel") iconUrl = "https://cdn-icons-png.flaticon.com/512/139/139899.png";
    else if (fac.type === "Restaurant") iconUrl = "https://cdn-icons-png.flaticon.com/512/3075/3075977.png";
    else if (fac.type === "Hospital") iconUrl = "https://cdn-icons-png.flaticon.com/512/2966/2966327.png";

    L.marker([fac.latitude, fac.longitude], {icon: L.icon({iconUrl:iconUrl, iconSize:[25,25]})})
      .addTo(map)
      .bindPopup("<b>" + fac.name + "</b><br>Type: " + fac.type + "<br>Near " + fac.destination_name);
  });
</script>
</body>
</html>
