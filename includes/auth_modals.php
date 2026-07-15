<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Login to OGMS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loginAlert" class="alert d-none"></div>
                <form id="loginForm">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">User ID / Email Address</label>
                        <input type="text" name="email" id="loginEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" name="password" id="loginPassword" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="loginBtn">Login</button>
                    <p class="mt-3 text-center">Don't have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Register</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Register for OGMS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="registerAlert" class="alert d-none"></div>
                <form id="registerForm">
                    <input type="hidden" name="action" value="register">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="regName" class="form-label">Full Name *</label>
                            <input type="text" name="name" id="regName" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regEmail" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="regEmail" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regCnic" class="form-label">CNIC *</label>
                            <input type="text" name="cnic" id="regCnic" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regPhone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone_number" id="regPhone" class="form-control" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="regAddress" class="form-label">Address *</label>
                            <input type="text" name="address" id="regAddress" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regTown" class="form-label">Town *</label>
                            <input type="text" name="town" id="regTown" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regRegion" class="form-label">Region *</label>
                            <input type="text" name="region" id="regRegion" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regPostcode" class="form-label">Postcode/Zip *</label>
                            <input type="text" name="postcode_zip" id="regPostcode" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regCountry" class="form-label">Country *</label>
                            <input type="text" name="country" id="regCountry" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regPassword" class="form-label">Password *</label>
                            <input type="password" name="password" id="regPassword" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="regConfirmPassword" class="form-label">Confirm Password *</label>
                            <input type="password" name="confirm_password" id="regConfirmPassword" class="form-control" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary flex-fill" id="registerBtn">Register</button>
                        <button type="reset" class="btn btn-secondary flex-fill">Reset</button>
                    </div>
                    <p class="mt-3 text-center">Already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Login Form Handler
    const loginForm = document.getElementById('loginForm');
    if(loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const alertBox = document.getElementById('loginAlert');
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.textContent = 'Logging in...';

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.textContent = 'Login';
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                if(data.status === 'success') {
                    alertBox.classList.add('alert-success');
                    alertBox.textContent = data.message;
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 500);
                } else {
                    alertBox.classList.add('alert-danger');
                    alertBox.textContent = data.message;
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.textContent = 'Login';
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                alertBox.classList.add('alert-danger');
                alertBox.textContent = 'An error occurred during login.';
            });
        });
    }

    // Register Form Handler
    const registerForm = document.getElementById('registerForm');
    if(registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const alertBox = document.getElementById('registerAlert');
            const btn = document.getElementById('registerBtn');
            btn.disabled = true;
            btn.textContent = 'Registering...';

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.textContent = 'Register';
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                if(data.status === 'success') {
                    alertBox.classList.add('alert-success');
                    alertBox.textContent = data.message;
                    setTimeout(() => {
                        // Switch to login modal
                        const registerModal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
                        registerModal.hide();
                        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    }, 1500);
                } else {
                    alertBox.classList.add('alert-danger');
                    alertBox.textContent = data.message;
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.textContent = 'Register';
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                alertBox.classList.add('alert-danger');
                alertBox.textContent = 'An error occurred during registration.';
            });
        });
    }
    // Auto-open modals based on URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('login')) {
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    } else if (urlParams.has('register')) {
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    }
});
</script>
