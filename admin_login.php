<?php
require_once 'db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';

    if (empty($email) || empty($password_raw)) {
        $message = "Authentication required.";
    } else {
        // Allow 'admin' as an alias for the admin email
        $login_identity = ($email === 'admin') ? 'admin12@gmail.com' : $email;

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$login_identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password_raw, $user['password'])) {
            if ($user['is_admin'] == 1) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['is_admin'] = true;
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $message = "Access Denied: Administrative privileges required.";
            }
        } else {
            $message = "Invalid administrative credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&family=Fira+Code&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background: #020617; color: #f8fafc; margin: 0; overflow: hidden; }
        .grid-overlay { position: fixed; inset: 0; background-image: radial-gradient(circle at 2px 2px, rgba(99, 102, 241, 0.05) 1px, transparent 0); background-size: 30px 30px; pointer-events: none; }
        .glow { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 600px; height: 600px; background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%); pointer-events: none; }
        .admin-card { background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); border-radius: 32px; padding: 48px; width: 100%; max-width: 450px; position: relative; z-index: 10; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); }
        .input-admin { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 16px 48px; width: 100%; color: #fff; font-family: 'Fira Code', monospace; transition: all 0.3s; }
        .input-admin:focus { outline: none; border-color: #6366f1; background: rgba(99, 102, 241, 0.05); }
        .btn-admin { background: #6366f1; color: #fff; padding: 16px; border-radius: 16px; width: 100%; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; transition: all 0.3s; }
        .btn-admin:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -10px #6366f1; }
        .status-badge { font-family: 'Fira Code', monospace; font-size: 10px; text-transform: uppercase; letter-spacing: 0.2em; color: #6366f1; margin-bottom: 12px; display: block; text-align: center; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="grid-overlay"></div>
    <div class="glow"></div>

    <div class="admin-card">
        <div class="text-center mb-10">
            <span class="status-badge">System Core v2.0</span>
            <div class="w-16 h-16 bg-indigo-600/20 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-indigo-500/30">
                <i data-lucide="shield-check" class="w-8 h-8 text-indigo-500"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tighter">Command <span class="text-indigo-500">Login</span></h1>
            <p class="text-slate-500 text-sm mt-2">Authorization required for system override.</p>
        </div>

        <?php if ($message): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-400 text-xs font-bold flex items-center gap-3">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="admin_login.php" class="space-y-6">
            <div class="relative">
                <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500"></i>
                <input type="text" name="email" required placeholder="Admin Email" class="input-admin text-sm">
            </div>

            <div class="relative">
                <i data-lucide="key" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500"></i>
                <input type="password" name="password" required placeholder="Security Key" class="input-admin text-sm">
            </div>

            <button type="submit" class="btn-admin flex items-center justify-center gap-2 group">
                <span>Unlock System</span>
                <i data-lucide="lock" class="w-4 h-4 group-hover:hidden"></i>
                <i data-lucide="unlock" class="w-4 h-4 hidden group-hover:block"></i>
            </button>
        </form>

        <div class="mt-8 pt-8 border-t border-white/5 text-center">
            <a href="login.php" class="text-xs font-bold text-slate-600 hover:text-slate-400 transition-colors uppercase tracking-widest flex items-center justify-center gap-2">
                <i data-lucide="arrow-left" class="w-3 h-3"></i>
                Return to User Terminal
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>