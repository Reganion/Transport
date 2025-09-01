<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Express Logistics - Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

   body {
    font-family: 'Poppins', sans-serif;
    background-color: white;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;  /* equal space on all sides */
}

.admin-login {
    display: flex;
    width: 100%;
    max-width: 1300px;
    min-height: 650px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
  
}

.left-section {
    position: relative;
    width: 50%;
  
    background-image: url("{{ asset('images/truck.png') }}");
    background-size: cover;     /* fills the box */
    background-position: center;
    background-repeat: no-repeat;
    flex-shrink: 0;
    display: flex;
}



    .logo {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 180px;
        height: 112px;
        background-image: url("{{ asset('images/expresslogo.png') }}");
        background-size: contain;
        background-position: center;
        background-repeat: no-repeat;
    }

    .right-section {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }

    .login-form {
        width: 100%;
        max-width: 560px;
    }

    .welcome-title {
        font-size: 30px;
        font-weight: 600;
        color: #002247;
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .login-subtitle {
        font-size: 18px;
        font-weight: 400;
        color: #737373;
        margin-bottom: 35px;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 16px;
        font-weight: 400;
        color: #737373;
        margin-bottom: 10px;
    }

    .form-group input {
        width: 100%;
        height: 60px;
        border: 1.5px solid #a1a1a1;
        border-radius: 12px;
        padding: 0 20px;
        font-size: 16px;
        font-family: 'Poppins', sans-serif;
        outline: none;
        background: white;
    }

    .form-group input:focus {
        border-color: #002247;
    }

    .password-container {
        position: relative;
    }

    .visibility-toggle {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .visibility-toggle:hover {
        opacity: 0.7;
    }

    .login-button {
        width: 100%;
        height: 65px;
        background-color: #002247;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        transition: background-color 0.2s ease;
        margin-top: 10px;
    }

    .login-button:hover {
        background-color: #001a38;
    }

    .login-button:active {
        transform: translateY(1px);
    }

    /* Responsive design */
    @media (max-width: 900px) {
        .admin-login {
            flex-direction: column;
            max-width: 500px;
        }
        
        .left-section {
            width: 100%;
            height: 250px;
        }
        
        .right-section {
            padding: 30px;
        }
        
        .welcome-title {
            font-size: 28px;
        }
        
        .login-subtitle {
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 15px;
        }
        
        .right-section {
            padding: 25px 20px;
        }
        
        .welcome-title {
            font-size: 24px;
        }
        
        .login-subtitle {
            font-size: 15px;
            margin-bottom: 25px;
        }
        
        .form-group input {
            height: 55px;
        }
        
        .login-button {
            height: 60px;
            font-size: 16px;
        }
        
        .logo {
            width: 140px;
            height: 90px;
        }
    }
</style>
<body>
    <div class="admin-login">
        <!-- Left side with background image and logo -->
        <div class="left-section">
            <div class="logo"></div>
        </div>

        <!-- Right side with login form -->
        <div class="right-section">
            <div class="login-form">
                <h1 class="welcome-title">Welcome to Express Logistics</h1>
                <p class="login-subtitle">Login as admin</p>

                <form>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password">
                            
                        </div>
                    </div>

                    <a href="{{ route('admin.dashboard') }}">
    <button type="button" class="login-button">Log in</button>
</a>

                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
    </script>
</body>
</html>