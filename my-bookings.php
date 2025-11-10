<?php
session_start();
if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "movie_db");

$user = $_SESSION["user"];

// Fetch only the logged-in user's bookings
$result = $conn->query("
  SELECT b.*, m.title 
  FROM bookings b 
  JOIN movies m ON b.movie_id = m.id 
  WHERE b.name = '$user' 
  ORDER BY b.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Bookings</title>
  <style>
    body {
      background: #1e272e;
      color: white;
      font-family: Arial, sans-serif;
      padding: 40px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #2f3542;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #57606f;
    }
    th {
      background: #00cec9;
      color: #2d3436;
    }
    h2 {
      text-align: center;
      color: #00cec9;
    }
    .nobookings {
      text-align: center;
      margin-top: 40px;
      font-size: 18px;
      color: #d2dae2;
    }
  </style>
</head>
<body>
  <h2>💺 My Bookings</h2>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <tr>
        <th>🎬 Movie</th>
        <th>📅 Date</th>
        <th>⏰ Time</th>
        <th>💺 Seats</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['date']) ?></td>
          <td><?= htmlspecialchars($row['time']) ?></td>
          <td><?= htmlspecialchars($row['seats']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <div class="nobookings">
      You haven't booked any tickets yet.
    </div>
  <?php endif; ?>

</body>
</html>
