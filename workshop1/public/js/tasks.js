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
