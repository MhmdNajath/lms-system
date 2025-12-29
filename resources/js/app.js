import "./bootstrap";
import Swal from "sweetalert2";

// Make Swal available globally
window.Swal = Swal;

// Auto-show success/error messages from session
document.addEventListener("DOMContentLoaded", function () {
    // Success message
    const successMessage = document.querySelector("[data-success-message]");
    if (successMessage) {
        Swal.fire({
            icon: "success",
            title: "Success!",
            text: successMessage.dataset.successMessage,
            confirmButtonColor: "#4F46E5",
            timer: 3000,
            timerProgressBar: true,
        });
    }

    // Error message
    const errorMessage = document.querySelector("[data-error-message]");
    if (errorMessage) {
        Swal.fire({
            icon: "error",
            title: "Error!",
            text: errorMessage.dataset.errorMessage,
            confirmButtonColor: "#4F46E5",
        });
    }

    // Replace all delete confirmations with SweetAlert
    document.querySelectorAll("form[data-confirm-delete]").forEach((form) => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            Swal.fire({
                title: "Are you sure?",
                text:
                    this.dataset.confirmDelete ||
                    "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF4444",
                cancelButtonColor: "#6B7280",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
});
