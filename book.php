<?php
session_start();
$conn = new mysqli("localhost", "root", "", "movie_db");

$movie_id = $_GET['id'] ?? 0;
$movie = $conn->query("SELECT * FROM movies WHERE id=$movie_id")->fetch_assoc();
if (!$movie) {
  echo "<h2 style='color:red;'>Movie not found.</h2>";
  exit;
}

// Get date and time if provided
$date = $_GET['date'] ?? $_POST['date'] ?? '';
$time = $_GET['time'] ?? $_POST['time'] ?? '';

// Fetch booked seats
$booked_seats = [];
if ($date && $time) {
  $stmt = $conn->prepare("SELECT seats FROM bookings WHERE movie_id = ? AND date = ? AND time = ?");
  $stmt->bind_param("iss", $movie_id, $date, $time);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $booked_seats = array_merge($booked_seats, explode(",", $row['seats']));
  }

  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Seats - <?= htmlspecialchars($movie['title']) ?></title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #1e272e;
      color: #fff;
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .container {
      max-width: 800px;
      margin: 50px auto;
      background: #2f3542;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }
    h2 {
      margin-bottom: 10px;
      color: #00cec9;
    }
    .screen {
      background: #dfe6e9;
      height: 40px;
      margin: 20px 0;
      border-radius: 5px;
      color: #2d3436;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .row {
      display: flex;
      justify-content: center;
      margin: 10px 0;
    }
    .seat {
      background: #7bed9f;
      height: 30px;
      width: 30px;
      margin: 5px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    .seat.selected {
      background: #00cec9;
    }
    .seat.occupied {
      background: #d63031;
      cursor: not-allowed;
    }
    .seat:hover:not(.occupied):not(.selected) {
      background: #55efc4;
    }
    .legend {
      display: flex;
      justify-content: center;
      margin: 20px 0;
    }
    .legend div {
      display: flex;
      align-items: center;
      margin: 0 10px;
    }
    .legend div span {
      width: 20px;
      height: 20px;
      display: inline-block;
      margin-right: 5px;
    }
    form input, form select {
      padding: 10px;
      margin: 10px;
      width: 45%;
      border-radius: 5px;
      border: none;
    }
    .btn {
      padding: 12px 25px;
      background: #00b894;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 20px;
    }
    .btn:hover {
      background: #019875;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🎬 Book Your Seat for <?= htmlspecialchars($movie['title']) ?></h2>
    <div class="screen">SCREEN</div>

    <div class="theatre">
      <?php
      $rows = ['A','B','C','D','E'];
      $seats_per_row = 8;
      foreach ($rows as $row) {
        echo '<div class="row">';
        for ($i = 1; $i <= $seats_per_row; $i++) {
          $seat_id = $row.$i;
          $class = in_array($seat_id, $booked_seats) ? 'seat occupied' : 'seat';
          echo "<div class='$class' data-seat='$seat_id' title='$seat_id'></div>";
        }
        echo '</div>';
      }
      ?>
    </div>

    <div class="legend">
      <div><span style="background:#7bed9f;"></span> Available</div>
      <div><span style="background:#00cec9;"></span> Selected</div>
      <div><span style="background:#d63031;"></span> Booked</div>
    </div>

    <form action="payment.php" method="post" onsubmit="return submitBooking()">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="date" name="date" required>
      <select name="time" required>
        <option value="">Select Time</option>
        <option value="10:00 AM">10:00 AM</option>
        <option value="1:00 PM">1:00 PM</option>
        <option value="4:00 PM">4:00 PM</option>
        <option value="7:00 PM">7:00 PM</option>
      </select>
      <input type="hidden" name="movie_id" value="<?= $movie_id ?>">
      <input type="hidden" name="seats" id="selectedSeats">
      <input type="hidden" name="total" id="totalCost">
      <br>
      <button type="submit" class="btn">Proceed to Payment</button>
    </form>
  </div>

  <script>
    const seatPrice = 150;
    const seatElements = document.querySelectorAll('.seat:not(.occupied)');
    const selectedSeats = [];

    seatElements.forEach(seat => {
      seat.addEventListener('click', () => {
        if (seat.classList.contains('selected')) {
          seat.classList.remove('selected');
          const index = selectedSeats.indexOf(seat.dataset.seat);
          if (index !== -1) selectedSeats.splice(index, 1);
        } else {
          seat.classList.add('selected');
          selectedSeats.push(seat.dataset.seat);
        }
      });
    });

    function submitBooking() {
      if (selectedSeats.length === 0) {
        alert("Please select at least one seat.");
        return false;
      }
      document.getElementById('selectedSeats').value = selectedSeats.join(',');
      document.getElementById('totalCost').value = selectedSeats.length * seatPrice;
      return true;
    }
  </script>
</body>
</html>
