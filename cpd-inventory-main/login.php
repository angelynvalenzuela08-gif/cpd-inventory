<?php
/**
 * Login Page
 * CPD Inventory System
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Initialize application
initializeApp();

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $auth->login();
}

// Get flash messages
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - <?php echo SYSTEM_NAME; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brandBlue: '#0038a8',
            brandRed: '#ce1126',
            brandYellow: '#fcd116',
            brandWhite: '#ffffff'
          }
        }
      }
    }
  </script>
</head>
<body class="bg-brandWhite text-brandBlue">
  <main class="min-h-screen grid grid-cols-1 md:grid-cols-[70%_30%]">
    <section class="p-8 md:p-12 border-r border-brandBlue/20 flex bg-brandBlue text-brandWhite">
      <div class="max-w-xl my-auto">
        <div class="flex items-center gap-3">
          <div class="h-8 w-8 rounded bg-brandWhite/20"></div>
          <div>
            <p class="text-sm text-brandWhite/80">CPD - NIR</p>
            <p class="text-sm text-brandWhite/80">Inventory System</p>
          </div>
        </div>
        <h1 class="mt-6 text-4xl md:text-5xl font-bold">CPD - NIR Inventory System</h1>
        <p class="mt-4 text-brandWhite/90">Manage products and stock with a streamlined, secure workflow.</p>
        <div class="mt-8 space-y-4">
          <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-brandWhite" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 12l2 2 4-4"></path><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-brandWhite/90">Centralized product and variant management</p>
          </div>
          <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-brandWhite" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 7h16v10H4z"></path><path d="M9 7v10"></path><path d="M15 7v10"></path></svg>
            <p class="text-brandWhite/90">Accurate stock tracking and updates</p>
          </div>
          <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-brandWhite" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a5 5 0 015 5v3h3a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2h3V7a5 5 0 015-5z"></path></svg>
            <p class="text-brandWhite/90">Role-based access for Super admin, admin, staff</p>
          </div>
          <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-brandWhite" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3v18"></path><path d="M3 12h18"></path></svg>
            <p class="text-brandWhite/90">Responsive layout across devices</p>
          </div>
        </div>
      </div>
    </section>
    <section class="flex items-center justify-center p-8 md:p-12">
      <div class="w-full max-w-md">
        <div class="flex items-center justify-center mb-6">
          <img src="uploads/images/cpd-logo.png" alt="Logo" class="h-28 w-28 md:h-36 md:w-36 rounded-full object-contain shadow-sm">
        </div>
        <div class="bg-brandWhite border border-brandBlue/20 rounded-lg p-6">
          <h2 class="text-2xl font-semibold text-brandBlue">Welcome Back</h2>
          <p class="mt-1 text-brandBlue/70">Sign in to access the <a href="#" class="text-brandBlue hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brandBlue rounded">Admin Portal</a></p>
          
          <?php if ($flash): ?>
            <div class="mt-4 p-4 rounded-md <?php echo $flash['type'] === 'error' ? 'bg-brandRed/10 text-brandRed border border-brandRed/30' : 'bg-green-100 text-green-700 border border-green-400'; ?>">
                <div class="flex items-center">
                    <span class="mr-2 text-lg"><?php echo $flash['type'] === 'error' ? '⚠' : '✓'; ?></span>
                    <?php echo $flash['message']; ?>
                </div>
            </div>
          <?php endif; ?>

          <form id="loginForm" method="POST" action="login.php" class="mt-6 space-y-4" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div>
              <label class="block text-sm text-brandBlue/80">Username</label>
              <input
                type="text"
                name="username"
                class="mt-1 w-full rounded-md border border-brandBlue/30 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue"
                required
                placeholder="Enter your username"
              >
              <p class="mt-1 text-brandRed text-sm hidden" id="idErr">Please enter your username.</p>
            </div>
            
            <div>
              <label class="block text-sm text-brandBlue/80">Password</label>
              <input
                type="password"
                name="password"
                class="mt-1 w-full rounded-md border border-brandBlue/30 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue"
                required
                placeholder="Enter your password"
              >
              <p class="mt-1 text-brandRed text-sm hidden" id="pwErr">Please enter your password.</p>
            </div>
            
            <div class="flex items-center justify-between">
              <label class="inline-flex items-center gap-2 text-brandBlue/80">
                <input type="checkbox" name="remember" class="rounded border-brandBlue/30 text-brandBlue focus:ring-brandBlue">
                Remember me
              </label>
              <a href="#" class="text-brandBlue hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brandBlue rounded text-sm">Forgot password?</a>
            </div>
            
            <button
              type="submit"
              class="w-full bg-brandBlue text-brandWhite px-4 py-2 rounded-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brandBlue"
            >
              Sign In
            </button>
          </form>
          
          <p class="mt-6 text-sm text-brandBlue/70">
            Don’t have an account? <a href="#" class="text-brandBlue hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brandBlue rounded">Contact your administrator</a>
          </p>
          
          <div class="mt-6 text-center text-xs text-brandBlue/50">
             &copy; <?php echo date('Y'); ?> <?php echo AGENCY_NAME; ?>. All rights reserved.
          </div>
        </div>
      </div>
    </section>
  </main>
<script>
  const form = document.getElementById('loginForm');
  if (form) {
    form.addEventListener('submit', (e) => {
      let valid = true;
      const id = form.username.value.trim();
      const pw = form.password.value.trim();
      const idErr = document.getElementById('idErr');
      const pwErr = document.getElementById('pwErr');
      
      idErr.classList.add('hidden');
      pwErr.classList.add('hidden');
      
      if (!id) {
        idErr.classList.remove('hidden');
        valid = false;
      }
      if (!pw) {
        pwErr.classList.remove('hidden');
        valid = false;
      }
      
      if (!valid) e.preventDefault();
    });
  }
</script>
</body>
</html>
