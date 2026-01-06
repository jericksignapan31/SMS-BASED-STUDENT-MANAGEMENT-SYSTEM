// section-filter.js

document.addEventListener("DOMContentLoaded", function () {
	const gradeSelect = document.getElementById("grade_lvl");
	const sectionSelect = document.getElementById("section");

	const allSectionOptions = Array.from(
		sectionSelect.querySelectorAll("option[data-grade]")
	);

	function filterSectionsByGrade(grade) {
		sectionSelect.innerHTML = "";

		if (!grade) {
			const opt = document.createElement("option");
			opt.value = "";
			opt.textContent = "No section available for selected grade level";
			sectionSelect.appendChild(opt);
			return;
		}

		const filtered = allSectionOptions
			.filter((opt) => opt.dataset.grade === grade)
			.sort((a, b) => a.textContent.localeCompare(b.textContent));

		if (filtered.length === 0) {
			const opt = document.createElement("option");
			opt.value = "";
			opt.textContent = "No section available for selected grade level";
			sectionSelect.appendChild(opt);
		} else {
			filtered.forEach((opt, i) => {
				const newOpt = opt.cloneNode(true);
				if (i === 0) newOpt.selected = true;
				sectionSelect.appendChild(newOpt);
			});
		}
	}

	gradeSelect.addEventListener("change", function () {
		filterSectionsByGrade(this.value);
	});

	if (gradeSelect.value) {
		filterSectionsByGrade(gradeSelect.value);
	} else {
		filterSectionsByGrade("");
	}
});
