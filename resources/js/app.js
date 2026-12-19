import * as bootstrap from "bootstrap";
import { initSaleForm } from "./sale-form";

// Membuat Bootstrap tersedia secara global.
window.bootstrap = bootstrap;

// Menjalankan inisialisasi setelah DOM selesai dimuat.
document.addEventListener("DOMContentLoaded", () => {
    initSaleForm();
});
