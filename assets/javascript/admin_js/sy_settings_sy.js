document.addEventListener("DOMContentLoaded", function () {
    const currentYear = new Date().getFullYear();
    const endYear = 2035;

    const syFrom = document.getElementById("sy_from");
    const syTo = document.getElementById("sy_to");

    // Reset and repopulate syFrom
    syFrom.innerHTML = '<option value="" disabled selected>From</option>';
    syTo.innerHTML = '<option value="" disabled selected>To</option>';

    for (let year = currentYear; year <= endYear; year++) {
        const fromOption = document.createElement("option");
        fromOption.value = year;
        fromOption.textContent = year;
        syFrom.appendChild(fromOption);
    }

    // Function to update syTo based on syFrom selection
    function updateSyTo(startYear) {
        syTo.innerHTML = '<option value="" disabled selected>To</option>';
        let autoSelectYear = startYear + 1; // default auto select = next year

        for (let year = startYear; year <= endYear; year++) {
            const toOption = document.createElement("option");
            toOption.value = year;
            toOption.textContent = year;

            if (year === autoSelectYear) {
                toOption.selected = true; // auto select next year
            }

            syTo.appendChild(toOption);
        }
    }

    // Event listener: when "From" changes, update "To"
    syFrom.addEventListener("change", function () {
        const selectedFrom = parseInt(this.value, 10);
        updateSyTo(selectedFrom);
    });

    // Populate no_of_students_per_room dropdown
    const studentSelect = document.getElementById("no_of_students_per_room");
    if (studentSelect) {
        studentSelect.innerHTML = '<option value="" disabled selected>-- Select --</option>';
        for (let i = 1; i <= 100; i++) {
            const option = document.createElement("option");
            option.value = i;
            option.textContent = i;
            studentSelect.appendChild(option);
        }
    }
});