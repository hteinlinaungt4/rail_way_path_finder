import "./bootstrap";

import Alpine from "alpinejs";
import Swal from "sweetalert2/dist/sweetalert2.js";

window.Swal = Swal;
window.Alpine = Alpine;

window.deleteDialog = Swal.mixin({
    customClass: {
        confirmButton: "btn btn-success ml-4",
        cancelButton: "btn btn-danger",
    },
    icon: "warning",
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    buttonsStyling: false,
    reverseButtons: true,
});
Alpine.start();
