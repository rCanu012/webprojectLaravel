document.addEventListener('DOMContentLoaded', async () => {
    await loadClients();
});

async function loadClients() {
    const tbody = document.getElementById('clients-tbody');

    try {
        const response = await fetch('/api/clients', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.status === 401) {
            window.location.href = '/login';
            return;
        }

        const clients = await response.json();
        renderTable(clients);

    } catch (error) {
        console.error("Erreur chargement :", error);
        tbody.innerHTML = '<tr><td colspan="4">Erreur de chargement.</td></tr>';
    }
}


async function handleDelete(event, form) {
    event.preventDefault();

    if (!confirm('Supprimer ce client ?')) return;

    const clientId = form.querySelector('input[name="id"]').value;

    try {
        const response = await fetch(form.action, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ id: clientId }) 
        });

        if (response.ok) {
            await loadClients();
        } else {
            const errorData = await response.json();
            console.error("Détails erreur :", errorData);
            alert('Erreur lors de la suppression : ' + (errorData.message || 'Erreur inconnue'));
        }
    } catch (error) {
        console.error("Erreur réseau :", error);
    }
}

function renderTable(clients) {
    const tbody = document.getElementById('clients-tbody');
    tbody.innerHTML = '';

    clients.forEach(client => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${client.name}</strong></td>
            <td>${client.email}</td>
            <td>${client.phone || 'N/A'}</td>
            <td>
                <div class="action-buttons">
                    <a class="goTo-btn" href="/clients/${client.id}/show">See</a>
                    
                    <form action="/api/clients" method="POST" onsubmit="handleDelete(event, this)" style="display:inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="id" value="${client.id}">
                        <button type="submit" class="goTo-btn" style="color:red; border-color:red; background:none; cursor:pointer;">
                            Delete
                        </button>
                    </form>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}