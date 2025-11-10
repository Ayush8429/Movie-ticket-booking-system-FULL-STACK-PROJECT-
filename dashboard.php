<?php
session_start();
if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #1e272e;
      color: #fff;
      margin: 0;
      padding: 0;
    }
    .dashboard {
      max-width: 800px;
      margin: 50px auto;
      background: #2f3542;
      padding: 40px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    }
    h2 {
      color: #00cec9;
    }
    p {
      margin-bottom: 30px;
    }
    .btn-group {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px;
    }
    .btn {
      padding: 12px 20px;
      background: #00b894;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-size: 16px;
      min-width: 180px;
      transition: background 0.3s ease;
    }
    .btn:hover {
      background: #019875;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <h2>Welcome, <?= htmlspecialchars($_SESSION["user"]) ?> 🎉</h2>
    <p>Select an option below to manage your account or bookings.</p>

    <div class="btn-group">
      <a class="btn" href="index.php">🎬 View Movies</a>
      <a class="btn" href="my-bookings.php">💺 My Bookings</a>
      <a class="btn" href="add-movie.php">➕ Add Movie</a>
      <a class="btn" href="manage-bookings.php">🗂️ Manage Bookings</a>
      <a class="btn" href="logout.php">🚪 Logout</a>
    </div>
  </div>
</body>
</html>
