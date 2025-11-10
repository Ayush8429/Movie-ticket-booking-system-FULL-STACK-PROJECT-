<?php
session_start();
$conn = new mysqli("localhost", "root", "", "movie_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $movie_id = $_POST['movie_id'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $seats = $_POST['seats'];
  $total = $_POST['total'];

  $movie = $conn->query("SELECT title FROM movies WHERE id=$movie_id")->fetch_assoc();
} else {
  // Redirect if accessed directly
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment - Movie Booking</title>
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
    .payment-box {
      background: #2f3640;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }
    h2 {
      margin-bottom: 20px;
      color: #00cec9;
    }
    .details p {
      margin: 8px 0;
    }
    select, input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: none;
      border-radius: 5px;
    }
    .btn {
      background: #00b894;
      color: #fff;
      padding: 10px;
      margin-top: 20px;
      width: 100%;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    .btn:hover {
      background: #019875;
    }
  </style>
</head>
<body>
  <div class="payment-box">
    <h2>Complete Payment</h2>
    <div class="details">
      <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
      <p><strong>Movie:</strong> <?= htmlspecialchars($movie['title']) ?></p>
      <p><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
      <p><strong>Time:</strong> <?= htmlspecialchars($time) ?></p>
      <p><strong>Seats:</strong> <?= htmlspecialchars($seats) ?></p>
      <p><strong>Total:</strong> ₹<?= htmlspecialchars($total) ?></p>
    </div>
    <form action="confirm.php" method="post">
      <input type="hidden" name="name" value="<?= $name ?>">
      <input type="hidden" name="movie_id" value="<?= $movie_id ?>">
      <input type="hidden" name="date" value="<?= $date ?>">
      <input type="hidden" name="time" value="<?= $time ?>">
      <input type="hidden" name="selected_seats" value="<?= $seats ?>">
      <input type="hidden" name="total" value="<?= $total ?>">

      <label for="method">Choose Payment Method:</label>
      <select name="method" id="method" required>
        <option value="">-- Select --</option>
        <option value="UPI">UPI</option>
        <option value="Credit Card">Credit Card</option>
        <option value="Debit Card">Debit Card</option>
        <option value="Wallet">Wallet</option>
      </select>

      <input type="text" name="payment_detail" placeholder="Enter UPI/Card/Wallet ID" required />

      <button type="submit" class="btn">Pay Now</button>
    </form>
  </div>
</body>
</html>
