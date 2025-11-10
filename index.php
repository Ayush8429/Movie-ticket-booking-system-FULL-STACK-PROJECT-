<?php
$conn = new mysqli("localhost", "root", "", "movie_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$movies = $conn->query("SELECT * FROM movies");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Now Showing - Movie Booking</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #1e272e;
      margin: 0;
      padding: 20px;
      color: white;
      text-align: center;
    }
    h1 {
      margin-bottom: 40px;
    }
    .movie-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }
    .movie-card {
      background: #2f3640;
      border-radius: 10px;
      width: 220px;
      padding: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.5);
    }
    .movie-card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 6px;
    }
    .movie-card h2 {
      font-size: 18px;
      margin: 10px 0;
      color: #f5f6fa;
    }
    .movie-card a {
      text-decoration: none;
      color: white;
      background: #00a8ff;
      padding: 8px 16px;
      border-radius: 5px;
      display: inline-block;
      margin-top: 10px;
      transition: background 0.3s ease;
    }
    .movie-card a:hover {
      background: #0097e6;
    }
  </style>
</head>
<body>
  <h1>Now Showing</h1>
  <div class="movie-container">
    <?php if ($movies && $movies->num_rows > 0): ?>
      <?php while($row = $movies->fetch_assoc()): ?>
        <div class="movie-card">
          <img src="<?= htmlspecialchars($row['poster_url']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
          <h2><?= htmlspecialchars($row['title']) ?></h2>
          <a href="book.php?id=<?= $row['id'] ?>">Book Now</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No movies found. Please add some in the database.</p>
    <?php endif; ?>
  </div>
</body>
</html>
