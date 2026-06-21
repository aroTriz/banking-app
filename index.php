<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
<title>FinBank</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0f0f23;color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center}
.login{padding:2rem;width:100%;max-width:380px}
.login h1{font-size:2rem;margin-bottom:.3rem;background:linear-gradient(135deg,#667eea,#764ba2);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.login p{color:#888;margin-bottom:2rem;font-size:.9rem}
.input-group{margin-bottom:1rem}
.input-group label{display:block;font-size:.8rem;color:#aaa;margin-bottom:.4rem}
.input-group input{width:100%;padding:.85rem 1rem;border:1px solid #2a2a4a;border-radius:12px;background:#1a1a35;color:#fff;font-size:1rem;outline:none;transition:border .2s}
.input-group input:focus{border-color:#667eea}
.btn{width:100%;padding:.85rem;border:none;border-radius:12px;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-size:1rem;font-weight:600;cursor:pointer;transition:transform .15s,opacity .15s}
.btn:active{transform:scale(.97)}
.error{color:#ff6b6b;font-size:.85rem;margin-top:.5rem;display:none}
.logo{font-size:2.5rem;margin-bottom:.5rem}
</style>
</head>
<body>
<div class="login">
<div class="logo">🏦</div>
<h1>FinBank</h1>
<p>Your personal finance tracker</p>
<div class="input-group">
<label>Username</label>
<input type="text" id="username" placeholder="Enter username" autocomplete="off">
</div>
<div class="input-group">
<label>Password</label>
<input type="password" id="password" placeholder="Enter password">
</div>
<button class="btn" id="loginBtn">Sign In</button>
<div class="error" id="errorMsg">Invalid credentials</div>
</div>

<script>
document.getElementById('loginBtn').onclick = async function() {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    if (!username || !password) {
        document.getElementById('errorMsg').textContent = 'Please fill in all fields';
        document.getElementById('errorMsg').style.display = 'block';
        return;
    }
    try {
        const res = await fetch('api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({username, password})
        });
        const data = await res.json();
        if (data.success) {
            window.location.href = 'dashboard.php';
        } else {
            document.getElementById('errorMsg').textContent = data.error || 'Login failed';
            document.getElementById('errorMsg').style.display = 'block';
        }
    } catch(e) {
        document.getElementById('errorMsg').textContent = 'Connection error';
        document.getElementById('errorMsg').style.display = 'block';
    }
};
document.getElementById('password').onkeydown = function(e) {
    if (e.key === 'Enter') document.getElementById('loginBtn').click();
};
</script>
</body>
</html>
