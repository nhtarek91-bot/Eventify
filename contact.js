const contactForm = document.getElementById("contactForm");

if (contactForm) {
  const fullName = document.getElementById("full-name");
  const emailAddress = document.getElementById("email-address");
  const subject = document.getElementById("subject");
  const message = document.getElementById("message");

  const fullNameError = document.getElementById("fullNameError");
  const emailError = document.getElementById("emailError");
  const subjectError = document.getElementById("subjectError");
  const messageError = document.getElementById("messageError");
  const contactSuccessMessage = document.getElementById("contactSuccessMessage");

  function setError(input, errorElement, messageText) {
    input.classList.add("input-error");
    input.classList.remove("input-success");
    errorElement.textContent = messageText;
  }

  function setSuccess(input, errorElement) {
    input.classList.remove("input-error");
    input.classList.add("input-success");
    errorElement.textContent = "";
  }

  function validateFullName() {
    const value = fullName.value.trim();

    if (value === "") {
      setError(fullName, fullNameError, "Full name is required.");
      return false;
    }

    if (value.length < 3) {
      setError(fullName, fullNameError, "Full name must be at least 3 characters.");
      return false;
    }

    setSuccess(fullName, fullNameError);
    return true;
  }

  function validateEmail() {
    const value = emailAddress.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (value === "") {
      setError(emailAddress, emailError, "Email address is required.");
      return false;
    }

    if (!emailPattern.test(value)) {
      setError(emailAddress, emailError, "Please enter a valid email address.");
      return false;
    }

    setSuccess(emailAddress, emailError);
    return true;
  }

  function validateSubject() {
    const value = subject.value.trim();

    if (value === "") {
      setError(subject, subjectError, "Subject is required.");
      return false;
    }

    if (value.length < 3) {
      setError(subject, subjectError, "Subject must be at least 3 characters.");
      return false;
    }

    setSuccess(subject, subjectError);
    return true;
  }

  function validateMessage() {
    const value = message.value.trim();

    if (value === "") {
      setError(message, messageError, "Message is required.");
      return false;
    }

    if (value.length < 10) {
      setError(message, messageError, "Message must be at least 10 characters.");
      return false;
    }

    setSuccess(message, messageError);
    return true;
  }

  fullName.addEventListener("input", validateFullName);
  emailAddress.addEventListener("input", validateEmail);
  subject.addEventListener("input", validateSubject);
  message.addEventListener("input", validateMessage);

  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();

    contactSuccessMessage.textContent = "";

    const isFullNameValid = validateFullName();
    const isEmailValid = validateEmail();
    const isSubjectValid = validateSubject();
    const isMessageValid = validateMessage();

    if (isFullNameValid && isEmailValid && isSubjectValid && isMessageValid) {
      contactSuccessMessage.textContent = "Your message has been submitted successfully.";

      contactForm.reset();

      fullName.classList.remove("input-success");
      emailAddress.classList.remove("input-success");
      subject.classList.remove("input-success");
      message.classList.remove("input-success");

      setTimeout(() => {
        contactSuccessMessage.textContent = "";
      }, 3000);
    }
  });
}