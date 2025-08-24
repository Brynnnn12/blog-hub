// SweetAlert Helper Functions
window.SweetAlertHelper = {
    // Success Toast
    success: function (title, message = "", timer = 3000) {
        return Swal.fire({
            position: "top-end",
            icon: "success",
            title: title,
            text: message,
            toast: true,
            showConfirmButton: false,
            timer: timer,
            timerProgressBar: true,
            customClass: {
                popup: "rounded-xl shadow-lg",
                title: "text-sm font-semibold",
            },
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
        });
    },

    // Error Toast
    error: function (title, message = "", timer = 4000) {
        return Swal.fire({
            position: "top-end",
            icon: "error",
            title: title,
            text: message,
            toast: true,
            showConfirmButton: false,
            timer: timer,
            timerProgressBar: true,
            customClass: {
                popup: "rounded-xl shadow-lg",
                title: "text-sm font-semibold",
            },
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
        });
    },

    // Warning Alert
    warning: function (title, message = "", confirmText = "OK") {
        return Swal.fire({
            icon: "warning",
            title: title,
            text: message,
            confirmButtonText: confirmText,
            confirmButtonColor: "#f59e0b",
            customClass: {
                popup: "rounded-xl shadow-xl",
                title: "text-xl font-bold",
                content: "text-gray-600",
                confirmButton: "px-6 py-3 rounded-lg font-semibold",
            },
        });
    },

    // Info Alert
    info: function (title, message = "", confirmText = "OK") {
        return Swal.fire({
            icon: "info",
            title: title,
            text: message,
            confirmButtonText: confirmText,
            confirmButtonColor: "#3b82f6",
            customClass: {
                popup: "rounded-xl shadow-xl",
                title: "text-xl font-bold",
                content: "text-gray-600",
                confirmButton: "px-6 py-3 rounded-lg font-semibold",
            },
        });
    },

    // Confirmation Dialog
    confirm: function (
        title,
        message,
        confirmText = "Ya",
        cancelText = "Batal"
    ) {
        return Swal.fire({
            icon: "question",
            title: title,
            text: message,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            confirmButtonColor: "#3b82f6",
            cancelButtonColor: "#6b7280",
            reverseButtons: true,
            customClass: {
                popup: "rounded-xl shadow-xl",
                title: "text-xl font-bold",
                content: "text-gray-600",
                confirmButton: "px-6 py-3 rounded-lg font-semibold",
                cancelButton: "px-6 py-3 rounded-lg font-semibold",
            },
        });
    },

    // Delete Confirmation
    confirmDelete: function (
        title = "Apakah Anda yakin?",
        message = "Data yang dihapus tidak dapat dikembalikan!"
    ) {
        return Swal.fire({
            icon: "warning",
            title: title,
            text: message,
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#ef4444",
            cancelButtonColor: "#6b7280",
            reverseButtons: true,
            customClass: {
                popup: "rounded-xl shadow-xl",
                title: "text-xl font-bold text-gray-900",
                content: "text-gray-600",
                confirmButton: "px-6 py-3 rounded-lg font-semibold",
                cancelButton: "px-6 py-3 rounded-lg font-semibold",
            },
        });
    },

    // Loading
    loading: function (
        title = "Memproses...",
        message = "Mohon tunggu sebentar"
    ) {
        return Swal.fire({
            title: title,
            text: message,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            customClass: {
                popup: "rounded-xl shadow-xl",
            },
            didOpen: () => {
                Swal.showLoading();
            },
        });
    },

    // Close loading
    close: function () {
        Swal.close();
    },

    // Input Dialog
    input: function (
        title,
        inputType = "text",
        placeholder = "",
        inputValue = ""
    ) {
        return Swal.fire({
            title: title,
            input: inputType,
            inputPlaceholder: placeholder,
            inputValue: inputValue,
            showCancelButton: true,
            confirmButtonText: "OK",
            cancelButtonText: "Batal",
            confirmButtonColor: "#3b82f6",
            cancelButtonColor: "#6b7280",
            customClass: {
                popup: "rounded-xl shadow-xl",
                title: "text-xl font-bold",
                input: "rounded-lg border-gray-300",
                confirmButton: "px-6 py-3 rounded-lg font-semibold",
                cancelButton: "px-6 py-3 rounded-lg font-semibold",
            },
            inputValidator: (value) => {
                if (!value) {
                    return "Input tidak boleh kosong!";
                }
            },
        });
    },
};

// Shorthand functions
window.showSuccess = SweetAlertHelper.success;
window.showError = SweetAlertHelper.error;
window.showWarning = SweetAlertHelper.warning;
window.showInfo = SweetAlertHelper.info;
window.confirmAction = SweetAlertHelper.confirm;
window.confirmDelete = SweetAlertHelper.confirmDelete;
window.showLoading = SweetAlertHelper.loading;
window.hideLoading = SweetAlertHelper.close;
