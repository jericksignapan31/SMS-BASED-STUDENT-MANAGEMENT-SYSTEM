// assets/javascript/admin_js/student_enlistment.js
(() => {
	"use strict";

	// --- Read embedded JSON from the page ---
	const studentsEl = document.getElementById("students-json");
	let students = [];
	try {
		students = studentsEl ? JSON.parse(studentsEl.textContent) : [];
	} catch (e) {
		console.error("Invalid students JSON:", e);
		students = [];
	}


	// --- Build index by student_id ---
	const indexById = new Map();
	for (const s of students) {
		const id = (s.student_id ?? s.Student_ID ?? "").toString().trim();
		if (id) indexById.set(id, s);
	}

	const $ = (id) => document.getElementById(id);

	// --- form action toggling ---
	const form = document.getElementById("student-form");
	const ACTION_ADD = form?.dataset.actionAdd || form?.getAttribute("action");
	const ACTION_ENROLL_OLD = form?.dataset.actionEnrollOld;
	const isExistingInput = document.getElementById("is_existing");
	const studentEntityInput = document.getElementById("student_entity_id"); // NEW

	function setFormAction(found) {
		if (!form) return;
		form.setAttribute("action", found ? ACTION_ENROLL_OLD : ACTION_ADD);
		if (isExistingInput) isExistingInput.value = found ? "1" : "0";
	}

	// --- Submit button helpers ---
	const submitBtn = document.getElementById("submit-btn");
	function setSubmitEnabled(enabled, label) {
		if (!submitBtn) return;
		submitBtn.disabled = !enabled;
		submitBtn.textContent = label || "Submit";
	}

	// --- status badge in Student ID input ---
	const studentIdStatus = document.getElementById("student_id_status");
	function showEnrolledStatus(show) {
		if (!studentIdStatus) return;
		if (show) {
			studentIdStatus.textContent =
				"This student is already enrolled in the current school year";
			studentIdStatus.style.display = "inline-block";
		} else {
			studentIdStatus.textContent = "";
			studentIdStatus.style.display = "none";
		}
	}

	// Ensure the option exists in a <select>, then select it (works even if dropdowns are empty)
	function setSelectOrInsert(selectId, value, label) {
		const el = $(selectId);
		if (!el || value == null || value === "") return;

		const v = String(value).trim();
		let opt = Array.from(el.options).find(
			(o) =>
				String(o.value).trim() === v ||
				o.textContent.trim().toLowerCase() === v.toLowerCase()
		);

		if (!opt) {
			opt = document.createElement("option");
			opt.value = v;
			opt.textContent = label ?? v;
			opt.setAttribute("data-temp-option", "1");
			el.appendChild(opt);
		}
		el.value = opt.value;

		// Sync hidden "*_name" fields if present
		const hiddenMap = {
			province: "province_name",
			city: "city_name",
			barangay: "barangay_name",
			parent_province: "parent_province_name",
			parent_city: "parent_city_name",
			parent_barangay: "parent_barangay_name",
		};
		const hiddenId = hiddenMap[selectId];
		if (hiddenId) {
			const hidden = $(hiddenId);
			if (hidden) hidden.value = opt.textContent;
		}
	}

	// Reset a select to placeholder and remove any temp options we added
	function resetSelect(selectId) {
		const el = $(selectId);
		if (!el) return;
		el.querySelectorAll('option[data-temp-option="1"]').forEach((o) =>
			o.remove()
		);
		el.value = ""; // back to placeholder
	}

	function clearForm() {
		const fields = [
			"fname",
			"lname",
			"mname",
			"birthdate",
			"parent_gardian",
			"parent_gardian_contact_no",
			"parent_gardian_contact_email",
		];
		fields.forEach((id) => {
			const el = $(id);
			if (el) el.value = "";
		});

		const suffix = $("suffix");
		if (suffix) suffix.value = "";

		document
			.querySelectorAll('input[name="gender"]')
			.forEach((r) => (r.checked = false));

		resetSelect("province");
		resetSelect("city");
		resetSelect("barangay");
		const street = document.querySelector('input[name="street"]');
		if (street) street.value = "";
		["province_name", "city_name", "barangay_name"].forEach((id) => {
			const el = $(id);
			if (el) el.value = "";
		});

		resetSelect("grade_lvl");
		resetSelect("section");

		resetSelect("parent_province");
		resetSelect("parent_city");
		resetSelect("parent_barangay");
		const pStreet = document.querySelector('input[name="parent_street"]');
		if (pStreet) pStreet.value = "";
		[
			"parent_province_name",
			"parent_city_name",
			"parent_barangay_name",
		].forEach((id) => {
			const el = $(id);
			if (el) el.value = "";
		});

		// Hide status + mark as new record + restore default action + enable submit
		showEnrolledStatus(false);
		setFormAction(false);
		setSubmitEnabled(true, "Submit");

		// NEW: clear the hidden student_entity_id
		if (studentEntityInput) studentEntityInput.value = "";
	}

	function fillForm(s) {
		$("fname").value = s.fname ?? "";
		$("lname").value = s.lname ?? "";
		$("mname").value = s.mname ?? "";
		$("suffix").value = s.suffix ?? "";
		$("birthdate").value = s.birthdate ? String(s.birthdate).slice(0, 10) : "";

		if (s.gender) {
			document.querySelectorAll('input[name="gender"]').forEach((r) => {
				r.checked = r.value.toLowerCase() === String(s.gender).toLowerCase();
			});
		}

		setSelectOrInsert("province", s.province, s.province_label ?? s.province);
		setSelectOrInsert("city", s.city, s.city_label ?? s.city);
		setSelectOrInsert("barangay", s.barangay, s.barangay_label ?? s.barangay);
		const street = document.querySelector('input[name="street"]');
		if (street) street.value = s.street ?? "";

		$("parent_gardian").value = s.parent_gardian ?? "";
		$("parent_gardian_contact_no").value = s.parent_gardian_contact_no ?? "";
		$("parent_gardian_contact_email").value =
			s.parent_gardian_contact_email ?? "";

		setSelectOrInsert(
			"parent_province",
			s.parent_province,
			s.parent_province_label ?? s.parent_province
		);
		setSelectOrInsert(
			"parent_city",
			s.parent_city,
			s.parent_city_label ?? s.parent_city
		);
		setSelectOrInsert(
			"parent_barangay",
			s.parent_barangay,
			s.parent_barangay_label ?? s.parent_barangay
		);
		const pStreet = document.querySelector('input[name="parent_street"]');
		if (pStreet) pStreet.value = s.parent_street ?? "";

		// NEW: set hidden student_entity_id when we found a record
		if (studentEntityInput) {
			studentEntityInput.value = s.student_entity_id ?? "";
		}

		// Enrolled status -> badge + submit toggle + action switch
		const enrolled = String(s.is_enrolled_current_sy ?? "0") === "1";
		showEnrolledStatus(enrolled);

		if (enrolled) {
			// Already enrolled this SY: disable submit, keep default action (Add) to be safe
			setFormAction(false);
			setSubmitEnabled(false, "Already Enrolled");
		} else {
			// Old student not yet enrolled this SY: enable submit and switch to enroll_old_Student
			setFormAction(true);
			setSubmitEnabled(true, "Submit");
		}
	}

	const studentIdInput = $("student_id");

	function tryFill() {
		if (!studentIdInput) return;
		const key = studentIdInput.value.trim();

		if (!key) {
			clearForm();
			return;
		}

		const s = indexById.get(key);
		if (s) {
			fillForm(s); // decides enable/disable + action
		} else {
			clearForm(); // new student path -> enabled submit, Add_Student action
		}
	}

	// Re-apply after your async address loader finishes (if you use one)
	document.addEventListener("geo:loaded", tryFill);

	if (studentIdInput) {
		studentIdInput.addEventListener("blur", tryFill);
		studentIdInput.addEventListener("change", tryFill);
		studentIdInput.addEventListener("keyup", (e) => {
			if (e.key === "Enter") tryFill();
		});

		document.addEventListener("DOMContentLoaded", () => {
			if (studentIdInput.value.trim()) tryFill();
		});
	}
})();
