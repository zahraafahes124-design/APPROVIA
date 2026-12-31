
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | APPROVIA</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #f5f3ff, #eef2ff);
            color: #20213a;
        }
        .card {
            width: min(420px, 92%);
            background: white;
            padding: 42px;
            border-radius: 22px;
            box-shadow: 0 20px 60px #4338ca18;
            animation: appear .6s ease both;
        }
        .brand { color: #6657df; font-size: 27px; font-weight: 800; }
        h1 { margin: 28px 0 8px; font-size: 28px; }
        p { color: #77798d; margin-bottom: 26px; }
        label { display: block; margin: 17px 0 8px; font-weight: 600; }
        input {
            width: 100%; padding: 14px; border: 1px solid #e4e4ef;
            border-radius: 10px; outline: none; font-size: 15px;
        }
        input:focus { border-color: #7566ed; box-shadow: 0 0 0 3px #7566ed20; }
        button {
            width: 100%; margin-top: 24px; padding: 15px;
            border: 0; border-radius: 10px; color: white;
            background: linear-gradient(100deg, #6558df, #8b5cf6);
            font-size: 16px; font-weight: bold; cursor: pointer;
            transition: transform .2s, box-shadow .2s;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 8px 22px #6558df45; }
        .footer { text-align: center; margin-top: 24px; font-size: 14px; }
        a { color: #6558df; text-decoration: none; font-weight: bold; }
        .error { color: #dc3545; font-size: 13px; margin-top: 6px; }
        @keyframes appear {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">APPROVIA.</div>
        <h1>Welcome back</h1>
        <p>Sign in to manage your creative workflow.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Sign In →</button>
        </form>

        <div class="footer">
            Don't have an account?
            <a href="{{ route('register') }}">Create account</a>
        </div>
    </main>
</body>
</html>
