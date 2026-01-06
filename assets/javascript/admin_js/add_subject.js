document.addEventListener("DOMContentLoaded", function () {
	const addBtn = document.querySelector(".action-icon.add_subject.tooltip-container");
	const closeBtn = document.querySelector(".action-icon.close_add_subject_btn.tooltip-container");
	const updateBtns = document.querySelectorAll(".edit");
	const closeUpdateBtns = document.querySelectorAll(".action-icon.update.tooltip-container");
	const addContainer = document.querySelector(".group_add_subject_container");
	const updateContainer = document.querySelector(".group_update_subject_container");

	const departmentSelect = document.getElementById("department");
	const hiddenDeptInput = document.getElementById("selected_department_id");
	const deptNameDisplay = document.getElementById("deptNameDisplay"); // 🆕 span in <h4>

	function ensureGrid(panel) {
		const cs = getComputedStyle(panel);
		if (!cs.gridTemplateColumns || cs.gridTemplateColumns === "none") {
			panel.style.gridTemplateColumns = "repeat(2, minmax(0, 1fr))";
			panel.style.gap = "12px";
		}
	}
	function show(panel) {
		if (panel) {
			panel.style.display = "grid";
			ensureGrid(panel);
		}
	}
	function hide(panel) {
		if (panel) panel.style.display = "none";
	}
	function hideUpdateContainer() {
		hide(updateContainer);
	}
	window.hideUpdateContainer = hideUpdateContainer;

	// === Show Add Subject panel ===
	if (addBtn && addContainer) {
		addBtn.addEventListener("click", function (e) {
			e.preventDefault();

			const selectedDept = departmentSelect ? departmentSelect.value : "";
			const selectedDeptName =
				departmentSelect.options[departmentSelect.selectedIndex]?.text || "";

			if (!selectedDept) {
				alert("Please select a department first.");
				return;
			}

			// 🆕 Set hidden ID and display name
			if (hiddenDeptInput) hiddenDeptInput.value = selectedDept;
			if (deptNameDisplay) deptNameDisplay.textContent = selectedDeptName;

			show(addContainer);
			hideUpdateContainer();
		});
	}

	// === Close Add Subject panel ===
	if (closeBtn) {
		closeBtn.addEventListener("click", function (e) {
			e.preventDefault();
			hide(addContainer);
			hideUpdateContainer();
		});
	}

	// === Show Update panel ===
	updateBtns.forEach(function (btn) {
		btn.addEventListener("click", function (e) {
			e.preventDefault();
			show(updateContainer);
			hide(addContainer);

			const id = btn.dataset.id || "";
			if (typeof window.onSubjectEdit === "function") {
				window.onSubjectEdit(id, btn);
			}
		});
		btn.addEventListener("keydown", function (e) {
			if (e.key === "Enter" || e.key === " ") {
				e.preventDefault();
				btn.click();
			}
		});
	});

	// === Close Update panel ===
	closeUpdateBtns.forEach(function (btn) {
		btn.addEventListener("click", function (e) {
			e.preventDefault();
			hideUpdateContainer();
		});
		btn.addEventListener("keydown", function (e) {
			if (e.key === "Enter" || e.key === " ") {
				e.preventDefault();
				hideUpdateContainer();
			}
		});
	});
});
