<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('design/login.css') }}">
</head>
<body>
    <div class="login-box">
        <h2>Log on</h2>
        <form class="form-login" method="POST" action="{{ route('login.submit')}}">
            @csrf
            
            <input name="email" type="text" class="login-inputs" placeholder="Email">
            <input name="password" type="password" class="login-inputs" placeholder="Password">

            <button type="submit" class="login-buttons">Login</button>
            <a href="{{ route('sign') }}">sign up</a>
        </form>
    </div>
    

</body>
</html>