<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prodevly - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --secondary: #8b5cf6;
            --dark: #0f172a;
            --darker: #0a0f1c;
            --light: #e2e8f0;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --glow: 0 0 20px rgba(14, 165, 233, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--darker), var(--dark), #1e293b, var(--darker));
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            backdrop-filter: blur(16px);
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: var(--glow);
            animation: fadeIn 1s ease, float 6s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.1) 0%, transparent 70%);
            z-index: -1;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
            position: relative;
        }

        .logo {
            height: 80px;
            width: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 25px rgba(14, 165, 233, 0.7);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 25px rgba(14, 165, 233, 0.7); }
            50% { box-shadow: 0 0 35px rgba(14, 165, 233, 0.9); }
            100% { box-shadow: 0 0 25px rgba(14, 165, 233, 0.7); }
        }

        .logo i {
            font-size: 36px;
            color: white;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(14, 165, 233, 0.7);
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            border-radius: 3px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .label-text {
            color: var(--light);
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
            font-size: 14px;
        }

        .input-container {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            z-index: 1;
        }

        .text-input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--light);
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .text-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
        }

        .input-error {
            color: #f87171;
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
        }

        .input-error i {
            margin-right: 6px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-container {
            display: flex;
            align-items: center;
        }

        .checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox:checked {
            background: var(--primary);
            border-color: var(--primary);
        }

        .checkbox:checked::after {
            content: '✓';
            position: absolute;
            color: white;
            font-size: 12px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .remember-label {
            color: var(--light);
            font-size: 14px;
            margin-left: 8px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--light);
            font-size: 14px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: var(--primary);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.6);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::after {
            left: 100%;
        }

        .register-link {
            text-align: center;
            color: var(--light);
            font-size: 14px;
            margin-top: 20px;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            animation: floatElement 15s infinite linear;
        }

        @keyframes floatElement {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-1000px) rotate(720deg); }
        }

        .tech-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(14, 165, 233, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: -1;
        }

        .auth-session-status {
            padding: 12px 16px;
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.3);
            border-radius: 8px;
            color: #fecaca;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .input-error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 25px;
            }
            
            .title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="tech-grid"></div>
    
    <div class="floating-elements">
        <!-- Floating elements will be generated by JavaScript -->
    </div>
    
    <div class="container">
        <div class="login-card">
            <!-- Logo Prodevly -->
            <div class="logo-container">
                <img src="{{ asset('images/Prodevly logo.png') }}" alt="Logo" width="100" height="100">
            </div>

            
            <h1 class="title">Welcome to Prodevly</h1>
            
            <!-- Session Status -->
            <div class="auth-session-status" style="display: none;">
                <!-- Status message will appear here -->
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="label-text">Email</label>
                    <div class="input-container">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="text-input" 
                               value="{{ old('email') }}" required autofocus autocomplete="username" 
                               placeholder="Enter your email">
                    </div>
                    <div class="input-error-message">
                        <!-- Email error messages will appear here -->
                    </div>
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="label-text">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="text-input" 
                               required autocomplete="current-password" placeholder="Enter your password">
                    </div>
                    <div class="input-error-message">
                        <!-- Password error messages will appear here -->
                    </div>
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div class="remember-forgot">
                    <div class="remember-container">
                        <input type="checkbox" id="remember_me" name="remember" class="checkbox">
                        <label for="remember_me" class="remember-label">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    Log In
                </button>
            </form>
        </div>
    </div>

    <script>
        // Create floating elements
        const floatingContainer = document.querySelector('.floating-elements');
        const elementCount = 15;
        
        for (let i = 0; i < elementCount; i++) {
            const element = document.createElement('div');
            element.classList.add('floating-element');
            
            // Random size and position
            const size = Math.random() * 30 + 10;
            const left = Math.random() * 100;
            const animationDuration = Math.random() * 30 + 20;
            const animationDelay = Math.random() * 5;
            
            element.style.width = ${size}px;
            element.style.height = ${size}px;
            element.style.left = ${left}%;
            element.style.animationDuration = ${animationDuration}s;
            element.style.animationDelay = ${animationDelay}s;
            
            // Random shape
            if (Math.random() > 0.5) {
                element.style.borderRadius = '50%';
            } else {
                element.style.borderRadius = '5px';
            }
            
            floatingContainer.appendChild(element);
        }
        
        // Form validation
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.querySelector('.form-group:first-child .input-error-message');
        const passwordError = document.querySelector('.form-group:nth-child(2) .input-error-message');
        
        // Client-side validation (optional)
        emailInput.addEventListener('blur', function() {
            if (!this.value.includes('@') || !this.value.includes('.')) {
                emailError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter a valid email address';
                emailError.style.display = 'flex';
            } else {
                emailError.style.display = 'none';
            }
        });
        
        passwordInput.addEventListener('blur', function() {
            if (this.value.length < 5) { // Password minimal 5 karakter
                passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password must be at least 5 characters';
                passwordError.style.display = 'flex';
            } else {
                passwordError.style.display = 'none';
            }
        });
        
        // Form submission enhancement
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Reset error messages
            emailError.style.display = 'none';
            passwordError.style.display = 'none';
            
            // Email validation
            if (!emailInput.value.includes('@') || !emailInput.value.includes('.')) {
                emailError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter a valid email address';
                emailError.style.display = 'flex';
                isValid = false;
            }
            
            // Password validation (minimal 5 karakter)
            if (passwordInput.value.length < 5) {
                passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password must be at least 5 characters';
                passwordError.style.display = 'flex';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            } else {
                // Optional: Add loading state
                const submitBtn = document.querySelector('.submit-btn');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
                submitBtn.disabled = true;
                
                // Re-enable after 3 seconds if still on page (fallback)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });
        
        // Simulate session status (for demo purposes)
        // In real Laravel app, this would be handled by the backend
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status')) {
            const statusDiv = document.querySelector('.auth-session-status');
            statusDiv.textContent = urlParams.get('status');
            statusDiv.style.display = 'block';
        }
    </script>
</body>
</html>