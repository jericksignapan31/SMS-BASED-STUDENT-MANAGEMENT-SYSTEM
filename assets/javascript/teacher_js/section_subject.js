document.addEventListener("DOMContentLoaded", function () {
	const buttons = document.querySelectorAll(".tab-btn");
	const contents = document.querySelectorAll("[class^='body-content_']");

	function showTab(tabName) {
		contents.forEach((content) => {
			content.style.display = content.classList.contains(
				`body-content_${tabName}`
			)
				? "flex"
				: "none";
		});
	}

	// 🔥 Determine active tab
	let activeTab = "Students"; // default

	if (window.location.hash) {
		const hashTab = window.location.hash.substring(1); // remove #
		if (document.querySelector(`.body-content_${hashTab}`)) {
			activeTab = hashTab;
		}
	}

	// Show correct tab on load
	showTab(activeTab);

	// Set active button
	buttons.forEach((btn) => {
		btn.classList.toggle("active", btn.textContent.trim() === activeTab);
	});

	// Handle tab clicks
	buttons.forEach((btn) => {
		btn.addEventListener("click", () => {
			const tabName = btn.textContent.trim();

			buttons.forEach((b) => b.classList.remove("active"));
			btn.classList.add("active");

			showTab(tabName);

			// 🔥 Persist tab after reload
			window.location.hash = tabName;
		});
	});
});

document.addEventListener("DOMContentLoaded", function () {
	const sortBtn = document.querySelector(".sort-btn");
	const actionBtn = document.querySelector(".action-btn");
	const studentList = document.querySelector(".student-list");
	const selectAll = document.querySelector("#selectAll");
	let ascending = true;
	let allChecked = false;

	// ✅ Sort toggle (A–Z / Z–A)
	sortBtn.addEventListener("click", function () {
		const students = Array.from(studentList.querySelectorAll(".student-item"));
		students.sort((a, b) => {
			const lnameA = a.dataset.lname;
			const lnameB = b.dataset.lname;
			return ascending
				? lnameB.localeCompare(lnameA)
				: lnameA.localeCompare(lnameB);
		});
		studentList.innerHTML = "";
		students.forEach((student) => studentList.appendChild(student));
		ascending = !ascending;
		const icon = sortBtn.querySelector("i");
		if (ascending) {
			icon.classList.remove("fa-arrow-down-z-a");
			icon.classList.add("fa-arrow-down-a-z");
		} else {
			icon.classList.remove("fa-arrow-down-a-z");
			icon.classList.add("fa-arrow-down-z-a");
		}
	});

	// ✅ Header checkbox control
	selectAll.addEventListener("change", function () {
		const checkboxes = document.querySelectorAll(".student-checkbox");
		checkboxes.forEach((cb) => (cb.checked = this.checked));
		allChecked = this.checked;
	});

	// ✅ More button dropdown toggle (individual per student)
	document.addEventListener("click", function (e) {
		// Close all menus first
		document
			.querySelectorAll(".student-menu")
			.forEach((menu) => menu.classList.add("hidden"));

		// If a more-btn is clicked
		if (e.target.closest(".more-btn")) {
			const container = e.target.closest(".more-container");
			const menu = container.querySelector(".student-menu");
			menu.classList.toggle("hidden");
			e.stopPropagation();
		}
	});

	document.addEventListener("click", function (e) {
		const textContainer = document.querySelector(".text_message_container");

		// If the clicked element or its parent is .email-btn
		if (e.target.closest(".email-btn")) {
			textContainer.style.display = "grid";
		}
	});

	document.addEventListener("click", function (e) {
		const textContainer = document.querySelector(".text_message_container");

		// If the clicked element or its parent is .email-btn
		if (e.target.closest(".email-btn-close")) {
			textContainer.style.display = "none";
		}
	});

	document.addEventListener("click", function (e) {
		const emailBtn = e.target.closest(".email-btn");
		if (!emailBtn) return;

		// find the student-item that contains this button
		const studentItem = emailBtn.closest(".student-item");

		// extract data attributes
		const parentName = studentItem.dataset.parentName;
		const studentName = studentItem.dataset.studentName;
		const parentMobile = studentItem.dataset.parentMobile;

		// pass values to inputs
		document.querySelector(".parent_name").value = parentName;
		document.querySelector(".student").value = studentName;
		document.querySelector(".parent_mobile").value = parentMobile;
	});

	document
		.querySelector(".dropdown-item")
		.addEventListener("click", function (e) {
			e.preventDefault();

			const checkedStudents = document.querySelectorAll(
				".student-checkbox:checked"
			);

			if (checkedStudents.length === 0) {
				alert("Please select at least one student.");
				return;
			}

			let parentNames = [];
			let studentNames = [];
			let parentMobiles = [];

			checkedStudents.forEach((checkbox) => {
				const studentItem = checkbox.closest(".student-item");

				parentNames.push(studentItem.dataset.parentName);
				studentNames.push(studentItem.dataset.studentName);
				parentMobiles.push(studentItem.dataset.parentMobile);
			});

			// Populate inputs (comma-separated)
			document.querySelector(".parent_name").value = parentNames.join(", ");
			document.querySelector(".student").value = studentNames.join(", ");
			document.querySelector(".parent_mobile").value = parentMobiles.join(", ");

			// OPTIONAL: show messaging panel if hidden
			document.querySelector(".text_message_container").style.display = "block";
		});
});

document.addEventListener("DOMContentLoaded", () => {
	const actionBtn = document.querySelector(".action-btn");
	const dropdown = document.querySelector(".dropdown-menu-student");

	actionBtn.addEventListener("click", (e) => {
		e.stopPropagation();
		dropdown.style.display =
			dropdown.style.display === "block" ? "none" : "block";
	});

	// Close when clicking outside
	document.addEventListener("click", () => {
		dropdown.style.display = "none";
	});
});
document.addEventListener("DOMContentLoaded", function () {
	const buttons = document.querySelectorAll(".select-student-btn");

	const hiddenInput = document.getElementById("record_id");
	const studentIdDisplay = document.getElementById("display_student_id");
	const studentNameDisplay = document.getElementById("display_student_name");

	const firstInput = document.querySelector('input[name="first"]');
	const secondInput = document.querySelector('input[name="second"]');
	const thirdInput = document.querySelector('input[name="third"]');
	const fourthInput = document.querySelector('input[name="fourth"]');

	buttons.forEach((button) => {
		button.addEventListener("click", function () {
			// ✅ Correct dataset names
			const recordId = this.dataset.recordId;
			const studentId = this.dataset.studentId;
			const studentName = this.dataset.studentName;

			const first = this.dataset.first;
			const second = this.dataset.second;
			const third = this.dataset.third;
			const fourth = this.dataset.fourth;

			// Set hidden input
			hiddenInput.value = recordId;

			// Set display fields
			studentIdDisplay.textContent = studentId;
			studentNameDisplay.textContent = studentName;

			// Auto-fill grades (empty → blank)
			firstInput.value = first ?? "";
			secondInput.value = second ?? "";
			thirdInput.value = third ?? "";
			fourthInput.value = fourth ?? "";
		});
	});
});
