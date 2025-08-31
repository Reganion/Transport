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
        padding: 20px;
    }

    .admin-login {
        display: flex;
        width: 100%;
        max-width: 1300px;
        height: auto;
        min-height: 650px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        border-radius: 20px;
        overflow: hidden;
    }
.left-section {
    position: relative;
    width: 40%;
    background-color: #d9d9d9;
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
                            <button type="button" class="visibility-toggle" onclick="togglePassword()">
                                <svg width="24" height="24" viewBox="0 0 28 28" fill="none">
                                    <path d="M18.5485 15.3226L16.878 13.6521C17.0508 12.7496 16.7916 11.9047 16.1004 11.1175C15.4091 10.3302 14.5162 10.023 13.4218 10.1958L11.7512 8.5253C12.0777 8.37169 12.4089 8.25648 12.7449 8.17967C13.0809 8.10287 13.441 8.06447 13.825 8.06447C15.2651 8.06447 16.4892 8.5685 17.4973 9.57658C18.5053 10.5846 19.0094 11.8087 19.0094 13.2488C19.0094 13.6329 18.971 13.9929 18.8942 14.3289C18.8174 14.6649 18.7021 14.9962 18.5485 15.3226ZM22.2352 18.9517L20.5647 17.3387C21.2943 16.7819 21.9424 16.1723 22.5088 15.5098C23.0753 14.8474 23.5601 14.0937 23.9633 13.2488C23.0033 11.3095 21.6256 9.76859 19.8302 8.62611C18.0349 7.48362 16.0332 6.91238 13.825 6.91238C13.2682 6.91238 12.7209 6.95079 12.1833 7.02759C11.6456 7.1044 11.1176 7.21961 10.5992 7.37322L8.81343 5.58749C9.60069 5.26106 10.4071 5.01625 11.2328 4.85303C12.0585 4.68982 12.9225 4.60822 13.825 4.60822C16.7244 4.60822 19.307 5.40987 21.5728 7.01319C23.8385 8.61651 25.4802 10.6951 26.4979 13.2488C26.0563 14.3817 25.4754 15.433 24.7554 16.4027C24.0353 17.3723 23.1953 18.222 22.2352 18.9517ZM22.8112 26.037L17.9725 21.2558C17.3004 21.467 16.6236 21.6254 15.9419 21.7311C15.2603 21.8367 14.5546 21.8895 13.825 21.8895C10.9256 21.8895 8.343 21.0878 6.07723 19.4845C3.81147 17.8812 2.16975 15.8026 1.15208 13.2488C1.55531 12.2312 2.06414 11.2855 2.67859 10.4118C3.29303 9.53817 3.99388 8.75572 4.78114 8.06447L1.61291 4.83863L3.22583 3.22572L24.4242 24.4241L22.8112 26.037ZM6.39406 9.67738C5.83721 10.1766 5.32838 10.7239 4.86754 11.3191C4.40671 11.9143 4.01308 12.5576 3.68666 13.2488C4.64673 15.1882 6.02443 16.7291 7.81976 17.8716C9.61509 19.0141 11.6168 19.5853 13.825 19.5853C14.209 19.5853 14.5834 19.5613 14.9483 19.5133C15.3131 19.4653 15.6875 19.4125 16.0716 19.3549L15.0347 18.2604C14.8235 18.318 14.6219 18.3612 14.4298 18.39C14.2378 18.4188 14.0362 18.4332 13.825 18.4332C12.3849 18.4332 11.1608 17.9292 10.1527 16.9211C9.14465 15.913 8.64062 14.6889 8.64062 13.2488C8.64062 13.0376 8.65502 12.836 8.68382 12.644C8.71262 12.452 8.75583 12.2504 8.81343 12.0392L6.39406 9.67738Z" fill="#A3A3A3"/>
                                </svg>
                            </button>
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