// Vendor Panel Application

import $ from "jquery";
window.$ = $;
window.jQuery = $;

const VendorApp = {
    // Initialize all components
    init() {
        this.initDataTables();
        this.initToastr();
        this.initConfirmDialogs();
        this.handleAjaxErrors();
    },

    // DataTables initialization with language support
    initDataTables() {
        if (typeof $.fn.dataTable !== "undefined") {
            $(".datatable").DataTable({
                responsive: true,
                pageLength: 25,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    emptyTable: "No data available in table",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous",
                    },
                },
            });
        }
    },

    // Toastr notifications configuration
    initToastr() {
        if (typeof toastr !== "undefined") {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 5000,
            };
        }
    },



    // initConfirmDialogs() {
    //     $(document).on('click', '[data-confirm]', function (e) {
    //         e.preventDefault();
    //         const element = $(this);
    //         const message = element.data('confirm') || 'Are you sure?';
    //         const title = element.data('title') || 'Confirm Action';
    //         const confirmText = element.data('confirm-text') || 'Yes, proceed!';
    //         const cancelText = element.data('cancel-text') || 'Cancel';

    //         if (typeof Swal !== 'undefined') {
    //             Swal.fire({
    //                 title: title,
    //                 text: message,
    //                 icon: 'warning',
    //                 showCancelButton: true,
    //                 confirmButtonColor: '#dc3545',
    //                 cancelButtonColor: '#6c757d',
    //                 confirmButtonText: confirmText,
    //                 cancelButtonText: cancelText,
    //                 reverseButtons: true
    //             }).then((result) => {
    //                 if (result.isConfirmed) {
    //                     if (element.is('form')) {
    //                         element.submit();
    //                     } else if (element.attr('href')) {
    //                         window.location.href = element.attr('href');
    //                     } else if (element.data('action')) {
    //                         try {
    //                             new Function(element.data('action'))();
    //                         } catch (err) {
    //                             console.error('Invalid data-action:', err);
    //                         }
    //                     }
    //                 }
    //             });
    //         } else {
    //             if (confirm(message)) {
    //                 if (element.is('form')) {
    //                     element.submit();
    //                 } else if (element.attr('href')) {
    //                     window.location.href = element.attr('href');
    //                 }
    //             }
    //         }
    //     });
    // },







    // Global AJAX error handling



    initConfirmDialogs() {
    $(document).on('click', '[data-confirm]', function (e) {
        e.preventDefault();
        const element = $(this);
        const message = element.data('confirm') || 'Are you sure?';
        const title = element.data('title') || 'Confirm Action';
        const confirmText = element.data('confirm-text') || 'Yes, proceed!';
        const cancelText = element.data('cancel-text') || 'Cancel';
        const url = element.data('url');
        const method = element.data('method') || 'GET';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Handle form submission
                    if (element.is('form')) {
                        element.submit();
                    }
                    // Handle link with URL and method (for AJAX requests)
                    else if (url) {
                        if (method.toUpperCase() === 'DELETE') {
                            // Send AJAX DELETE request
                            $.ajax({
                                url: url,
                                type: 'DELETE',
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        Swal.fire('Success!', response.message, 'success');
                                        // Reload DataTable or page
                                        if ($.fn.DataTable.isDataTable('.dataTable')) {
                                            $('.dataTable').DataTable().ajax.reload();
                                        } else {
                                            location.reload();
                                        }
                                    } else {
                                        Swal.fire('Error!', response.message, 'error');
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire('Error!', 'Something went wrong!', 'error');
                                }
                            });
                        } else {
                            // For GET requests, redirect to URL
                            window.location.href = url;
                        }
                    }
                    // Handle regular link
                    else if (element.attr('href')) {
                        window.location.href = element.attr('href');
                    }
                }
            });
        } else {
            // Fallback to basic confirm
            if (confirm(message)) {
                if (element.is('form')) {
                    element.submit();
                } else if (element.attr('href')) {
                    window.location.href = element.attr('href');
                } else if (url) {
                    if (method.toUpperCase() === 'DELETE') {
                        // Create a form and submit for DELETE request
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = url;

                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const methodField = document.createElement('input');
                        methodField.type = 'hidden';
                        methodField.name = '_method';
                        methodField.value = 'DELETE';

                        const tokenField = document.createElement('input');
                        tokenField.type = 'hidden';
                        tokenField.name = '_token';
                        tokenField.value = csrfToken;

                        form.appendChild(methodField);
                        form.appendChild(tokenField);
                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        window.location.href = url;
                    }
                }
            }
        }
    });
},


    handleAjaxErrors() {
        $(document).ajaxError(function (event, xhr, settings, thrownError) {
            if (xhr.status === 419) {
                if (typeof toastr !== "undefined") {
                    toastr.error("Session expired. Please refresh the page.");
                }
            } else if (xhr.status === 403) {
                if (typeof toastr !== "undefined") {
                    toastr.error(
                        "You do not have permission to perform this action."
                    );
                }
            } else if (xhr.status >= 500) {
                if (typeof toastr !== "undefined") {
                    toastr.error(
                        "A server error occurred. Please try again later."
                    );
                }
            }
        });
    },
};






// Initialize application when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
    VendorApp.init();
});
