document.addEventListener("DOMContentLoaded", function () {
	const addBtn = document.querySelector(".action-icon.add_department.tooltip-container");
	const closeBtn = document.querySelector(
		".action-icon.close_add_department_btn.tooltip-container"
	);
	const updateBtns = document.querySelectorAll(".edit");
	const closeUpdateBtns = document.querySelectorAll(
		".action-icon.update.tooltip-container"
	); // FIXED selector

	const addContainer = document.querySelector(".group_add_department_container");
	const updateContainer = document.querySelector(
		".group_update_subject_container"
	);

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

	// === NEW: dedicated function to hide the update container ===
	function hideUpdateContainer() {
		hide(updateContainer);
	}
	// (Optional) expose for use elsewhere
	window.hideUpdateContainer = hideUpdateContainer;

	if (addBtn && addContainer) {
		addBtn.addEventListener("click", function (e) {
			e.preventDefault();
			show(addContainer);
			hideUpdateContainer();
		});
	}

	if (closeBtn) {
		closeBtn.addEventListener("click", function (e) {
			e.preventDefault();
			hide(addContainer);
			hideUpdateContainer();
		});
	}

	// Show UPDATE panel on any .edit click and call onSubjectEdit(id, el)
	updateBtns.forEach(function (btn) {
		btn.addEventListener("click", function (e) {
			e.preventDefault();
			show(updateContainer);
			hide(addContainer);

			const id = btn.dataset.id || ""; // set via data-id on the element
			if (typeof window.onSubjectEdit === "function") {
				window.onSubjectEdit(id, btn); // your custom handler
			}
		});

		// Keyboard support for anchors without href
		btn.addEventListener("keydown", function (e) {
			if (e.key === "Enter" || e.key === " ") {
				e.preventDefault();
				btn.click();
			}
		});
	});

	// Close buttons for UPDATE panel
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
