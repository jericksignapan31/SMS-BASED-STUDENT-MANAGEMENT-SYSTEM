document.addEventListener('DOMContentLoaded', function () {
    const sectionInput = document.querySelector('#section');

    if (sectionInput) {
        sectionInput.addEventListener('blur', function () {
            this.value = this.value.toLowerCase().replace(/\b\w/g, function (char) {
                return char.toUpperCase();
            });
        });
    }
});