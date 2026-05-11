<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Events - Eventify</title>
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
    <a class="nav-btn active" href="view_events.php">View Events</a>
    <a class="nav-btn" href="about.php">About</a>
    <a class="nav-btn" href="contact.php">Contact</a>
  </nav>

  <main class="page-container">
    <h2 class="page-title animate-up delay-1">View Events</h2>

    <div class="toolbar animate-up delay-2">
      <input type="text" id="searchInput" class="search-box" placeholder="Search events...">
      <select id="filterSelect" class="filter-box">
        <option value="all">All Events</option>
        <option value="upcoming">Upcoming</option>
        <option value="past">Past</option>
      </select>
      <a href="add_event.php" class="action-btn">Add Event</a>
    </div>

    <div class="table-card animate-up delay-3">
      <table>
        <thead>
          <tr>
            <th>Event Name</th>
            <th>Date</th>
            <th>Location</th>
            <th>Description</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody id="eventTableBody">


            <?php
            include 'config.php';

            $sql = "SELECT * FROM events ORDER BY event_date ASC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {

             while ($row = $result->fetch_assoc()) {

                 echo "<tr>";

                 echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";

                 echo "<td>" . date("d/m/Y", strtotime($row['event_date'])) . "</td>";

                 echo "<td>" . htmlspecialchars($row['event_location']) . "</td>";

                 echo "<td>" . htmlspecialchars($row['event_description']) . "</td>";

                 echo "<td>

                 <a href='delete_event.php?id=" . $row['id'] . "' 
                 class='delete-btn'
                 onclick=\"return confirm('Are you sure you want to delete this event?');\">
                 Delete
                 </a>

                 </td>";

                 echo "</tr>";
             }

         } else {

             echo "<tr>
                     <td colspan='5' class='empty-state'>
                     No events found.
                     </td>
                   </tr>";
         }

         $conn->close();

         ?>

           



        </tbody>
      </table>
    </div>
  </main>

  <footer>
    © 2026 Eventify. All rights reserved.
  </footer>

  <script src="main.js"></script>
  <!-- <script src="view_events.js"></script> -->
</body>
</html>