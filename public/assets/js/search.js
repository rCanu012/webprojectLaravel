const searchBar = document.getElementById("search-bar");
const searchBtn = document.getElementById("search-btn");

searchBtn.addEventListener("click", function() {
    const raws = document.querySelectorAll(".ticket-table tbody tr");

    for (let i = 0; i < raws.length; i++) {
        const searchValue = searchBar.value.toLowerCase().replace(/[\s,]/g, "");
        const content = raws[i].querySelectorAll("td:not(.notME)")
        let found = false;

        for (let j = 0; j < content.length; j++) {
            const cellText = content[j].innerText.toLowerCase().replace(/[\s,]/g, "");

            if (cellText.includes(searchValue)) {
                found = true;
                break;
            }
        }

        if (found == false) {
            raws[i].classList.add('titanic');
        }
        else {
            raws[i].classList.remove('titanic');
        }
    }
});