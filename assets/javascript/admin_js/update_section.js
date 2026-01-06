document.addEventListener('DOMContentLoaded', function () {
    // Handle Edit button click
    document.querySelectorAll('.action-icon.edit').forEach(function (editBtn) {
        editBtn.addEventListener('click', function (e) {
            e.preventDefault();

            const sectionID = this.getAttribute('data-section-id');
            const sectionName = this.getAttribute('data-section-name');
            const gradeLevel = this.getAttribute('data-grade-level');
            const enrolledCount = parseInt(this.getAttribute('data-enrolled-count'), 10);

            if (enrolledCount > 0) {
                alert("This section cannot be updated because it already has enrolled student/s. Please transfer all students to another section before making any changes.");
                return;
            }

            // Fill the form fields
            document.getElementById('sectionID').value = sectionID;
            document.getElementById('section').value = sectionName;
            document.getElementById('gLevel').value = gradeLevel;

            // Show the update form
            const updateSectionDiv = document.querySelector('.group_update_section');
            if (updateSectionDiv) {
                updateSectionDiv.style.display = 'flex';
                updateSectionDiv.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Handle Cancel button click
    const cancelBtn = document.querySelector('.cancel-btn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            const updateSectionDiv = document.querySelector('.group_update_section');
            if (updateSectionDiv) {
                updateSectionDiv.style.display = 'none';
            }
        });
    }

    // Capitalize first letter of each word before submitting form
    const form = document.querySelector('form[action*="update_Section"]');
    const sectionInput = document.getElementById('section');

    if (form && sectionInput) {
        form.addEventListener('submit', function () {
            sectionInput.value = sectionInput.value.replace(/\b\w/g, function (char) {
                return char.toUpperCase();
            });
        });
    }
});
