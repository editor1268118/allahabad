<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendor Registration | ThePrayagraj.in Portal</title>
    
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px;
            position: relative;
            overflow-x: hidden;
        }

        .glow {
            position: absolute; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(232, 35, 42, 0.12) 0%, transparent 70%);
            border-radius: 50%; z-index: 1; filter: blur(60px);
        }
        .glow-1 { top: -200px; right: -200px; }
        .glow-2 { bottom: -200px; left: -200px; }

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

        .register-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 50px;
            width: 100%; max-width: 700px;
            z-index: 10;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
        }

        .reg-header { text-align: center; margin-bottom: 40px; }
        .reg-header h1 { color: #fff; font-size: 2.2rem; font-weight: 800; font-family: 'Nunito', sans-serif; }
        .reg-header p { color: rgba(255,255,255,0.5); font-size: 1rem; margin-top: 5px; }

        /* Step Indicator */
        .step-indicator { display: flex; justify-content: space-between; margin-bottom: 40px; position: relative; }
        .step-indicator::before { content: ''; position: absolute; top: 20px; left: 0; right: 0; height: 2px; background: var(--border); z-index: 1; }
        .step-dot { 
            width: 40px; height: 40px; background: var(--ink-light); border: 2px solid var(--border);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.4); font-weight: 800; z-index: 2; position: relative;
            transition: 0.4s;
        }
        .step-dot.active { background: var(--red); border-color: var(--red); color: #fff; box-shadow: 0 0 20px rgba(232,35,42,0.4); }
        .step-dot.completed { background: #16a34a; border-color: #16a34a; color: #fff; }
        .step-label { position: absolute; top: 50px; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; color: rgba(255,255,255,0.3); white-space: nowrap; left: 50%; transform: translateX(-50%); }
        .step-dot.active .step-label { color: var(--red); }

        .step-content { display: none; animation: fadeIn 0.5s ease both; }
        .step-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; color: rgba(255,255,255,0.7); font-size: 0.75rem; font-weight: 800; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .form-control {
            width: 100%; background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid var(--border); color: #fff;
            padding: 16px 20px; border-radius: 16px;
            font-size: 1rem; outline: none; transition: all 0.3s;
        }
        .form-control:focus { border-color: var(--red); background: rgba(255,255,255,0.08); }
        select.form-control { background-color: #24243e; }
        select.form-control option { background: #1a1a2e; color: #fff; }

        .row { display: flex; gap: 20px; }
        .col { flex: 1; }

        .btn-nav {
            padding: 16px 35px; border-radius: 16px; font-size: 1rem; font-weight: 800; cursor: pointer; transition: 0.3s; border: none;
        }
        .btn-next { background: var(--red); color: #fff; }
        .btn-next:hover { background: var(--red-dark); transform: translateY(-2px); box-shadow: 0 10px 25px rgba(232,35,42,0.3); }
        .btn-prev { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-prev:hover { background: rgba(255,255,255,0.2); }
        .btn-submit { background: #16a34a; color: #fff; }
        .btn-submit:hover { background: #14833b; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(22,163,74,0.3); }

        .reg-footer { text-align: center; margin-top: 40px; color: rgba(255,255,255,0.4); font-size: 0.9rem; }
        .reg-footer a { color: var(--red); text-decoration: none; font-weight: 700; }

        @media (max-width: 768px) { .row { flex-direction: column; gap: 0; } .register-card { padding: 40px 25px; } }
    </style>
</head>
<body>
    <a href="{{url('/')}}" class="back-link">
        <i class="fa fa-arrow-left"></i> Back to Website
    </a>

    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>

    <div class="register-card">
        <div class="reg-header">
            <h1>Join as Vendor</h1>
            <p>List your business on Prayagraj's #1 directory</p>
        </div>

        <div class="step-indicator">
            <div class="step-dot active" id="dot-1">1 <span class="step-label">Account</span></div>
            <div class="step-dot" id="dot-2">2 <span class="step-label">Business</span></div>
            <div class="step-dot" id="dot-3">3 <span class="step-label">Location</span></div>
        </div>

        @if($errors->any())
            <div style="background: rgba(232, 35, 42, 0.1); border: 1px solid var(--red); color: #ff8080; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 0.85rem;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{url('register')}}" method="POST" id="regForm">
            @csrf
            
            <!-- Step 1: Account -->
            <div class="step-content active" id="step-1">
                <div class="row">
                    <div class="col form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="col form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="john@mail.com" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                    </div>
                    <div class="col form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn-nav btn-next" onclick="nextStep(2)">Next Step <i class="fa fa-arrow-right ms-2"></i></button>
                </div>
            </div>

            <!-- Step 2: Business -->
            <div class="step-content" id="step-2">
                <div class="row">
                    <div class="col form-group">
                        <label>Business Name</label>
                        <input type="text" name="business_name" class="form-control" placeholder="e.g. Civil Lines Cafe" required>
                    </div>
                    <div class="col form-group">
                        <label>Category</label>
                        <select name="business_category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach(\App\Models\BusinessCategory::all() as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn-nav btn-prev" onclick="nextStep(1)"><i class="fa fa-arrow-left me-2"></i> Previous</button>
                    <button type="button" class="btn-nav btn-next" onclick="nextStep(3)">Next Step <i class="fa fa-arrow-right ms-2"></i></button>
                </div>
            </div>

            <!-- Step 3: Location -->
            <div class="step-content" id="step-3">
                <div class="row">
                    <div class="col form-group">
                        <label>Area in Allahabad</label>
                        <select name="location_id" class="form-control" required>
                            <option value="">Select Area</option>
                            @foreach(\App\Models\Location::all() as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col form-group">
                        <label>Business Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="+91 0000000000" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Full Business Address</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Complete address for customers..." required></textarea>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn-nav btn-prev" onclick="nextStep(2)"><i class="fa fa-arrow-left me-2"></i> Previous</button>
                    <button type="submit" class="btn-nav btn-submit">Create Account & Listing <i class="fa fa-check-circle ms-2"></i></button>
                </div>
            </div>
        </form>
        
        <div class="reg-footer">
            Already have an account? <a href="{{url('login')}}">Login here</a>
        </div>
    </div>

    <script>
        function nextStep(step) {
            // Validation (Basic check for required fields in current step)
            if (step > currentStep()) {
                const activeStep = document.querySelector('.step-content.active');
                const inputs = activeStep.querySelectorAll('input[required], select[required], textarea[required]');
                let valid = true;
                inputs.forEach(input => {
                    if (!input.value) {
                        input.style.borderColor = '#e8232a';
                        valid = false;
                    } else {
                        input.style.borderColor = 'rgba(255,255,255,0.1)';
                    }
                });
                if (!valid) return;
            }

            // Toggle Content
            document.querySelectorAll('.step-content').forEach(s => s.classList.remove('active'));
            document.getElementById('step-' + step).classList.add('active');

            // Update Dots
            document.querySelectorAll('.step-dot').forEach((dot, index) => {
                const dotNum = index + 1;
                dot.classList.remove('active', 'completed');
                if (dotNum < step) dot.classList.add('completed');
                if (dotNum === step) dot.classList.add('active');
            });
        }

        function currentStep() {
            const active = document.querySelector('.step-content.active');
            return parseInt(active.id.replace('step-', ''));
        }
    </script>
</body>
</html>
