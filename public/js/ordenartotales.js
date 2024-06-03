
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('movetotal');
    const headers = table.querySelectorAll('th');
    let sortOrder = {}; // Almacena el estado de orden de cada columna

    headers.forEach((header, index) => {
        header.addEventListener('click', () => {
            const isAscending = sortOrder[index] || false;
            sortTableByColumn(table, index, !isAscending);
            sortOrder[index] = !isAscending; // Alterna el estado de orden
        });
    });

    function sortTableByColumn(table, column, asc = true) {
        const dirModifier = asc ? 1 : -1;
        const tBody = table.tBodies[0];
        const rows = Array.from(tBody.querySelectorAll('tr'));

        const sortedRows = rows.sort((a, b) => {
            const aColText = a.querySelector(`td:nth-child(${column + 1})`).textContent.trim();
            const bColText = b.querySelector(`td:nth-child(${column + 1})`).textContent.trim();

            const aColNumber = parseFloat(aColText.replace(/,/g, '')) || aColText;
            const bColNumber = parseFloat(bColText.replace(/,/g, '')) || bColText;

            if (aColNumber > bColNumber) {
                return 1 * dirModifier;
            } else if (aColNumber < bColNumber) {
                return -1 * dirModifier;
            } else {
                return 0;
            }
        });

        while (tBody.firstChild) {
            tBody.removeChild(tBody.firstChild);
        }

        tBody.append(...sortedRows);

        table.querySelectorAll('th').forEach(th => th.classList.remove('th-sort-asc', 'th-sort-desc'));
        table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('th-sort-asc', asc);
        table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('th-sort-desc', !asc);
    }
});