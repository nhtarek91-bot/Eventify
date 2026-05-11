const eventTableBody = document.getElementById("eventTableBody");
const searchInput = document.getElementById("searchInput");
const filterSelect = document.getElementById("filterSelect");

if (eventTableBody && searchInput && filterSelect) {
  function formatDate(dateString) {
    const date = new Date(dateString);
    if (isNaN(date)) return dateString;

    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const year = date.getFullYear();

    return `${day}/${month}/${year}`;
  }

  function loadEvents() {
    const events = JSON.parse(localStorage.getItem("events")) || [];
    const searchText = searchInput.value.toLowerCase().trim();
    const filterValue = filterSelect.value;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    eventTableBody.innerHTML = "";

    const filteredEvents = events.filter(event => {
      const matchesSearch =
        (event.name || "").toLowerCase().includes(searchText) ||
        (event.location || "").toLowerCase().includes(searchText) ||
        (event.description || "").toLowerCase().includes(searchText);

      const eventDate = new Date(event.date);
      eventDate.setHours(0, 0, 0, 0);

      let matchesFilter = true;

      if (filterValue === "upcoming") {
        matchesFilter = eventDate >= today;
      } else if (filterValue === "past") {
        matchesFilter = eventDate < today;
      }

      return matchesSearch && matchesFilter;
    });

    if (filteredEvents.length === 0) {
      eventTableBody.innerHTML = `
        <tr>
          <td colspan="5" class="empty-state">No events found.</td>
        </tr>
      `;
      return;
    }

    filteredEvents.forEach(event => {
      const row = document.createElement("tr");

      row.innerHTML = `
        <td>${event.name}</td>
        <td>${formatDate(event.date)}</td>
        <td>${event.location}</td>
        <td>${event.description}</td>
        <td>
          <button class="delete-btn" data-id="${event.id}">Delete</button>
        </td>
      `;

      eventTableBody.appendChild(row);
    });

    document.querySelectorAll(".delete-btn").forEach(button => {
      button.addEventListener("click", function () {
        deleteEvent(Number(this.dataset.id));
      });
    });
  }

  function deleteEvent(id) {
    let events = JSON.parse(localStorage.getItem("events")) || [];
    events = events.filter(event => event.id !== id);
    localStorage.setItem("events", JSON.stringify(events));
    loadEvents();
  }

  searchInput.addEventListener("input", loadEvents);
  filterSelect.addEventListener("change", loadEvents);

  loadEvents();
}