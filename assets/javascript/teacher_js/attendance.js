document.addEventListener("DOMContentLoaded", function () {
	/* ================================
	   MARK ALL PRESENT
	================================ */
	const markAllBtn = document.getElementById("markAllPresent");
	if (markAllBtn) {
		markAllBtn.addEventListener("click", function () {
			document.querySelectorAll(".status").forEach((select) => {
				select.value = "Present";
			});
		});
	}

	/* ================================
	   LOAD ATTENDANCE SUMMARY
	================================ */
	function loadAttendanceSummary() {
		const container = document.querySelector(".attendance-container-view");
		if (!container) return;

		const sectionID = container.dataset.section;
		const subjectID = container.dataset.subject;

		fetch(
			`${BASE_URL}index.php/Teacher/Post/fetch_attendance_summary?section_ID=${sectionID}&subject_ID=${subjectID}`
		)
			.then((res) => res.text())
			.then((html) => {
				container.innerHTML = html;
			})
			.catch((err) => console.error("Summary load error:", err));
	}

	/* ================================
	   SAVE ATTENDANCE
	================================ */
	const saveBtn = document.getElementById("saveAttendance");
	if (!saveBtn) return;

	saveBtn.addEventListener("click", function () {
		const attendance = [];

		document.querySelectorAll(".attendance-row").forEach((row) => {
			attendance.push({
				student_ID: row.dataset.student,
				section_ID: row.querySelector(".section_ID").value,
				subject_ID: row.querySelector(".subject_ID").value,
				teacher_ID: row.querySelector(".teacher_ID").value,
				status: row.querySelector(".status").value,
			});
		});

		fetch(SAVE_ATTENDANCE_URL, {
			method: "POST",
			headers: {
				"Content-Type": "application/json",
				Accept: "application/json",
			},
			body: JSON.stringify({
				attendance: attendance,
				date: ATTENDANCE_DATE,
				[CSRF_NAME]: CSRF_HASH, // 🔴 REQUIRED
			}),
		})
			.then((res) => {
				if (!res.ok) {
					return res.text().then((t) => {
						throw new Error(t);
					});
				}
				return res.json();
			})
			.then((data) => {
				alert(data.message);
				if (data.status === "success") {
					loadAttendanceSummary();
				}
			})
			.catch((err) => {
				console.error("Save error:", err);
			});
	});

	/* ================================
	   LOAD SUMMARY ON PAGE LOAD
	================================ */
	loadAttendanceSummary();
});
