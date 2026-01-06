document.addEventListener("DOMContentLoaded", function () {
	const buttons = document.querySelectorAll(".selection button");

	const gradesContainer = document.querySelector(".grades_container");
	const attendanceContainer = document.querySelector(".attendance_container");
	const sprContainer = document.querySelector(".spr");

	// Default state
	gradesContainer.style.display = "block";
	attendanceContainer.style.display = "none";
	sprContainer.style.display = "none";

	buttons.forEach((button) => {
		button.addEventListener("click", function () {
			// Remove active class from all buttons
			buttons.forEach((btn) => btn.classList.remove("active"));

			// Add active class to clicked button
			this.classList.add("active");

			// Hide all containers
			gradesContainer.style.display = "none";
			attendanceContainer.style.display = "none";
			sprContainer.style.display = "none";

			// Show container based on button text
			const text = this.textContent.trim();

			if (text === "Grades") {
				gradesContainer.style.display = "block";
			} else if (text === "Attendance") {
				attendanceContainer.style.display = "block";
			} else if (text === "SPR") {
				sprContainer.style.display = "block";
			}
		});
	});
});
