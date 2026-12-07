<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Welcome') | Dhaba Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #fffaf5;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            padding: 22px;
        }

        .food-panel {
            width: 52%;
            min-height: calc(100vh - 44px);
            border-radius: 25px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(25,12,5,.12), rgba(25,12,5,.88)),
                url('https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=1400&q=90') center/cover;
            display: flex;
            align-items: flex-end;
            padding: 55px;
            color: white;
        }

        .food-panel-content {
            max-width: 550px;
            position: relative;
            z-index: 2;
        }

        .brand {
            position: absolute;
            top: 35px;
            left: 40px;
            font-size: 25px;
            font-weight: 800;
            color: white;
            z-index: 2;
        }

        .brand i { color: #ffb347; }

        .food-tag {
            display: inline-block;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.3);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 20px;
            backdrop-filter: blur(8px);
        }

        .food-panel h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 60px);
            line-height: 1.13;
            margin-bottom: 18px;
        }

        .food-panel p {
            color: #f1e9e2;
            font-size: 16px;
            line-height: 1.8;
        }

        .food-bottom {
            display: flex;
            gap: 25px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .food-bottom strong {
            display: block;
            font-size: 20px;
        }

        .food-bottom small { color: #e8dcd2; }

        .auth-panel {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
        }

        .mobile-brand {
            display: none;
            color: #ed5a24;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .auth-heading {
            font-size: 32px;
            font-weight: 800;
            color: #241b16;
            margin-bottom: 8px;
            letter-spacing: -.8px;
        }

        .auth-subtitle {
            color: #8b817a;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 700;
            font-size: 13px;
            color: #42372f;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a69a91;
            z-index: 3;
        }

        .input-group-custom input {
            width: 100%;
            height: 54px;
            border: 1px solid #eee4dc;
            border-radius: 12px;
            padding: 0 45px;
            background: #fff;
            outline: none;
            font-size: 14px;
            transition: .2s;
        }

        .input-group-custom input:focus {
            border-color: #ed6a35;
            box-shadow: 0 0 0 4px rgba(237,106,53,.10);
        }

        .auth-btn {
            width: 100%;
            height: 54px;
            border: 0;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 15px;
            background: linear-gradient(135deg, #f47a35, #e84924);
            box-shadow: 0 8px 20px rgba(232,73,36,.22);
            transition: .2s;
        }

        .auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(232,73,36,.3);
        }

        .auth-switch {
            text-align: center;
            margin-top: 25px;
            color: #81766e;
            font-size: 14px;
        }

        .auth-switch a {
            color: #e9572b;
            font-weight: 800;
            text-decoration: none;
        }

        .auth-footer {
            text-align: center;
            margin-top: 35px;
            color: #a69a91;
            font-size: 12px;
        }

        .alert { font-size: 13px; border-radius: 10px; }

        @media(max-width: 900px) {
            .food-panel { width: 45%; padding: 30px; }
            .auth-panel { width: 55%; padding: 20px; }
            .food-panel h1 { font-size: 38px; }
        }

        @media(max-width: 650px) {
            .auth-wrapper { padding: 0; }
            .food-panel { display: none; }
            .auth-panel {
                width: 100%;
                min-height: 100vh;
                padding: 28px 22px;
            }
            .mobile-brand { display: block; }
            .auth-heading { font-size: 29px; }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="auth-wrapper">

    <div class="food-panel">
        <div class="brand">
            <i class="bi bi-fire"></i> Dhaba Express
        </div>

        <div class="food-panel-content">
            <span class="food-tag">
                <i class="bi bi-stars"></i> Freshly prepared, full of flavour
            </span>

            <h1>Good food.<br>Good mood.<br>Great memories.</h1>

            <p>
                From our kitchen to your doorstep, enjoy the authentic
                taste of your favourite dhaba meals. Fresh, delicious
                and made with love.
            </p>

            <div class="food-bottom">
                <div>
                    <strong><i class="bi bi-heart-fill text-warning"></i> Fresh</strong>
                    <small>Made with love</small>
                </div>
                <div>
                    <strong><i class="bi bi-lightning-fill text-warning"></i> Fast</strong>
                    <small>At your doorstep</small>
                </div>
                <div>
                    <strong><i class="bi bi-star-fill text-warning"></i> Tasty</strong>
                    <small>Every single bite</small>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">

            <div class="mobile-brand">
                <i class="bi bi-fire"></i> Dhaba Express
            </div>

            @yield('content')

            <div class="auth-footer">
                © {{ date('Y') }} Dhaba Express. Made with
                <i class="bi bi-heart-fill text-danger"></i> for food lovers.
            </div>

        </div>
    </div>

</div>

@stack('scripts')
</body>
</html>
