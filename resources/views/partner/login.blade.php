<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Partner Login') }} - Four</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg-body: #151521; --bg-card: #1e1e2d; --text-main: #fff; --text-secondary: #92929f; --color-primary: #009efd; --border-color: #2b2b40; --red: #f1416c; }
        body { margin: 0; font-family: 'Cairo', sans-serif; background: var(--bg-body); color: var(--text-main); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .box { width: 100%; max-width: 400px; padding: 40px; background: var(--bg-card); border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.5); text-align: center; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 10px; color: var(--color-primary); font-size: 1.6rem; font-weight: 700; margin-bottom: 10px; }
        p { color: var(--text-secondary); margin: 0 0 28px; }
        .g { margin-bottom: 18px; text-align: start; }
        label { display: block; margin-bottom: 8px; color: var(--text-secondary); font-size: .9rem; }
        input { width: 100%; padding: 12px 15px; background: rgba(0,0,0,.2); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); box-sizing: border-box; outline: none; }
        input:focus { border-color: var(--color-primary); }
        button { width: 100%; padding: 12px; background: var(--color-primary); color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; font-family: inherit; }
        .err { color: var(--red); font-size: .85rem; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="logo"><img src="/favicon.png" alt="Four" style="width: 44px; height: 44px; border-radius: 10px;"> Four · {{ __('Partner Portal') }}</div>
        <p>{{ __('Log in to follow your projects and income') }}</p>
        <form method="POST" action="{{ route('partner.login') }}">
            @csrf
            <div class="g">
                <label>{{ __('Username') }}</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
                @error('username')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="g">
                <label>{{ __('Password') }}</label>
                <input type="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit">{{ __('Login to Portal') }}</button>
        </form>
    </div>
</body>
</html>
