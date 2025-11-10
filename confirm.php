<?php
session_start();
$conn = new mysqli("localhost", "root", "", "movie_db");

$name = $_POST['name'];
$movie_id = $_POST['movie_id'];
$date = $_POST['date'];
$time = $_POST['time'];
$seats = $_POST['selected_seats'];
$method = $_POST['method'];
$detail = $_POST['payment_detail'];

// Save to bookings table
$conn->query("INSERT INTO bookings (movie_id, name, date, time, seats) 
VALUES ('$movie_id', '$name', '$date', '$time', '$seats')");

$movie = $conn->query("SELECT title FROM movies WHERE id=$movie_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmed</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #1e272e;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .ticket {
      background: #2f3640;
      border-radius: 12px;
      padding: 30px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      text-align: center;
    }
    .ticket h1 {
      font-size: 28px;
      margin-bottom: 10px;
      color: #00cec9;
    }
    .ticket h2 {
      font-size: 22px;
      margin-bottom: 20px;
    }
    .details {
      text-align: left;
      background: #353b48;
      padding: 20px;
      border-radius: 10px;
      margin-top: 20px;
    }
    .details p {
      margin: 8px 0;
    }
    .btn-group {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 25px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: #00b894;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s ease;
    }
    .btn:hover {
      background: #019875;
    }
  </style>
</head>
<body>
  <div class="ticket">
    <h1>🎉 Booking Confirmed!</h1>
    <h2>Thanks, <?= htmlspecialchars($name) ?>!</h2>
    <div class="details">
      <p><strong>🎬 Movie:</strong> <?= htmlspecialchars($movie['title']) ?></p>
      <p><strong>📅 Date:</strong> <?= htmlspecialchars($date) ?></p>
      <p><strong>⏰ Time:</strong> <?= htmlspecialchars($time) ?></p>
      <p><strong>💺 Seats:</strong> <?= htmlspecialchars($seats) ?></p>
      <p><strong>💵 Total:</strong> ₹<?= count(explode(",", $seats)) * 150 ?></p>
      <p><strong>💳 Payment Method:</strong> <?= htmlspecialchars($method) ?></p>
    </div>
    <div class="btn-group">
      <a href="index.php" class="btn">🎟️ Book Another</a>
      <a href="dashboard.php" class="btn">🏠 Go to Dashboard</a>
    </div>
  </div>
</body>
</html>
