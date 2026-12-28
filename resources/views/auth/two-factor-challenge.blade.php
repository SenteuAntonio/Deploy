<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-factor verification | OxDes</title>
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
        h1 { margin: 0 0 8px; font-size: 24px; }
        p { color: #64748b; font-size: 14px; line-height: 1.5; }
        label { display: block; margin: 20px 0 7px; font-size: 14px; font-weight: 600; }
        input {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1;
            border-radius: 7px; font-size: 16px;
        }
        button {
            width: 100%; margin-top: 15px; padding: 12px;
            border: 0; border-radius: 7px; background: #1d4ed8;
            color: white; font-size: 15px; font-weight: 600; cursor: pointer;
        }
        .error { margin-top: 16px; padding: 11px; border-radius: 7px; background: #fef2f2; color: #b91c1c; font-size: 14px; }
        .brand { margin-bottom: 25px; color: #1d4ed8; font-weight: 700; letter-spacing: .04em; }
        .divider { margin: 25px 0; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
<main class="panel">
    <div class="brand">OXDES</div>
    <h1>Two-factor verification</h1>
    <p>Enter the verification code from your authenticator app, or use one of your recovery codes.</p>

    @if ($errors->any())
        <div class="error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('two-factor.login.store') }}">
        @csrf
        <label for="code">Authenticator code</label>
        <input id="code" name="code" type="text"
               inputmode="numeric" autocomplete="one-time-code"
               autofocus>
        <button type="submit">Verify code</button>
    </form>

    <div class="divider"></div>

    <form method="POST" action="{{ route('two-factor.login.store') }}">
        @csrf
        <label for="recovery_code">Recovery code</label>
        <input id="recovery_code" name="recovery_code" type="text"
               autocomplete="off">
        <button type="submit">Use recovery code</button>
    </form>
</main>
</body>
</html>
