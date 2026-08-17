import '../css/app.css';
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;


// ==================================================
// Department Edit Modal
// ==================================================

document.addEventListener("click", function (e) {

    const button = e.target.closest(".editDepartmentBtn");

    if (button) {

        const form =
            document.getElementById("editDepartmentForm");

        document.getElementById("edit_name").value =
            button.dataset.name;

        document.getElementById("edit_code").value =
            button.dataset.code;

        document.getElementById("edit_description").value =
            button.dataset.description;

        document.getElementById("edit_status").value =
            button.dataset.status;

        form.setAttribute(
            "action",
            `/departments/${button.dataset.id}`
        );

        console.log(
            "Action:",
            form.getAttribute("action")
        );
    }

});


// ==================================================
// Success Toast
// ==================================================

document.addEventListener("DOMContentLoaded", function () {

    const toastElement =
        document.getElementById("successToast");

    if (toastElement) {

        const toast =
            new bootstrap.Toast(toastElement, {
                delay: 2000
            });

        toast.show();
    }

});


// ==================================================
// Role Edit Modal
// ==================================================

document.addEventListener("click", function (e) {

    const button =
        e.target.closest(".editRoleBtn");

    if (!button) return;

    const form =
        document.getElementById("editRoleForm");

    document.getElementById("edit_role_name").value =
        button.dataset.name;

    form.setAttribute(
        "action",
        `/roles/${button.dataset.id}`
    );

    console.log(
        form.getAttribute("action")
    );

});


// ==================================================
// Responsive Sidebar
// ==================================================

document.addEventListener("DOMContentLoaded", function () {

    const sidebar =
        document.getElementById("sidebar");

    const sidebarToggle =
        document.getElementById("sidebarToggle");

    const sidebarClose =
        document.getElementById("sidebarClose");

    if (!sidebar) return;


    // Open Sidebar
    if (sidebarToggle) {

        sidebarToggle.addEventListener("click", function () {

            sidebar.classList.add("active");

        });

    }


    // Close Sidebar
    if (sidebarClose) {

        sidebarClose.addEventListener("click", function () {

            sidebar.classList.remove("active");

        });

    }

});
