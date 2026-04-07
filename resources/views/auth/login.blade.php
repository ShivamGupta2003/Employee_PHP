<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login </title>
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>




<body>

    <div>
        <h1>Employee Login</h1>

        <!-- 
@if ($errors->any())
    <div>
        @foreach ($errors->all() as $e)
            <p>{{ $e }}</p>
        @endforeach
    </div>
@endif -->

        <div class="lgnbx">
            <form action="{{route('login')}}" method="POST">
                @csrf
                <div class="form">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter E-Mail" value="{{old('email')}}" required>

                    @error('email')
                    <div style="color:red;">{{$message}}</div>
                    @enderror

                </div>
                <div class="form">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter Password" required>
                </div>
                @error('password')
                <div style="color:red;">{{$message}}</div>
                @enderror
                <button type="submit">Login</button>
            </form>

            <p>Don't have an account? <a href="{{ route('register') }}">Create Account</a></p>
        </div>

    </div>
</body>

</html>