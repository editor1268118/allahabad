<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | ThePrayagraj.in Portal</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        :root {
            --red: #e8232a;
            --red-dark: #c01a20;
            --ink: #1a1a2e;
            --ink-light: #2d2d44;
            --border: rgba(255, 255, 255, 0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background: var(--ink);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Ambient Glow */
        .glow {
            position: absolute; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(232, 35, 42, 0.15) 0%, transparent 70%);
            border-radius: 50%; z-index: 1; filter: blur(50px);
        }
        .glow-1 { top: -200px; left: -200px; }
        .glow-2 { bottom: -200px; right: -200px; }

        .back-link {
            position: absolute; top: 30px; left: 30px;
            color: #fff; text-decoration: none; font-weight: 700;
            display: flex; align-items: center; gap: 8px;
            z-index: 100; transition: all 0.3s;
            background: rgba(255,255,255,0.05); padding: 10px 20px;
            border-radius: 50px; border: 1px solid var(--border);
            font-size: 14px;
        }
        .back-link:hover { background: var(--red); border-color: var(--red); transform: translateX(-5px); }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 60px 50px;
            width: 100%; max-width: 460px;
            z-index: 10;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
        }

        .login-header { text-align: center; margin-bottom: 40px; }
        .login-header h1 { color: #fff; font-size: 2.2rem; font-weight: 800; font-family: 'Nunito', sans-serif; }
        .login-header p { color: rgba(255,255,255,0.5); font-size: 0.95rem; margin-top: 5px; }

        .form-group { margin-bottom: 25px; }
        .form-group label {
            display: block; color: rgba(255,255,255,0.7);
            font-size: 0.75rem; font-weight: 800; margin-bottom: 10px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .form-control {
            width: 100%; background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid var(--border); color: #fff;
            padding: 16px 20px; border-radius: 16px;
            font-size: 1rem; outline: none; transition: all 0.3s;
        }
        .form-control:focus { border-color: var(--red); background: rgba(255,255,255,0.08); box-shadow: 0 0 0 4px rgba(232, 35, 42, 0.15); }

        .btn-login {
            width: 100%; background: var(--red); color: #fff;
            border: none; padding: 18px; border-radius: 16px;
            font-size: 1rem; font-weight: 800; cursor: pointer;
            transition: all 0.3s; margin-top: 15px;
            box-shadow: 0 10px 30px rgba(232, 35, 42, 0.3);
        }
        .btn-login:hover { background: var(--red-dark); transform: translateY(-3px); box-shadow: 0 15px 40px rgba(232, 35, 42, 0.4); }

        .login-footer { text-align: center; margin-top: 40px; color: rgba(255,255,255,0.4); font-size: 0.9rem; }
        .login-footer a { color: var(--red); text-decoration: none; font-weight: 700; transition: 0.3s; }
        .login-footer a:hover { color: #fff; }

        @media (max-width: 500px) {
            .login-card { padding: 40px 30px; border-radius: 0; height: 100vh; max-width: 100%; }
            .back-link { top: 20px; left: 20px; }
        }
    </style>
</head>

<body>
    <a href="{{url('/')}}" class="back-link">
        <i class="fa fa-arrow-left"></i> Back to Website
    </a>

    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>

    <div class="login-card">
        <div class="login-header">
            <h1>Sign In</h1>
            <p>Access your Prayagraj business portal</p>
        </div>

        @if($errors->any())
            <div style="background: rgba(232, 35, 42, 0.1); border: 1px solid var(--red); color: #ff8080; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 0.85rem;">
                <i class="fa fa-exclamation-circle me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{url('login')}}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input class="form-control" type="email" name="email" placeholder="e.g. admin@mail.com" required autofocus />
            </div>

            <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" placeholder="••••••••" required />
            </div>

            <button type="submit" class="btn-login">Login to Dashboard</button>
        </form>

        <div class="login-footer">
            Don't have an account? <a href="{{url('register')}}">Join as Vendor</a>
        </div>
    </div>

</body>

</html>
</body>

</html>