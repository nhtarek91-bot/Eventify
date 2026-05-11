const eventForm = document.getElementById("eventForm");

if (eventForm) {

  const eventName = document.getElementById("event-name");
  const eventDate = document.getElementById("event-date");
  const eventLocation = document.getElementById("event-location");
  const eventDescription = document.getElementById("event-description");

  const nameError = document.getElementById("nameError");
  const dateError = document.getElementById("dateError");
  const locationError = document.getElementById("locationError");
  const descriptionError = document.getElementById("descriptionError");
  const successMessage = document.getElementById("successMessage");

  // Show error message
  function setError(input, errorElement, message) {

    input.classList.add("input-error");
    input.classList.remove("input-success");

    errorElement.textContent = message;
  }

  // Show success state
  function setSuccess(input, errorElement) {

    input.classList.remove("input-error");
    input.classList.add("input-success");

    errorElement.textContent = "";
  }

  // Validate Event Name
  function validateEventName() {

    const value = eventName.value.trim();

    if (value === "") {

      setError(eventName, nameError, "Event name is required.");
      return false;
    }

    if (value.length < 3) {

      setError(eventName, nameError, "Event name must be at least 3 characters.");
      return false;
    }

    setSuccess(eventName, nameError);
    return true;
  }

  // Validate Event Date
  function validateEventDate() {

    const value = eventDate.value;

    if (value === "") {

      setError(eventDate, dateError, "Event date is required.");
      return false;
    }

    const selectedDate = new Date(value + "T00:00:00");
    const today = new Date();

    today.setHours(0, 0, 0, 0);

    if (selectedDate < today) {

      setError(eventDate, dateError, "Event date cannot be in the past.");
      return false;
    }

    setSuccess(eventDate, dateError);
    return true;
  }

  // Validate Event Location
  function validateEventLocation() {

    const value = eventLocation.value.trim();

    if (value === "") {

      setError(eventLocation, locationError, "Event location is required.");
      return false;
    }

    if (value.length < 2) {

      setError(eventLocation, locationError, "Location must be at least 2 characters.");
      return false;
    }

    setSuccess(eventLocation, locationError);
    return true;
  }

  // Validate Event Description
  function validateEventDescription() {

    const value = eventDescription.value.trim();

    if (value === "") {

      setError(eventDescription, descriptionError, "Event description is required.");
      return false;
    }

    if (value.length < 10) {

      setError(eventDescription, descriptionError, "Description must be at least 10 characters.");
      return false;
    }

    setSuccess(eventDescription, descriptionError);
    return true;
  }

  // Live validation
  eventName.addEventListener("input", validateEventName);

  eventDate.addEventListener("change", validateEventDate);

  eventLocation.addEventListener("input", validateEventLocation);

  eventDescription.addEventListener("input", validateEventDescription);

  // Form submission
  eventForm.addEventListener("submit", function (e) {

    successMessage.textContent = "";

    const isNameValid = validateEventName();
    const isDateValid = validateEventDate();
    const isLocationValid = validateEventLocation();
    const isDescriptionValid = validateEventDescription();

    // Stop submission if validation fails
    if (!(isNameValid && isDateValid && isLocationValid && isDescriptionValid)) {

      e.preventDefault();

    } else {

      successMessage.textContent = "Event submitted successfully.";

    }

  });

}