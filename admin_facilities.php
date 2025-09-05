<?php
session_start();
require_once("db.php");

// ✅ Only allow admin (for now just check username)
if (!isset($_SESSION['user_name']) || $_SESSION['user_name'] != 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Handle Add Facility
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_facility'])) {
    $destination_id = $_POST['destination_id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    $sql = "INSERT INTO facilities (destination_id, name, type, latitude, longitude) 
            VALUES ('$destination_id', '$name', '$type', '$latitude', '$longitude')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Facility added successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}

// ✅ Handle Delete Facility
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM facilities WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        $msg = "🗑️ Facility deleted successfully!";
    } else {
        $msg = "❌ Error deleting: " . mysqli_error($conn);
    }
}

// ✅ Handle Edit Facility
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_facility'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    $sql = "UPDATE facilities 
            SET name='$name', type='$type', latitude='$latitude', longitude='$longitude' 
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        $msg = "✏️ Facility updated successfully!";
    } else {
        $msg = "❌ Error updating: " . mysqli_error($conn);
    }
}

// ✅ Fetch destinations
$destinations = [];
$result = mysqli_query($conn, "SELECT * FROM destinations");
while ($row = mysqli_fetch_assoc($result)) {
    $destinations[] = $row;
}

// ✅ Fetch existing facilities
$facilities = [];
$result2 = mysqli_query($conn, "SELECT f.*, d.name AS destination_name 
                               FROM facilities f 
                               JOIN destinations d ON f.destination_id = d.id");
while ($row = mysqli_fetch_assoc($result2)) {
    $facilities[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Facilities</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center">Manage Facilities</h2>
  <?php if (isset($msg)): ?>
    <div class="alert alert-info text-center"><?php echo $msg; ?></div>
  <?php endif; ?>

  <!-- Add Facility Form -->
  <div class="card shadow p-4 mb-5">
    <h4>Add New Facility</h4>
    <form method="POST">
      <input type="hidden" name="add_facility" value="1">
      <div class="mb-3">
        <label class="form-label">Select Destination</label>
        <select name="destination_id" class="form-select" required>
          <option value="">-- Choose Destination --</option>
          <?php foreach ($destinations as $dest): ?>
            <option value="<?php echo $dest['id']; ?>"><?php echo $dest['name']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Facility Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
          <option value="Hotel">Hotel</option>
          <option value="Restaurant">Restaurant</option>
          <option value="Hospital">Hospital</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Latitude</label>
        <input type="text" name="latitude" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Longitude</label>
        <input type="text" name="longitude" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Add Facility</button>
    </form>
  </div>

  <!-- Existing Facilities Table -->
  <div class="card shadow p-4">
    <h4>Existing Facilities</h4>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Facility</th>
          <th>Type</th>
          <th>Destination</th>
          <th>Latitude</th>
          <th>Longitude</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($facilities as $fac): ?>
          <tr>
            <td><?php echo $fac['id']; ?></td>
            <td><?php echo $fac['name']; ?></td>
            <td><?php echo $fac['type']; ?></td>
            <td><?php echo $fac['destination_name']; ?></td>
            <td><?php echo $fac['latitude']; ?></td>
            <td><?php echo $fac['longitude']; ?></td>
            <td>
              <!-- Edit Form -->
              <form method="POST" style="display:inline-block;">
                <input type="hidden" name="edit_facility" value="1">
                <input type="hidden" name="id" value="<?php echo $fac['id']; ?>">
                <input type="text" name="name" value="<?php echo $fac['name']; ?>" required>
                <select name="type">
                  <option <?php if($fac['type']=="Hotel") echo "selected"; ?>>Hotel</option>
                  <option <?php if($fac['type']=="Restaurant") echo "selected"; ?>>Restaurant</option>
                  <option <?php if($fac['type']=="Hospital") echo "selected"; ?>>Hospital</option>
                </select>
                <input type="text" name="latitude" value="<?php echo $fac['latitude']; ?>" required>
                <input type="text" name="longitude" value="<?php echo $fac['longitude']; ?>" required>
                <button type="submit" class="btn btn-sm btn-success">Update</button>
              </form>

              <!-- Delete Button -->
              <a href="admin_facilities.php?delete=<?php echo $fac['id']; ?>" 
                 onclick="return confirm('Are you sure you want to delete this facility?')" 
                 class="btn btn-sm btn-danger">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
