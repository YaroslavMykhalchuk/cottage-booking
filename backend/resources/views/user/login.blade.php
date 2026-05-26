<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous" defer></script>
</head>
<body>
<main class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 text-center mb-4">Вхід до акаунта</h1>

                    <form class="needs-validation" action="{{ route('login') }}" method="post">
                        @csrf

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required />
                            <label for="email">Електронна пошта</label>
                            <div class="invalid-feedback">Вкажи коректний email.</div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Пароль" required />
                            <label for="password">Пароль</label>
                            <div class="invalid-feedback">Вкажи пароль.</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a class="link-primary link-offset-1" href="/password/forgot">Забули пароль?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Увійти</button>

                        <p class="text-center text-body-secondary mt-3 mb-0">
                            Немає акаунта? <a href="{{ route('register') }}" class="link-primary link-offset-1">Зареєструватися</a>
                        </p>
                    </form>
                </div>
            </div>

            <p class="text-center text-body-secondary small mt-3 mb-0">
                © <span id="year">Booking cottage {{ now()->year }}</span>
            </p>
        </div>
    </div>
</main>
</body>
</html>
