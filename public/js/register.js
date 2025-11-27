// Simple example JS validation + animation effects

document.getElementById("registrationForm").addEventListener("submit", function(e) {
  const pwd = document.getElementById("password").value;

  if (pwd.length < 6) {
    e.preventDefault();
    alert("Password must be at least 6 characters long!");
  }
});

// Fade-in animation on load
document.addEventListener("DOMContentLoaded", () => {
  document.querySelector(".wrapper").style.opacity = "0";
  setTimeout(() => {
    document.querySelector(".wrapper").style.transition = "1s";
    document.querySelector(".wrapper").style.opacity = "1";
  }, 150);
});
