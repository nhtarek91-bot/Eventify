<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact - Eventify</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="top-header">
    <a href="index.php" class="logo-box">
      <h1>Eventify</h1>
    </a>
  </header>

  <nav class="navbar">
    <a class="nav-btn" href="index.php">Home</a>
    <a class="nav-btn" href="add_event.php">Add Event</a>
    <a class="nav-btn" href="view_events.php">View Events</a>
    <a class="nav-btn" href="about.php">About</a>
    <a class="nav-btn active" href="contact.php">Contact</a>
  </nav>

  <main class="page-container">
    <h2 class="page-title animate-up delay-1">Contact Us</h2>

    <div class="contact-grid animate-up delay-2">
      <section class="card">
        <h3>Send Us a Message</h3>

        <form id="contactForm" novalidate>
          <div class="form-group">
            <label for="full-name">Full Name</label>
            <input type="text" id="full-name" class="form-control" placeholder="Enter your full name">
            <small class="error-message" id="fullNameError"></small>
          </div>

          <div class="form-group">
            <label for="email-address">Email Address</label>
            <input type="email" id="email-address" class="form-control" placeholder="Enter your email address">
            <small class="error-message" id="emailError"></small>
          </div>

          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" class="form-control" placeholder="Enter subject">
            <small class="error-message" id="subjectError"></small>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" class="form-control" placeholder="Write your message here..."></textarea>
            <small class="error-message" id="messageError"></small>
          </div>

          <button type="submit" class="submit-btn">Submit</button>
          <p id="contactSuccessMessage"></p>
        </form>
      </section>

      <aside class="card">
        <h3>Contact Information</h3>

        <div class="info-box">
          <h4>Email</h4>
          <p>st20338382@outlook.cardiffmet.ac.uk</p>
        </div>

        <div class="info-box">
          <h4>Phone</h4>
          <p>+44 7346 *******</p>
        </div>

        <div class="info-box">
          <h4>Address</h4>
          <p>CardiffMet, Western Avenue, Cardiff, CF5 2YB</p>
        </div>
      </aside>
    </div>
  </main>

  <footer>
    <div>© 2026 Eventify. All rights reserved.</div>
    <div class="footer-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms & Conditions</a>
    </div>
  </footer>

  <script src="main.js"></script>
  <script src="contact.js"></script>
</body>
</html>