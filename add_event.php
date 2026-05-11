<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Event - Eventify</title>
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
    <a class="nav-btn active" href="add_event.php">Add Event</a>
    <a class="nav-btn" href="view_events.php">View Events</a>
    <a class="nav-btn" href="about.php">About</a>
    <a class="nav-btn" href="contact.php">Contact</a>
  </nav>

  <main class="page-wrapper">
    <section class="form-card animate-up delay-1">
      <h2>Add New Event</h2>

      <form id="eventForm" method="POST" action="insert_event.php" novalidate>

          <div class="form-group">
           <label for="event-name">Event Name</label>
           <input 
            type="text" 
            id="event-name" 
            name="event_name"
            class="form-control" 
            placeholder="Enter event name"
            required
           >
          <small class="error-message" id="nameError"></small>
        </div>

        <div class="form-group">
         <label for="event-date">Event Date</label>
         <input 
          type="date" 
          placeholder="dd/mm/yyyy"
          pattern="\d{2}/\d{2}/\d{4}"
          id="event-date" 
          name="event_date"
          class="form-control"
          required
         >
         <small class="error-message" id="dateError"></small>
        </div>

        <div class="form-group">
          <label for="event-location">Event Location</label>
          <input 
            type="text" 
            id="event-location" 
            name="event_location"
            class="form-control" 
            placeholder="Enter location"
            required
          >
          <small class="error-message" id="locationError"></small>
        </div>

        <div class="form-group">
          <label for="event-description">Event Description</label>
          <textarea 
            id="event-description" 
            name="event_description"
            class="form-control" 
            placeholder="Enter event description..."
            required
          ></textarea>
          <small class="error-message" id="descriptionError"></small>
        </div>

        <button type="submit" class="submit-btn">Submit</button>

        <p id="successMessage"></p>

      </form>
    </section>
  </main>

  <footer>
    © 2026 Eventify. All rights reserved.
  </footer>

 <script src="main.js"></script>
 <script src="add_event.js"></script> 
</body>
</html>