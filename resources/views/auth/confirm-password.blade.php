<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Password | OxDes Deployment Manager</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #f3f4f6;
            color: #172033;
            font-family: Arial, sans-serif;
        }
        .panel {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }
        h1 { margin-top: 0; font-size: 24px; }
        p { color: #596579; line-height: 1.6; }
        label { display: block; margin: 20px 0 8px; font-weight: 600; }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 16px;
        }
        button {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
            border: 0;
            border-radius: 7px;
            background: #172554;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .error { color: #b91c1c; font-size: 14px; }
    </style>
</head>
<body>
    <main class="panel">
        <h1>Confirm your password</h1>
        <p>For your security, confirm your account password before managing two-factor authentication.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first('password') }}</div>
        @endif

        <form method="POST" action="{{ route('password.confirm.store') }}">
            @csrf

            <label for="password">Account password</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
                autofocus
            >

            <button type="submit">Confirm password</button>
        </form>
    </main>
</body>
</html>
