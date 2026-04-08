document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('[data-client-page]');
    if (!page) return;

    const modal = page.querySelector('[data-client-modal]');
    const openBtn = page.querySelector('[data-open-client-modal]');
    const closeBtns = page.querySelectorAll('[data-close-client-modal]');
    const apiForm = page.querySelector('[data-client-api-form]');
    const submitBtn = page.querySelector('[data-client-submit-button]');
    const clientList = page.querySelector('[data-client-list]');

    const inputs = apiForm.querySelectorAll('input[required]');
    function checkInputs() {
        let allFilled = true;
        inputs.forEach(input => { if (input.value.trim() === "") allFilled = false; });
        submitBtn.disabled = !allFilled;
    }

    inputs.forEach(input => input.addEventListener('input', checkInputs));

    openBtn.addEventListener('click', () => modal.showModal());
    closeBtns.forEach(btn => btn.addEventListener('click', () => modal.close()));

    apiForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const formData = {
            name: apiForm.querySelector('[name="name"]').value,
            email: apiForm.querySelector('[name="email"]').value,
            phone: apiForm.querySelector('[name="phone"]').value,
        };

        const response = await fetch(apiForm.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': apiForm.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify(formData),
        });

        if (response.ok) {
            const data = await response.json();
            addClientToTable(data.client);
            apiForm.reset();
            checkInputs();
            modal.close();
        } else {
            alert("Erreur lors de l'ajout. Vérifiez si l'email n'existe pas déjà.");
        }
    });

    function addClientToTable(client) {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${client.name}</strong></td>
            <td>${client.email}</td>
            <td>${client.phone}</td>
            <td>
                <div class="action-buttons">
                    <a class="goTo-btn" href="${client.show_url}">See</a>
                    <a class="goTo-btn edit-btn" href="${client.edit_url}">Edit</a>
                    <form action="${client.destroy_url}" method="POST" style="display:inline;">
                        <input type="hidden" name="_token" value="${apiForm.querySelector('input[name=\"_token\"]').value}">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="id" value="${client.id}">
                        <button type="submit" class="goTo-btn" style="color:red; border-color:red; background:none;">supprimer</button>
                    </form>
                </div>
            </td>
        `;
        clientList.appendChild(row);
    }
});