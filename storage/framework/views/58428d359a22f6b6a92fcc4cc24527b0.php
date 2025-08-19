<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login | Seed LIMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS CDN -->
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('assets/logo/favicon.ico')); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background: url("<?php echo e(asset('assets/images/login-page-bg.png')); ?>") no-repeat center center;
        background-size: cover;
        background-attachment: fixed;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
</style>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4 mt-5">
                    <div class="card-body p-5">
                        <div class="text-center">
                            <img src="<?php echo e(asset('assets/logo/android-chrome-192x192.png')); ?>" class="rounded" alt="<?php echo e(asset('assets/logo/android-chrome-192x192.png')); ?>">
                        </div>
                        <h2 class="mb-4 text-center fw-bold">Welcome Back!</h2>
                        <p class="text-center text-muted mb-4">Sign in to continue</p>

                        
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('login.post')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-floating mb-3">
                                <input type="text" name="user_name" id="userName"
                                    class="form-control" placeholder="User Name" required>
                                <label for="userName">User Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" name="password" id="userPassword"
                                    class="form-control" placeholder="Password" required>
                                <label for="userPassword">Password</label>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" id="rememberMe" class="form-check-input">
                                    <label for="rememberMe" class="form-check-label">Remember me</label>
                                </div>
                                <a href="#" class="small text-primary">Forgot password?</a>
                            </div>
                            <button type="submit" class="btn btn-outline-success w-100 py-2 fw-semibold">
                                Login
                            </button>
                        </form>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-center mt-3">
                        <span class="text-muted">&copy; 2025 Seed LIMS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH D:\codebase\vnr-lims\resources\views/auth/login.blade.php ENDPATH**/ ?>