// ===============================
// Toggle Schedule View
// ===============================
function toggleSchedule() {
    const scheduleContainer = document.getElementById("scheduleContainer");
    const assignmentContainer = document.getElementById("assignmentTable");
    const btn = document.getElementById("toggleScheduleBtn");

    if (!scheduleContainer || !btn) {
        console.error("toggleSchedule(): Missing element(s)");
        return;
    }

    const isHidden =
        scheduleContainer.style.display === "none" ||
        scheduleContainer.style.display === "";

    if (isHidden) {
        scheduleContainer.style.display = "grid"; // ✅ more stable than "block"
        assignmentContainer.style.display = "none";
        btn.textContent = "📅 Hide Schedule";
    } else {
        scheduleContainer.style.display = "none";
        assignmentContainer.style.display = "block";
        btn.textContent = "📅 View Schedule";
    }
}

// ===============================
// Edit Modal Functions
// ===============================
function openEditModal(el) {
	const row = el.closest("tr");
	if (!row) return;

	const schedID = row.dataset.schedId;
	const gradeLevel = row.dataset.gradeLevel;
	const subjectID = row.dataset.subjectId;
	const departmentID = row.dataset.departmentId;
	const teacherID = row.dataset.teacherId; // Current selected teacher
	const timeStart = row.dataset.timeStart;
	const timeEnd = row.dataset.timeEnd;
	const day = row.dataset.day;

	document.getElementById("sched_ID").value = schedID;
	document.getElementById("grade_level").value = gradeLevel;

	// Subject dropdown
	const subjectSelect = document.getElementById("subject_Name");
	subjectSelect.value = subjectID;

	// Teacher dropdown
	const teacherSelect = document.getElementById("teacher_Name");
	teacherSelect.innerHTML = '<option value="">-- Select Teacher --</option>';

	if (teachersByDept[departmentID]) {
		teachersByDept[departmentID].forEach((t) => {
			const opt = document.createElement("option");
			opt.value = t.teacher_id; // ✅ Use ID, not name
			const fullname =
				t.fname +
				(t.mname ? " " + t.mname[0].toUpperCase() + "." : "") +
				" " +
				t.lname +
				(t.suffix ? " " + t.suffix : "");
			opt.textContent = fullname;
			teacherSelect.appendChild(opt);
		});
	}

	// Set selected teacher by ID
	teacherSelect.value = teacherID;

	// Time inputs
	document.getElementById("time_start").value = timeStart;
	document.getElementById("time_end").value = timeEnd;

	// Day multi-select
	const daySelect = document.getElementById("day");
	const selectedDays = day.split("/").map((d) => d.trim());
	[...daySelect.options].forEach((opt) => {
		opt.selected = selectedDays.includes(opt.value);
	});

	// Show modal
	document.getElementById("editModal").style.display = "grid";
}

function closeEditModal() {
	document.getElementById("editModal").style.display = "none";
}
