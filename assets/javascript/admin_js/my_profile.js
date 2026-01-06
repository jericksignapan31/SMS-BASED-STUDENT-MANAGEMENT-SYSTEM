document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".tab-button");
    const group2 = document.querySelector(".group-2");
    const group3 = document.querySelector(".group-3");
    const group4 = document.querySelector(".group-4");

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            // Remove "active" from all
            buttons.forEach(btn => btn.classList.remove("active"));
            // Add "active" to clicked one
            this.classList.add("active");

            if (this.id === "btn1") {
                group2.style.display = "block";
                group3.style.display = "none";
                group4.style.display = "none";
            } else if (this.id === "btn2") {
                group2.style.display = "none";
                group3.style.display = "block";
                group4.style.display = "none";
            } else if (this.id === "btn3") {
                group2.style.display = "none";
                group3.style.display = "none";
                group4.style.display = "block";
            }
        });
    });
});

function disableCtrlV(e) {
    // Disable Ctrl+V
    if (e.ctrlKey && (e.key === 'v' || e.key === 'V')) {
        e.preventDefault();
        return false;
    }
}