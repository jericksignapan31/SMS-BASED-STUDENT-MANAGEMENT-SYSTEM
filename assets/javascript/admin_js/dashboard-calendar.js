document.addEventListener("DOMContentLoaded", () => {
    const calendarBody = document.getElementById("calendar-body");
    const monthYear = document.getElementById("monthYear");

    const today = new Date();
    const month = today.getMonth();
    const year = today.getFullYear();

    const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    monthYear.textContent = `${months[month]} ${year}`;

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    let date = 1;
    for (let i = 0; i < 5; i++) {
        let row = "<tr>";
        for (let j = 0; j < 7; j++) {
            if (i === 0 && j < firstDay) {
                row += "<td></td>";
            } else if (date > daysInMonth) {
                row += "<td></td>";
            } else {
                const isToday = date === today.getDate() &&
                    month === today.getMonth() &&
                    year === today.getFullYear();
                row += `<td class="${isToday ? 'today' : ''}">${date}</td>`;
                date++;
            }
        }
        row += "</tr>";
        calendarBody.innerHTML += row;
    }
});