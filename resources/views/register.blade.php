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
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <h2>Registro</h2>
                <div class="input-box">
                    <input type="text" name="name" required>
                    <label>Nombre Completo</label>
                </div>
                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit">Registrarse</button>
<<<<<<< HEAD
=======
                <a href="{{ route('google.login') }}" class="btn-google">Entrar con Google</a>
>>>>>>> 7e61d62 ( integración de Laravel Socialite con Google)
            </form>
        </div>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>