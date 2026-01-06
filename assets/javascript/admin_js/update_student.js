document.addEventListener("DOMContentLoaded", function () {
    // Student Address
    const provinceSelect = document.getElementById("province");
    const citySelect = document.getElementById("city");
    const barangaySelect = document.getElementById("barangay");

    const selectedProvince = document.getElementById("selectedProvince").value;
    const selectedCity = document.getElementById("selectedCity").value;
    const selectedBarangay = document.getElementById("selectedBarangay").value;

    const sortByName = (a, b) => a.name.localeCompare(b.name);

    function populateOptions(endpoint, selectElement, placeholder, selectedValue = null) {
        return fetch(endpoint)
            .then(res => res.json())
            .then(data => {
                selectElement.innerHTML = `<option value="">${placeholder}</option>`;
                data.sort(sortByName).forEach(item => {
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

    provinceSelect.addEventListener("change", function () {
        const provinceCode = this.value;
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById("province_name").value = selectedOption.getAttribute("data-name");

        populateOptions(`https://psgc.gitlab.io/api/provinces/${provinceCode}/cities-municipalities/`, citySelect, "Select City/Municipality", selectedCity)
            .then(() => {
                if (selectedCity) {
                    const cityOption = Array.from(citySelect.options).find(opt => opt.text === selectedCity);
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

    citySelect.addEventListener("change", function () {
        const cityCode = this.value;
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById("city_name").value = selectedOption.getAttribute("data-name");

        populateOptions(`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays/`, barangaySelect, "Select Barangay", selectedBarangay)
            .then(() => {
                if (selectedBarangay) {
                    const brgyOption = Array.from(barangaySelect.options).find(opt => opt.text === selectedBarangay);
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
        document.getElementById("barangay_name").value = selectedOption.getAttribute("data-name");
    });

    if (selectedProvince) {
        populateOptions("https://psgc.gitlab.io/api/provinces/", provinceSelect, "Select Province", selectedProvince)
            .then(() => {
                const provOption = Array.from(provinceSelect.options).find(opt => opt.text === selectedProvince);
                if (provOption) {
                    provinceSelect.value = provOption.value;
                    provinceSelect.dispatchEvent(new Event("change"));
                }
            });
    } else {
        populateOptions("https://psgc.gitlab.io/api/provinces/", provinceSelect, "Select Province");
    }

    // Parent/Guardian Address
    const parentProvince = document.getElementById("parent_province");
    const parentCity = document.getElementById("parent_city");
    const parentBarangay = document.getElementById("parent_barangay");

    const parentSelectedProvince = document.getElementById("selectedParentProvince").value;
    const parentSelectedCity = document.getElementById("selectedParentCity").value;
    const parentSelectedBarangay = document.getElementById("selectedParentBarangay").value;

    function populateParentOptions(endpoint, selectElement, placeholder, selectedValue = null) {
        return fetch(endpoint)
            .then(res => res.json())
            .then(data => {
                selectElement.innerHTML = `<option value="">${placeholder}</option>`;
                data.sort(sortByName).forEach(item => {
                    const option = document.createElement("option");
                    option.value = item.code;
                    option.text = item.name;
                    option.setAttribute("data-name", item.name);

                    if (selectedValue && item.name === selectedValue) {
                        option.selected = true;
                        if (selectElement.id === "parent_province") {
                            document.getElementById("parent_province_name").value = item.name;
                        } else if (selectElement.id === "parent_city") {
                            document.getElementById("parent_city_name").value = item.name;
                        } else if (selectElement.id === "parent_barangay") {
                            document.getElementById("parent_barangay_name").value = item.name;
                        }
                    }

                    selectElement.appendChild(option);
                });
            });
    }

    parentProvince.addEventListener("change", function () {
        const provinceCode = this.value;
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById("parent_province_name").value = selectedOption.getAttribute("data-name");

        populateParentOptions(`https://psgc.gitlab.io/api/provinces/${provinceCode}/cities-municipalities/`, parentCity, "Select City/Municipality", parentSelectedCity)
            .then(() => {
                if (parentSelectedCity) {
                    const cityOption = Array.from(parentCity.options).find(opt => opt.text === parentSelectedCity);
                    if (cityOption) {
                        parentCity.value = cityOption.value;
                        parentCity.dispatchEvent(new Event("change"));
                    }
                }
            });

        parentBarangay.innerHTML = "<option value=''>Select Barangay</option>";
        document.getElementById("parent_city_name").value = "";
        document.getElementById("parent_barangay_name").value = "";
    });

    parentCity.addEventListener("change", function () {
        const cityCode = this.value;
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById("parent_city_name").value = selectedOption.getAttribute("data-name");

        populateParentOptions(`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays/`, parentBarangay, "Select Barangay", parentSelectedBarangay)
            .then(() => {
                if (parentSelectedBarangay) {
                    const brgyOption = Array.from(parentBarangay.options).find(opt => opt.text === parentSelectedBarangay);
                    if (brgyOption) {
                        parentBarangay.value = brgyOption.value;
                        parentBarangay.dispatchEvent(new Event("change"));
                    }
                }
            });

        document.getElementById("parent_barangay_name").value = "";
    });

    parentBarangay.addEventListener("change", function () {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById("parent_barangay_name").value = selectedOption.getAttribute("data-name");
    });

    if (parentSelectedProvince) {
        populateParentOptions("https://psgc.gitlab.io/api/provinces/", parentProvince, "Select Province", parentSelectedProvince)
            .then(() => {
                const provOption = Array.from(parentProvince.options).find(opt => opt.text === parentSelectedProvince);
                if (provOption) {
                    parentProvince.value = provOption.value;
                    parentProvince.dispatchEvent(new Event("change"));
                }
            });
    } else {
        populateParentOptions("https://psgc.gitlab.io/api/provinces/", parentProvince, "Select Province");
    }
});
