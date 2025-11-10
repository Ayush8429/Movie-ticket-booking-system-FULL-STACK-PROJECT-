<?php
session_start();
$conn = new mysqli("localhost", "root", "", "movie_db");

// Fetch all bookings with movie titles
$result = $conn->query("SELECT b.*, m.title FROM bookings b JOIN movies m ON b.movie_id = m.id ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Bookings</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #1e272e;
      color: white;
      margin: 0;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #00cec9;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #2f3542;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #57606f;
      text-align: center;
    }
    th {
      background: #00cec9;
      color: #2d3436;
    }
    tr:hover {
      background-color: #3d3d3d;
    }
  </style>
</head>
<body>
  <h2>🗂️ All Bookings</h2>
  <table>
    <tr>
      <th>👤 Name</th>
      <th>🎬 Movie</th>
      <th>📅 Date</th>
      <th>⏰ Time</th>
      <th>💺 Seats</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['title']) ?></td>
      <td><?= htmlspecialchars($row['date']) ?></td>
      <td><?= htmlspecialchars($row['time']) ?></td>
      <td><?= htmlspecialchars($row['seats']) ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
