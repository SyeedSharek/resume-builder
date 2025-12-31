// Import jQuery first
import $ from "jquery";

// Make jQuery globally available
window.$ = $;
window.jQuery = $;
globalThis.$ = $;
globalThis.jQuery = $;

// Import Bootstrap JS (after jQuery)
import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

// Import Swiper
import Swiper from "swiper/bundle";
import "swiper/css/bundle";
window.Swiper = Swiper;

// Import Flatpickr
import flatpickr from "flatpickr";
window.flatpickr = flatpickr;

// Import DataTables
import DataTable from "datatables.net-bs5";
window.DataTable = DataTable;

// Import Toastr
import toastr from "toastr";
window.toastr = toastr;

// Import SweetAlert2
import Swal from "sweetalert2";
window.Swal = Swal;

// Custom JavaScript
import "./custom/auth.js";
import "./custom/customer.js";
import "./custom/main.js";
import "./vendor.js";
