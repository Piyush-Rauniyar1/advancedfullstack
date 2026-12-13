const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

async function openDeleteModal(button) {
    const id = button.dataset.id;
    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");
    try {
        const response = await fetch(`/tasks/${id}/delete`);
        if (!response.ok) throw new Error("Could not load content");
        const deleteForm = await response.text();
        modalBody.innerHTML = deleteForm;
    } catch {
        modalBody.innerHTML = "Failed to load content";
    }
}

document.addEventListener("click", (e) => {
    if (
        e.target.closest(".modal-close, [data-modal-close]") ||
        e.target === modal
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;
    button.disabled = true;
    button.textContent = "Deleting...";
    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });
        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }
        document
            .querySelector(`tbody button[data-id="${id}"]`)
            ?.closest("tr")
            .remove();
        modal.classList.remove("open");
    } catch (error) {
        console.error(error);
        alert("Could not delete the task. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

const searchInput = document.getElementById("search");

let controller = null;
let timeoutId;

searchInput.addEventListener("input", () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(searchTaskRequest, 300);
});

async function searchTaskRequest() {
    if (controller) controller.abort();
    controller = new AbortController();

    const searchTerm = searchInput.value;
    const params = new URLSearchParams({ search: searchTerm });

    const options = {
        headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
        },
        signal: controller.signal,
    };

    try {
        const response = await fetch(`/tasks?${params}`, options);
        if (!response.ok)
            throw new Error("Server responded with: " + response.status);
        const tasks = await response.json();
        renderTable(tasks);
    } catch {
        console.log("Error occurred");
    }
}

function renderTable(tasks) {
    const tbody = document.querySelector("table tbody");
    tbody.innerHTML = "";

    if (tasks.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No tasks found</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tasks.forEach((task) => {
        const statusLabel = formatStatus(task.status);
        const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";

        const row = document.createElement("tr");
        row.innerHTML = `
            <td><strong>${escapeHtml(task.title)}</strong></td>
            <td>
                <span class="badge badge-${escapeHtml(task.status)}">
                    ${escapeHtml(statusLabel)}
                </span>
            </td>
            <td>${dueDate}</td>
            <td>
                <div class="actions">
                    <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                    <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                    <button class="btn btn-danger" data-id="${task.id}" onclick="openDeleteModal(this)">
                        Delete
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function formatStatus(status) {
    const text = status.replace(/_/g, " ");
    return text.charAt(0).toUpperCase() + text.slice(1);
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
