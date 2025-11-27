// Highlight Active Sidebar Link
document.querySelectorAll(".sidebar a").forEach(link => {
    link.addEventListener("click", () => {
        document.querySelector(".active")?.classList.remove("active");
        link.classList.add("active");
    });
});

// Dummy Data (Later will fetch from database / API)
let stats = {
    users: 45,
    workouts: 18,
    plans: 12,
    bookings: 31
};

// Update Dashboard Counts
document.getElementById("userCount").innerText = stats.users;
document.getElementById("workoutCount").innerText = stats.workouts;
document.getElementById("planCount").innerText = stats.plans;
document.getElementById("bookingCount").innerText = stats.bookings;
