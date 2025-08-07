<div class="container-fluid p-0">
    <div class="row g-0 login-container">
        <!-- Left side - City Background with Circuit Pattern Overlay -->
        <div class="col-md-6 login-bg">
            <div class="circuit-overlay"></div>
        </div>

        <!-- Right side - Login Form -->
        <div class="col-md-6 login-form-container">
            <!-- Back Button -->
            <a href="/" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>

            <div class="login-form">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <img src="img/logosc.png" alt="Smart City Logo" style="max-width: 200px;">
                </div>

                <!-- Login Header -->
                <h2 class="text-center login-header">Login</h2>

                <!-- Login Form -->
                <form>
                    <!-- Username Field -->
                    <div class="mb-3">
                        <input id="username" type="text" class="form-control" name="username" placeholder="Username">
                    </div>

                    <!-- Password Field -->
                    <div class="mb-3 password-field">
                        <input id="password" type="password" class="form-control" name="password"
                            placeholder="Password">
                        <span class="password-toggle">
                            <i class="far fa-eye-slash"></i>
                        </span>
                    </div>

                    <!-- Login Button -->
                    <div class="d-grid gap-2 mt-4">
                        <button type="button" class="login-btn" onclick="window.location.href='/admin'">
                            Login
                        </button>
                    </div>
                </form>

                <!-- Partner Logos -->
                <div class="text-center partner-logos">
                    <div class="row">
                        <div class="col-6">
                            <img src="img/logotelkom2.png" alt="Telkom University" class="img-fluid">
                        </div>
                        <div class="col-6">
                            <img src="img/logofit.png" alt="Fakultas Ilmu Terapan" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for password visibility toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.querySelector('.password-toggle');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });
</script>