<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Secure administrator account</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #f3f4f6;
            color: #111827;
            font-family: Arial, sans-serif;
        }
        main {
            max-width: 560px;
            margin: 30px auto;
            padding: 28px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }
        h1 { margin-top: 0; font-size: 24px; }
        p { line-height: 1.6; color: #4b5563; }
        button, input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 7px;
            font-size: 15px;
        }
        button {
            border: 0;
            background: #111827;
            color: white;
            cursor: pointer;
        }
        input { border: 1px solid #d1d5db; }
        .error {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 7px;
            margin: 14px 0;
        }
        .success {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 7px;
        }
        .qr {
            text-align: center;
            margin: 24px 0;
        }
        .qr svg { max-width: 220px; height: auto; }
        .codes {
            padding: 16px;
            background: #f3f4f6;
            border-radius: 7px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
        [hidden] { display: none !important; }
    </style>
</head>
<body>
<main>
    <h1>Secure your administrator account</h1>

    <p>
        Two-factor authentication is required before accessing the deployment
        manager. Use an authenticator app that supports time-based one-time
        passwords (TOTP).
    </p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (auth()->user()->two_factor_confirmed_at)
        <div class="success">
            Two-factor authentication is already confirmed.
        </div>
        <p><a href="{{ route('admin.dashboard') }}">Continue to dashboard</a></p>
    @elseif (! auth()->user()->two_factor_secret)
        <form method="POST" action="{{ route('two-factor.enable') }}">
            @csrf
            <button type="submit">Enable two-factor authentication</button>
        </form>
    @else
        <h2>Step 1: Scan your QR code</h2>
        <div class="qr" id="qr-container">
            <p>Loading QR code...</p>
        </div>

        <h2>Step 2: Confirm your authenticator</h2>
        <p>Enter the current six-digit code from your authenticator app.</p>

        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <label for="code">Authenticator code</label>
            <input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                minlength="6"
                maxlength="6"
                required
            >
            <button type="submit">Confirm and secure account</button>
        </form>
    @endif

    @if (session('status') === 'two-factor-authentication-confirmed')
        <div class="success">Authenticator successfully confirmed.</div>
    @endif

    @if (auth()->user()->two_factor_confirmed_at)
        <hr>
        <h2>Recovery codes</h2>
        <p>
            Reveal these only when you are ready to store them securely.
            Each code should be treated as sensitive account access information.
        </p>

        <button type="button" id="reveal-codes">
            Reveal recovery codes
        </button>

        <div id="recovery-section" hidden>
            <pre class="codes" id="recovery-codes"></pre>
            <button type="button" id="hide-codes">Hide recovery codes</button>
        </div>
    @endif
</main>

<script>
(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    async function secureFetch(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                ...(options.headers || {})
            }
        });

        if (!response.ok) {
            throw new Error('Request failed. Please reload and try again.');
        }

        return response;
    }

    const qrContainer = document.getElementById('qr-container');

    if (qrContainer) {
        secureFetch(@json(route('two-factor.qr-code')))
            .then(response => response.json())
            .then(data => {
                if (!data.svg) {
                    throw new Error('QR code is not available.');
                }

                const parsed = new DOMParser().parseFromString(
                    data.svg,
                    'image/svg+xml'
                );

                const svg = parsed.documentElement;

                if (
                    svg.tagName.toLowerCase() !== 'svg' ||
                    parsed.querySelector('parsererror') ||
                    parsed.querySelector('script, foreignObject')
                ) {
                    throw new Error('Invalid QR code response.');
                }

                qrContainer.replaceChildren(
                    document.importNode(svg, true)
                );
            })
            .catch(() => {
                qrContainer.textContent =
                    'Unable to load QR code. Reload the page and try again.';
            });
    }

    const revealButton = document.getElementById('reveal-codes');
    const hideButton = document.getElementById('hide-codes');
    const recoverySection = document.getElementById('recovery-section');
    const recoveryOutput = document.getElementById('recovery-codes');

    if (revealButton) {
        revealButton.addEventListener('click', async () => {
            revealButton.disabled = true;

            try {
                const response = await secureFetch(
                    @json(route('two-factor.recovery-codes'))
                );

                const codes = await response.json();

                if (!Array.isArray(codes) || !codes.every(
                    code => typeof code === 'string'
                )) {
                    throw new Error('Invalid recovery-code response.');
                }

                recoveryOutput.textContent = codes.join('\n');
                recoverySection.hidden = false;
                revealButton.hidden = true;
            } catch (error) {
                alert(error.message);
            } finally {
                revealButton.disabled = false;
            }
        });
    }

    if (hideButton) {
        hideButton.addEventListener('click', () => {
            recoveryOutput.textContent = '';
            recoverySection.hidden = true;
            revealButton.hidden = false;
        });
    }
})();
</script>
</body>
</html>
