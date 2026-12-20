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
        controller?.abort();
        grid.querySelector(`[data-task-id="${id}"]`)?.remove();
        if (searchInput.value) searchTaskRequest();
        modal.classList.remove("open");
    } catch (error) {
        console.error(error);
        alert("Could not delete the task. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

const grid = document.getElementById("task-grid");
const searchInput = document.getElementById("search");

let controller = null;
let timeoutId;

searchInput.addEventListener("input", () => {
    controller?.abort();
    clearTimeout(timeoutId);
    timeoutId = setTimeout(searchTaskRequest, 300);
});

async function searchTaskRequest() {
    controller?.abort();
    controller = new AbortController();
    const params = new URLSearchParams({ search: searchInput.value });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: "text/html",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: controller.signal,
        });
        if (!response.ok || response.redirected) {
            throw new Error("Could not load task cards");
        }
        grid.innerHTML = await response.text();
    } catch (error) {
        if (error.name !== "AbortError") console.error(error);
    }
}
