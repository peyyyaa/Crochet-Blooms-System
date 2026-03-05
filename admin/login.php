<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: /crochet-bloomsv2/admin/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Crochet Blooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --brown-dark:  #5C3317;
            --brown-mid:   #7B4A22;
            --brown-warm:  #9B5E2A;
            --gold:        #F5C27A;
            --cream:       #FDF6EE;
            --cream-dark:  #F5EBD8;
            --text-light:  #9B7355;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #5C3317 0%, #9B5E2A 60%, #C4895A 100%);
            font-family: 'DM Sans', sans-serif;
            padding: 20px;
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(44,26,14,0.30);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, var(--brown-dark), var(--brown-warm));
            padding: 32px 28px 24px;
            text-align: center;
            color: #fff;
        }
        .login-header .brand-icon {
            width: 60px; height: 60px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: var(--gold);
            margin-bottom: 12px;
        }
        .login-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }
        .login-header p {
            font-size: 13px;
            color: rgba(255,255,255,0.72);
            margin: 0;
        }

        .login-body { padding: 28px; }

        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--brown-mid);
            margin-bottom: 6px;
        }
        .field-input {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--cream-dark);
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field-input:focus-within {
            border-color: var(--brown-warm);
            box-shadow: 0 0 0 3px rgba(155,94,42,0.10);
        }
        .field-icon {
            width: 42px;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-light);
            font-size: 16px;
            flex-shrink: 0;
            background: var(--cream);
            height: 44px;
        }
        .field-input input {
            flex: 1;
            border: none;
            outline: none;
            padding: 11px 14px;
            font-size: 14px;
            color: #2C1A0E;
            font-family: 'DM Sans', sans-serif;
            background: #fff;
        }
        .field-input input::placeholder { color: #c4a989; }

        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--brown-dark), var(--brown-warm));
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            font-family: 'DM Sans', sans-serif;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 6px;
        }
        .login-btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .login-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .error-msg {
            background: #f8d7da;
            color: #721c24;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            margin-bottom: 16px;
            display: none;
        }
        .error-msg.show { display: block; }

        .login-footer {
            text-align: center;
            padding: 0 28px 24px;
        }
        .login-footer a {
            color: var(--text-light);
            font-size: 12.5px;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px;
            transition: color 0.15s;
        }
        .login-footer a:hover { color: var(--brown-dark); }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-header">
                <div class="brand-icon"><i class="bi bi-flower1"></i></div>
                <h1>Crochet Blooms</h1>
                <p>Admin Dashboard — Sign in to continue</p>
            </div>

            <div class="login-body">
                <div class="error-msg" id="errorMsg"></div>

                <form id="loginForm">
                    <div class="field">
                        <label>Email Address</label>
                        <div class="field-input">
                            <span class="field-icon"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" placeholder="admin@crochetblooms.com" required autocomplete="email">
                        </div>
                    </div>
                    <div class="field">
                        <label>Password</label>
                        <div class="field-input">
                            <span class="field-icon"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                        </div>
                    </div>
                    <button type="submit" class="login-btn" id="loginBtn">
                        <i class="bi bi-shield-lock-fill"></i> Sign In to Dashboard
                    </button>
                </form>
            </div>

            <div class="login-footer">
                <a href="/crochet-bloomsv2/"><i class="bi bi-house"></i> Back to Shop</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const err = document.getElementById('errorMsg');
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Signing in…';
            err.classList.remove('show');

            try {
                const res  = await fetch('/crochet-bloomsv2/admin/api/auth.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email:    e.target.email.value,
                        password: e.target.password.value
                    })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    window.location.href = '/crochet-bloomsv2/admin/';
                } else {
                    err.textContent = data.message || 'Invalid email or password.';
                    err.classList.add('show');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-shield-lock-fill"></i> Sign In to Dashboard';
                }
            } catch (ex) {
                err.textContent = 'Connection error. Please try again.';
                err.classList.add('show');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-shield-lock-fill"></i> Sign In to Dashboard';
            }
        });
    </script>
</body>
</html>
