document.addEventListener('DOMContentLoaded', function() {

    // ===========================================================
    // 🔹 Element references
    // ===========================================================
    var viewProfileLink = document.getElementById('viewProfile');
    var profileSection = document.getElementById('profileSection');
    var menuItems = document.querySelectorAll('.menu li');
    var contentSection = document.querySelector('.content');
    var accountSection = document.querySelector('.account');
    var closeBtns = document.querySelectorAll('.closeProfile'); // ✅ all close buttons

    // ===========================================================
    // 🔹 Toggle visibility of main profile section
    // ===========================================================
    if (viewProfileLink && profileSection) {
        viewProfileLink.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent default link action

            // Toggle main profile section
            if (profileSection.style.display === 'none' || profileSection.style.display === '') {
                profileSection.style.display = 'grid';
            } else {
                profileSection.style.display = 'none';
            }

            // Mark "Profile" as active
            menuItems.forEach(function(item) {
                if (item.textContent.trim() === 'Profile') {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });

            // Show Profile content, hide Account section
            if (contentSection) contentSection.style.display = 'grid';
            if (accountSection) accountSection.style.display = 'none';
        });
    }

    // ===========================================================
    // 🔹 Menu active switch + show/hide sections
    // ===========================================================
    menuItems.forEach(function(item) {
        item.addEventListener('click', function() {
            // Remove active from all menu items
            menuItems.forEach(function(i) {
                i.classList.remove('active');
            });

            // Add active to clicked item
            this.classList.add('active');

            // Handle content visibility
            var label = this.textContent.trim();

            if (label === 'Password') {
                if (contentSection) contentSection.style.display = 'none';
                if (accountSection) accountSection.style.display = 'grid';
                // ⚠️ Keep profileSection visible (don't hide it)
            } 
            else if (label === 'Profile') {
                if (accountSection) accountSection.style.display = 'none';
                if (contentSection) contentSection.style.display = 'grid';
                if (profileSection) profileSection.style.display = 'grid';
            }
        });
    });

    // ===========================================================
    // 🔹 Close button logic (works for all .closeProfile buttons)
    // ===========================================================
    closeBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            // Hide the entire profile section
            if (profileSection) profileSection.style.display = 'none';

            // Set "Profile" as active
            menuItems.forEach(function(item) {
                if (item.textContent.trim() === 'Profile') {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });

            // Reset visible sections
            if (contentSection) contentSection.style.display = 'grid';
            if (accountSection) accountSection.style.display = 'none';
        });
    });
    
    // ===========================================================
    // 🔹 Profile Image Preview Feature
    // ===========================================================
    const profileInput = document.getElementById('profile_image');
    const profilePreview = document.getElementById('profilePreview');

    if (profileInput && profilePreview) {
        profileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate that it's an image
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file (JPG, PNG, etc).');
                    profileInput.value = ''; // reset input
                    return;
                }

                // Create a FileReader to preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Smooth fade-in effect
                    profilePreview.style.opacity = 0;
                    profilePreview.src = e.target.result;
                    setTimeout(() => {
                        profilePreview.style.transition = 'opacity 0.4s';
                        profilePreview.style.opacity = 1;
                    }, 100);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // ===========================================================
    // 🔹 Show / Hide Password Feature
    // ===========================================================
    const toggleButtons = document.querySelectorAll('.toggle-password');

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);

            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });

});
