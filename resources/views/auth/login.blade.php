
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dhaba Delivery | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f6f5f2;
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 1250px;
            min-height: 680px;
            margin: auto;
            display: flex;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(0,0,0,0.08);
        }

        /* LEFT FOOD SECTION */

        .food-section {
            width: 52%;
            position: relative;
            background:
                linear-gradient(
                    180deg,
                    rgba(0,0,0,0.15),
                    rgba(0,0,0,0.75)
                ),
                url('https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=1200&q=85');

            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            color: #fff;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: #ffb13b;
        }

        .food-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 49px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .food-content p {
            color: #eee;
            font-size: 16px;
            line-height: 1.8;
            max-width: 390px;
        }

        .food-tag {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 18px;
            border-radius: 30px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .food-footer {
            color: #ddd;
            font-size: 13px;
        }

        /* RIGHT LOGIN SECTION */

        .form-section {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px;
        }

        .login-box {
            width: 100%;
            max-width: 390px;
        }

        .welcome-text {
            color: #e58b21;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-box h2 {
            font-size: 35px;
            font-weight: 800;
            color: #222;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 38px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #444;
            margin-bottom: 9px;
        }

        .form-control {
            height: 54px;
            border-radius: 12px;
            border: 1px solid #e7e7e7;
            background: #fafafa;
            padding: 12px 16px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #ef9a32;
            box-shadow: 0 0 0 4px rgba(239,154,50,0.12);
            background: #fff;
        }

        .login-btn {
            height: 54px;
            width: 100%;
            border: none;
            border-radius: 12px;
            background: #e98b24;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            margin-top: 12px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #cf7414;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(233,139,36,0.25);
        }

        .security-note {
            margin-top: 30px;
            padding: 14px;
            background: #fff8ef;
            border-radius: 12px;
            color: #98703d;
            font-size: 12px;
            text-align: center;
        }

        .error-message {
            background: #fff0f0;
            color: #cf3030;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media(max-width: 768px) {
            .login-wrapper {
                padding: 12px;
            }

            .login-container {
                flex-direction: column;
                min-height: auto;
            }

            .food-section {
                width: 100%;
                min-height: 300px;
                padding: 25px;
            }

            .food-content h1 {
                font-size: 32px;
            }

            .food-footer {
                display: none;
            }

            .form-section {
                width: 100%;
                padding: 35px 25px;
            }

            .login-box h2 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <!-- LEFT FOOD IMAGE -->
        <div class="food-section">

            <div class="brand">
                DHABA<span>.</span>
            </div>

            <div class="food-content">

                <div class="food-tag">
                    🍽️ Fresh Food • Fast Delivery
                </div>

                <h1>
                    Good Food.<br>
                    Good Mood.<br>
                    Great Service.
                </h1>

                <p>
                    Manage your restaurant, handle orders
                    and deliver happiness to every customer.
                </p>

            </div>

            <div class="food-footer">
                © 2026 Dhaba Delivery. All rights reserved.
            </div>

        </div>


        <!-- RIGHT LOGIN FORM -->
        <div class="form-section">

            <div class="login-box">

                <div class="welcome-text">
                    Welcome Back
                </div>

                <h2>Login to Dashboard</h2>

                <p class="subtitle">
                    Enter your credentials to access your account.
                </p>

                @if($errors->any())
                    <div class="error-message">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('customer.login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-4">

                        <label class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="admin@dhaba.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <button type="submit" class="login-btn">
                        Login to Dashboard →
                    </button>

                </form>

                <div class="security-note">
                    🔒 Secure Login · Authorized Access Only
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
