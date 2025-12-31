




<!-- ## JQUERY 3.7+ WITH INTEGRITY CHECK ## -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


<!-- ## BOOTSTRAP 5.3+ JS BUNDLE ## -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" async>
</script>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- ## CUSTOM SCRIPT WITH DEFER ## -->
<script src="js/script.js" defer></script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle functionality
    const dropdownToggles = document.querySelectorAll('[data-mobile-toggle-bound]');

    dropdownToggles.forEach(toggle => {
        // Remove any existing event listeners
        toggle.dataset.mobileToggleBound = "false";

        toggle.addEventListener('click', function(e) {
            if (window.innerWidth < 993) {
                e.preventDefault();
                e.stopPropagation();

                const parent = this.parentElement;

                // Close other open menus
                document.querySelectorAll('.nav-item.has-submenu.mobile-open')
                    .forEach(item => {
                        if (item !== parent) {
                            item.classList.remove('mobile-open');
                        }
                    });

                // Toggle current menu
                parent.classList.toggle('mobile-open');
            }
        });

        toggle.dataset.mobileToggleBound = "true";
    });

    // Close menus when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 993) {
            if (!e.target.closest('.nav-item.has-submenu.mobile-open')) {
                document.querySelectorAll('.nav-item.has-submenu.mobile-open')
                    .forEach(item => {
                        item.classList.remove('mobile-open');
                    });
            }
        }
    });
});
</script>


   <script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('Login script: DOMContentLoaded');
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');
        const spinner = document.getElementById('loginSpinner');
        const alertBox = document.getElementById('alertBox');

        function clearErrors() {
            console.log('Login script: clearErrors called');
            ['email_error', 'password_error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.display = 'none';
                    el.innerText = '';
                }
            });
            if (alertBox) {
                alertBox.style.display = 'none';
                alertBox.innerText = '';
            }
        }

        if (!form) {
            console.log('Login script: no login form found on page');
            return;
        }

        form.addEventListener('submit', async function (e) {
            console.log('Login script: submit handler start');
            e.preventDefault();
            clearErrors();
            if (btn) btn.disabled = true;
            if (spinner) spinner.style.display = 'inline-block';

            const formData = new FormData(form);
            const email = formData.get('email') || null;
            const remember = formData.get('remember') ? true : false;
            console.log('Login script: prepared form data', { email, remember });

            try {
                console.log('Login script: sending fetch to', form.action);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData,
                    credentials: 'same-origin'
                });
                console.log('Login script: response received, status=', res.status);

                if (res.status === 422) {
                    console.log('Login script: server returned 422 (validation/login failed)');
                    // Do NOT reveal validation details or reasons for login failure.
                    alertBox.className = 'alert alert-danger';
                    alertBox.innerText = 'Login failed';
                    alertBox.style.display = 'block';
                    if (btn) btn.disabled = false;
                    if (spinner) spinner.style.display = 'none';
                    return;
                }

                if (res.status === 429) {
                    console.log('Login script: server returned 429 (rate limited)');
                    // Do NOT expose rate-limit details — show generic failure
                    alertBox.className = 'alert alert-warning';
                    alertBox.innerText = 'Login failed';
                    alertBox.style.display = 'block';
                    if (btn) btn.disabled = false;
                    if (spinner) spinner.style.display = 'none';
                    return;
                }

                if (!res.ok) {
                    console.log('Login script: server returned non-ok status', res.status);
                    // Generic error only; do not display server-provided text
                    alertBox.className = 'alert alert-danger';
                    alertBox.innerText = 'Login failed';
                    alertBox.style.display = 'block';
                    if (btn) btn.disabled = false;
                    if (spinner) spinner.style.display = 'none';
                    return;
                }

                // Success
                const json = await res.json();
                console.log('Login script: parsed JSON response', json);
                // Prefer redirect URL from server
                const redirectUrl = json.redirect || null;
                console.log('Login script: redirectUrl from server =', redirectUrl);

                if (typeof Swal !== 'undefined' && Swal.fire) {
                    console.log('Login script: showing success toast (Swal)');
                    Swal.fire({
                        icon: 'success',
                        title: 'Login successful',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                    });
                    // Redirect after the toast finishes
                    setTimeout(() => {
                        console.log('Login script: toast finished, performing redirect');
                        if (redirectUrl) {
                            // Ensure redirect is a string before using it
                            try {
                                console.log('Login script: redirecting to', String(redirectUrl));
                                window.location.href = String(redirectUrl);
                            } catch (e) {
                                console.log('Login script: redirect failed, reloading', e);
                                window.location.reload();
                            }
                        } else {
                            console.log('Login script: no redirectUrl, reloading page');
                            window.location.reload();
                        }
                    }, 1600);
                } else {
                    console.log('Login script: no Swal available, performing immediate redirect/reload');
                    if (redirectUrl) {
                        try {
                            console.log('Login script: redirecting to', String(redirectUrl));
                            window.location.href = String(redirectUrl);
                        } catch (e) {
                            console.log('Login script: redirect failed, reloading', e);
                            window.location.reload();
                        }
                    } else {
                        console.log('Login script: no redirectUrl, reloading page');
                        window.location.reload();
                    }
                }
            } catch (err) {
                console.error('Login script: unexpected error', err);
                alertBox.className = 'alert alert-danger';
                alertBox.innerText = 'An unexpected error occurred. Please try again.';
                alertBox.style.display = 'block';
            } finally {
                console.log('Login script: submit handler finally block — cleaning up UI');
                if (btn) btn.disabled = false;
                if (spinner) spinner.style.display = 'none';
            }
        });
    });
</script>

