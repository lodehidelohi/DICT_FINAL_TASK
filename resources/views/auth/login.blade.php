<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:sans-serif; background:#f4f6f8; display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .card { background:white; padding:36px; border-radius:12px; width:100%; max-width:400px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        h2 { color:#1a6b3c; margin-bottom:24px; font-size:22px; text-align:center; }
        .emoji { text-align:center; font-size:40px; margin-bottom:12px; }
        label { display:block; font-size:13px; font-weight:600; color:#555; margin-bottom:5px; }
        input { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:6px; font-size:14px; margin-bottom:16px; }
        input:focus { outline:none; border-color:#1a6b3c; }
        .error { background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; font-size:13px; margin-bottom:16px; }
        button { width:100%; padding:12px; background:#1a6b3c; color:white; border:none; border-radius:6px; font-size:15px; font-weight:600; cursor:pointer; }
        button:hover { background:#155c33; }
        p { text-align:center; margin-top:16px; font-size:13px; color:#666; }
        p a { color:#1a6b3c; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
<div class="card">
    <div class="emoji">🏓</div>
    <h2>Player Login</h2>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>No account? <a href="{{ route('register') }}">Register here</a></p>
</div>
</body>
</html>