<?php
// ✅ Handle delete requests before any HTML output
if (isset($_POST['delete_id'])) {
  include 'connect.php';
  $id = intval($_POST['delete_id']);
  $stmt = $conn->prepare("DELETE FROM booking WHERE id = ?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    echo "success";
  } else {
    echo "error: " . $conn->error;
  }
  $stmt->close();
  $conn->close();
  exit; // 🟢 IMPORTANT: stop page from reloading HTML
}

include 'connect.php';
?>
<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings Data | Prime Home Clean</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{font-family:Arial,sans-serif;background:#0c0c0c;color:#fff;margin:0;padding:0;}
h1{text-align:center;color:#00B8D4;margin:30px 0;}
table{width:95%;margin:0 auto;border-collapse:collapse;background:#111;color:#fff;}
th,td{padding:12px;border:1px solid #333;text-align:left;}
th{background:#00B8D4;color:#000;}
tr:nth-child(even){background:#1a1a1a;}
a{color:#00B8D4;text-decoration:none;}
a:hover{text-decoration:underline;}
button.delete-btn{
  background:#d9534f;color:#fff;border:none;padding:6px 10px;
  border-radius:6px;cursor:pointer;font-weight:600;transition:.3s;
}
button.delete-btn:hover{background:#ff4444;}
</style>
</head>
<body>

<h1>All Bookings</h1>

<table id="bookingTable">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Date</th>
    <th>Time</th>
    <th>Service</th>
    <th>Message</th>
    <th>Images</th>
    <th>Created</th>
    <th>Action</th>
  </tr>

  <?php
  $sql = "SELECT * FROM booking ORDER BY id DESC";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr id='row{$row['id']}'>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['date']}</td>
            <td>{$row['time']}</td>
            <td>{$row['service']}</td>
            <td>{$row['message']}</td>
            <td>";
          
          if (!empty($row['images'])) {
              $images = explode(',', $row['images']);
              foreach ($images as $img) {
                  echo "<a href='$img' target='_blank'>View</a> ";
              }
          } else {
              echo "—";
          }

          echo "</td>
            <td>{$row['created_at']}</td>
            <td><button class='delete-btn' onclick='deleteBooking({$row['id']})'>Delete</button></td>
          </tr>";
      }
  } else {
      echo "<tr><td colspan='11' style='text-align:center;'>No bookings found</td></tr>";
  }

  $conn->close();
  ?>
</table>

<script>
function deleteBooking(id) {
  Swal.fire({
    title: "Are you sure?",
    text: "This booking will be permanently deleted.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d9534f",
    cancelButtonColor: "#00B8D4",
    confirmButtonText: "Yes, delete it!"
  }).then((result) => {
    if (result.isConfirmed) {
      fetch("view-bookings.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "delete_id=" + encodeURIComponent(id)
      })
      .then(res => res.text())
      .then(data => {
        console.log("Response:", data);
        if (data.trim() === "success") {
          Swal.fire({
            icon: "success",
            title: "Deleted!",
            text: "Booking deleted successfully.",
            timer: 1500,
            showConfirmButton: false
          });
          document.getElementById("row" + id).remove();
        } else {
          Swal.fire("Error", data, "error");
        }
      })
      .catch(() => Swal.fire("Error", "Network error occurred.", "error"));
    }
  });
}
</script>

</body>
</html>
