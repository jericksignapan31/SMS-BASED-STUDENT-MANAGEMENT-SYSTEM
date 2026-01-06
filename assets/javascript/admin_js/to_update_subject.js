document.addEventListener('DOMContentLoaded', function() {
            // Get all edit buttons
            const editButtons = document.querySelectorAll('.edit');

            // Get update form elements
            const updateForm = document.getElementById('update-form');
            const updatingSubjectName = document.getElementById('updating-subject-name');
            const subIdInput = document.getElementById('sub_id');
            const subNameInput = document.getElementById('update_sub_name');
            const gradeLevelSelect = document.getElementById('update_grade_lvl');

            // Add click event to each edit button
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Get data attributes
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const grade = this.getAttribute('data-grade');

                    // Debug output to console
                    console.log('Editing subject:', {
                        id,
                        name,
                        grade
                    });

                    // Populate the form
                    if (updatingSubjectName) updatingSubjectName.textContent = name;
                    if (subIdInput) subIdInput.value = id;
                    if (subNameInput) subNameInput.value = name;

                    // Set the selected grade
                    if (gradeLevelSelect) {
                        for (let i = 0; i < gradeLevelSelect.options.length; i++) {
                            gradeLevelSelect.options[i].selected = (gradeLevelSelect.options[i].value === grade);
                        }
                    }

                    // Update form action with ID
                    if (updateForm) {
                        updateForm.action = `<?= base_url('Update_Subject/') ?>${id}`;
                        console.log('Form action set to:', updateForm.action);
                    }
                });
            });
        });