<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="{{ asset('design/login.css') }}">
</head>
<body>
    <div class="sign-box">
        <h2>Sign up</h2>
        <form class="form-sign" method="POST" action="{{ route('sign.submit')}}">
            @csrf
            
            <input name="name" type="text" class="login-inputs" placeholder="User">
            <input name="email" type="text" class="login-inputs" placeholder="Email">
            <input name="password" type="password" class="login-inputs" placeholder="Password">

            <button type="submit" class="login-buttons">Sign</button>
            <a href="{{ route('login') }}">log on</a>
        </form>
    </div>
</body>
</html>