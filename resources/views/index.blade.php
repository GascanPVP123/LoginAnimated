<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Animated Login Form using HTML CSS</title>

    @vite(['resources/css/styles.css'])

    </head>

<body>
    <section>
        <div class="login-box">
            <form action="{{ route('login.post') }}" method="POST">
                @csrf <h2>Login</h2>
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox">Recuerdamelo</label>
                    <a href="{{ route('password.request') }}">Olvidaste tu contraseña?</a>
                </div>
                <button type="submit">Iniciar Sesión</button>
                <div class="register-link">
                    <p>No tienes una cuenta asociada? <a href="{{ route('register') }}">Registrarse</a></p>
                </div>
<<<<<<< HEAD
=======
                <a href="{{ route('google.login') }}" class="btn-google">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google Logo">
                    Entrar con Google
                </a>
>>>>>>> 7e61d62 ( integración de Laravel Socialite con Google)
            </form>
        </div>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>