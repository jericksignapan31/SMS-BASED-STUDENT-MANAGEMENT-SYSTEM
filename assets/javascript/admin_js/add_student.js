document.addEventListener("DOMContentLoaded", function () {
	const provinceSelect = document.getElementById("province");
	const citySelect = document.getElementById("city");
	const barangaySelect = document.getElementById("barangay");

	const parent_provinceSelect = document.getElementById("parent_province");
	const parent_citySelect = document.getElementById("parent_city");
	const parent_barangaySelect = document.getElementById("parent_barangay");

	const selectedProvince = document.getElementById("selectedProvince")?.value;
	const selectedCity = document.getElementById("selectedCity")?.value;
	const selectedBarangay = document.getElementById("selectedBarangay")?.value;

	const sortByName = (a, b) => a.name.localeCompare(b.name);

	function populateOptions(
		endpoint,
		selectElement,
		placeholder,
		selectedValue = null
	) {
		return fetch(endpoint)
			.then((res) => res.json())
			.then((data) => {
				selectElement.innerHTML = `<option value="">${placeholder}</option>`;
				data.sort(sortByName).forEach((item) => {
					const option = document.createElement("option");
					option.value = item.code;
					option.text = item.name;
					option.setAttribute("data-name", item.name);

					if (selectedValue && item.name === selectedValue) {
						option.selected = true;

						if (selectElement.id === "province") {
							document.getElementById("province_name").value = item.name;
						} else if (selectElement.id === "city") {
							document.getElementById("city_name").value = item.name;
						} else if (selectElement.id === "barangay") {
							document.getElementById("barangay_name").value = item.name;
						}
					}

					selectElement.appendChild(option);
				});
			});
	}

	// Province → City
	provinceSelect.addEventListener("change", function () {
		const provinceCode = this.value;
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("province_name").value =
			selectedOption.getAttribute("data-name");

		populateOptions(
			`https://psgc.gitlab.io/api/provinces/${provinceCode}/cities-municipalities/`,
			citySelect,
			"Select City/Municipality",
			selectedCity
		).then(() => {
			// Auto-trigger city change if editing
			if (selectedCity) {
				const cityOption = Array.from(citySelect.options).find(
					(opt) => opt.text === selectedCity
				);
				if (cityOption) {
					citySelect.value = cityOption.value;
					citySelect.dispatchEvent(new Event("change"));
				}
			}
		});

		barangaySelect.innerHTML = "<option value=''>Select Barangay</option>";
		document.getElementById("city_name").value = "";
		document.getElementById("barangay_name").value = "";
	});

	// City → Barangay
	citySelect.addEventListener("change", function () {
		const cityCode = this.value;
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("city_name").value =
			selectedOption.getAttribute("data-name");

		populateOptions(
			`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays/`,
			barangaySelect,
			"Select Barangay",
			selectedBarangay
		).then(() => {
			if (selectedBarangay) {
				const brgyOption = Array.from(barangaySelect.options).find(
					(opt) => opt.text === selectedBarangay
				);
				if (brgyOption) {
					barangaySelect.value = brgyOption.value;
					barangaySelect.dispatchEvent(new Event("change"));
				}
			}
		});

		document.getElementById("barangay_name").value = "";
	});

	barangaySelect.addEventListener("change", function () {
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("barangay_name").value =
			selectedOption.getAttribute("data-name");
	});

	// Trigger loading if editing existing data
	if (selectedProvince) {
		populateOptions(
			"https://psgc.gitlab.io/api/provinces/",
			provinceSelect,
			"Select Province",
			selectedProvince
		).then(() => {
			const provOption = Array.from(provinceSelect.options).find(
				(opt) => opt.text === selectedProvince
			);
			if (provOption) {
				provinceSelect.value = provOption.value;
				provinceSelect.dispatchEvent(new Event("change"));
			}
		});
	} else {
		// Just load provinces normally
		populateOptions(
			"https://psgc.gitlab.io/api/provinces/",
			provinceSelect,
			"Select Province"
		);
	}

	// Parent logic (if needed, same structure)
	populateOptions(
		"https://psgc.gitlab.io/api/provinces/",
		parent_provinceSelect,
		"Select Province"
	);

	parent_provinceSelect.addEventListener("change", function () {
		const provinceCode = this.value;
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("parent_province_name").value =
			selectedOption.getAttribute("data-name");

		populateOptions(
			`https://psgc.gitlab.io/api/provinces/${provinceCode}/cities-municipalities/`,
			parent_citySelect,
			"Select City/Municipality"
		);
		parent_barangaySelect.innerHTML =
			"<option value=''>Select Barangay</option>";
		document.getElementById("parent_city_name").value = "";
		document.getElementById("parent_barangay_name").value = "";
	});

	parent_citySelect.addEventListener("change", function () {
		const cityCode = this.value;
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("parent_city_name").value =
			selectedOption.getAttribute("data-name");

		populateOptions(
			`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays/`,
			parent_barangaySelect,
			"Select Barangay"
		);
		document.getElementById("parent_barangay_name").value = "";
	});

	parent_barangaySelect.addEventListener("change", function () {
		const selectedOption = this.options[this.selectedIndex];
		document.getElementById("parent_barangay_name").value =
			selectedOption.getAttribute("data-name");
	});
});
