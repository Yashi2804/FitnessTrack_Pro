// Simple fade-in animation
document.addEventListener("DOMContentLoaded", () => {
  const wrapper = document.querySelector(".wrapper");
  wrapper.style.opacity = "0";

  setTimeout(() => {
    wrapper.style.transition = "1s ease";
    wrapper.style.opacity = "1";
  }, 100);
});

// Basic validation alert
document.getElementById("loginForm").addEventListener("submit", function(e) {
  const email = document.getElementById("loginEmail").value;
  const pwd = document.getElementById("loginPassword").value;

  if (email.trim() === "" || pwd.trim() === "") {
    e.preventDefault();
    alert("Please fill all fields.");
  }
});
