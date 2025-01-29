export default class FileUpload {
    constructor() {
        this.form = document.querySelector("#upload-form");
        this.submitButton = this.form.querySelector('button[type="submit"]');
        this.progressBar = document.querySelector("#upload-progress");

        this.bindEvents();
    }

    bindEvents() {
        this.form.addEventListener("submit", this.handleSubmit.bind(this));
    }

    async handleSubmit(event) {
        event.preventDefault();

        const formData = new FormData(this.form);
        this.disableForm();

        try {
            const response = await fetch(this.form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                const error = await response.json();
                throw new Error(error.message);
            }

            this.showSuccess("Файл успешно обработан и отправлен");
        } catch (error) {
            this.showError(error.message);
        } finally {
            this.enableForm();
        }
    }

    disableForm() {
        this.submitButton.disabled = true;
        this.submitButton.classList.add("opacity-50", "cursor-not-allowed");
        this.progressBar.classList.remove("hidden");
    }

    enableForm() {
        this.submitButton.disabled = false;
        this.submitButton.classList.remove("opacity-50", "cursor-not-allowed");
        this.progressBar.classList.add("hidden");
    }

    showSuccess(message) {
        this.showNotification(message, "success");
    }

    showError(message) {
        this.showNotification(message, "error");
    }

    showNotification(message, type) {
        const notification = document.createElement("div");
        notification.className = `fixed bottom-4 right-4 p-4 rounded-lg ${
            type === "success" ? "bg-green-500" : "bg-red-500"
        } text-white`;
        notification.textContent = message;

        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 5000);
    }
}
