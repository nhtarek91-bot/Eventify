<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eventify</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="top-header">
      <a href="index.php" class="logo-box">
        <h1>Eventify</h1>
      </a>
    </header>

    <nav class="navbar">
      <a class="nav-btn active" href="index.php">Home</a>
      <a class="nav-btn" href="add_event.php">Add Event</a>
      <a class="nav-btn" href="view_events.php">View Events</a>
      <a class="nav-btn" href="about.php">About</a>
      <a class="nav-btn" href="contact.php">Contact</a>
    </nav>

    <main class="main-content">
      <section class="hero-box animate-up delay-1">
        <h2>Welcome to Eventify!</h2>

        <div class="description-box animate-up delay-2">
          <p>
            Your ultimate platform for managing and discovering events.
            Whether you're planning a small gathering or a large conference,
            Eventify makes the process simple, efficient, and enjoyable.
          </p>
        </div>

        <div class="button-group animate-up delay-3">
          <a href="add_event.php" class="action-btn primary-btn">Add Event</a>
          <a href="view_events.php" class="action-btn secondary-btn">View Events</a>
        </div>
      </section>
    </main>

    <footer>
      © 2026 Eventify. All rights reserved.
    </footer>
  </div>

  <script src="main.js"></script>
</body>
</html>