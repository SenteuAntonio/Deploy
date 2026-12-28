<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | OxDes Deployment Manager</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; padding: 24px;
            background: #f1f5f9; color: #172033;
            font-family: Arial, sans-serif;
        }
        .panel {
            width: 100%; max-width: 420px; padding: 34px;
            background: white; border: 1px solid #e2e8f0;
            border-radius: 14px; box-shadow: 0 12px 35px #0f172a12;
        }
        h1 { margin: 0 0 8px; font-size: 25px; }
        .muted { color: #64748b; font-size: 14px; line-height: 1.5; }
        label { display: block; margin: 20px 0 7px; font-size: 14px; font-weight: 600; }
        input[type=email], input[type=password] {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1;
            border-radius: 7px; font-size: 15px;
        }
        input:focus { outline: 2px solid #93c5fd; border-color: #2563eb; }
        button {
            width: 100%; margin-top: 22px; padding: 13px;
            border: 0; border-radius: 7px; background: #1d4ed8;
            color: white; font-size: 15px; font-weight: 600; cursor: pointer;
        }
        .remember { display: flex; align-items: center; gap: 8px; margin-top: 17px; font-size: 14px; }
        .error { margin-top: 16px; padding: 11px; border-radius: 7px; background: #fef2f2; color: #b91c1c; font-size: 14px; }
        .brand { margin-bottom: 25px; color: #1d4ed8; font-weight: 700; letter-spacing: .04em; }
    </style>
</head>
<body>
<main class="panel">
    <div class="brand">OXDES</div>
    <h1>Sign in</h1>
    <p class="muted">Access the deployment management console.</p>

    @if ($errors->any())
        <div class="error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="error" style="background:#eff6ff;color:#1d4ed8">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="email">Email address</label>
        <input id="email" type="email" name="email"
               value="{{ old('email') }}" autocomplete="username"
               required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password"
               autocomplete="current-password" required>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit">Sign in</button>
    </form>
</main>
</body>
</html>
