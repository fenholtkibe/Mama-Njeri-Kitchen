// Mama Njeri's Kitchen - reservation form validation

document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("reservation-form");
  const message = document.getElementById("form-message");
  const dateInput = document.getElementById("date");

  // Stop users picking a date in the past
  const today = new Date();
  const todayText = today.getFullYear() + "-" +
    String(today.getMonth() + 1).padStart(2, "0") + "-" +
    String(today.getDate()).padStart(2, "0");
  dateInput.setAttribute("min", todayText);

  // Show the result sent back by PHP (e.g. index.html?status=success)
  const params = new URLSearchParams(window.location.search);
  const status = params.get("status");
  if (status === "success") {
    showMessage("Thank you! Your reservation has been received. We will contact you to confirm.", "success");
  } else if (status === "error") {
    showMessage(params.get("msg") || "Sorry, something went wrong. Please try again.", "error");
  }

  function showMessage(text, type) {
    message.textContent = text;
    message.className = "alert alert-" + type;
    document.getElementById("reservation").scrollIntoView();
  }

  function setError(id, text) {
    document.getElementById(id + "-error").textContent = text;
    document.getElementById(id).classList.toggle("invalid", text !== "");
    return text === "";
  }

  function validate() {
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const phone = form.phone.value.replace(/\s+/g, "");
    const date = form.date.value;
    const guests = Number(form.guests.value);
    const requests = form.requests.value.trim();

    let ok = true;

    ok = setError("name",
      name === "" ? "Please enter your full name." :
      !/^[A-Za-z' -]{3,60}$/.test(name) ? "Use letters only (at least 3 characters)." : "") && ok;

    ok = setError("email",
      email === "" ? "Please enter your email address." :
      !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email) ? "Please enter a valid email address." : "") && ok;

    ok = setError("phone",
      phone === "" ? "Please enter your telephone number." :
      !/^(?:\+254|0)[17]\d{8}$/.test(phone) ? "Use a valid Kenyan number, e.g. 0712345678 or +254712345678." : "") && ok;

    ok = setError("date",
      date === "" ? "Please choose a reservation date." :
      date < todayText ? "The date cannot be in the past." : "") && ok;

    ok = setError("guests",
      !Number.isInteger(guests) || guests < 1 || guests > 30 ? "Guests must be between 1 and 30." : "") && ok;

    ok = setError("meal", "") && ok; // optional field

    ok = setError("requests",
      requests.length > 500 ? "Special requests must be 500 characters or fewer." : "") && ok;

    return ok;
  }

  form.addEventListener("submit", function (event) {
    if (!validate()) {
      event.preventDefault();
      showMessage("Please correct the highlighted fields.", "error");
      form.querySelector(".invalid").focus();
    }
  });

  // Clear an error as soon as the user fixes the field
  form.querySelectorAll("input, select, textarea").forEach(function (field) {
    field.addEventListener("input", function () {
      if (field.classList.contains("invalid")) validate();
    });
  });
});
