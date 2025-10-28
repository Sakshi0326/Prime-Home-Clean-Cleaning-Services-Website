<?php
include 'connect.php';
$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Bookings</title>
<style>
body{font-family:Arial;background:#f4f4f4;}
table{border-collapse:collapse;width:95%;margin:20px auto;background:#fff;}
th,td{border:1px solid #ddd;padding:10px;text-align:left;}
th{background:#00B8D4;color:#000;}
img{max-width:100px;border-radius:8px;margin:4px;}
h2{text-align:center;margin-top:30px;}
</style>
</head>
<body>
<h2>Prime Home Clean — All Bookings</h2>
<table>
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
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo htmlspecialchars($row['name']); ?></td>
  <td><?php echo htmlspecialchars($row['email']); ?></td>
  <td><?php echo htmlspecialchars($row['phone']); ?></td>
  <td><?php echo htmlspecialchars($row['date']); ?></td>
  <td><?php echo htmlspecialchars($row['time']); ?></td>
  <td><?php echo htmlspecialchars($row['service']); ?></td>
  <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
  <td>
    <?php
      if ($row['images']) {
        $imgs = explode(',', $row['images']);
        foreach ($imgs as $img) {
          echo "<a href='$img' target='_blank'><img src='$img'></a>";
        }
      } else echo '-';
    ?>
  </td>
  <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
