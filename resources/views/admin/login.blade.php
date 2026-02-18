<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">  
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('{{ asset('images/bg.jpg') }}') no-repeat center center/cover; 
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 350px;
            padding: 35px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            box-shadow: 0px 15px 40px rgba(0,0,0,0.25);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .login-box h3 {
            color: #52ac60ff;
            font-weight: 600;
            letter-spacing: 1px;
        }

        label {
            color: #52ac60ff;
            font-size: 14px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            color: black;
            border: none;
            border-radius: 8px;
        }

        .form-control::placeholder {
            color: #181a19ff;
            font-size: 10px;
        }

        .btn-success {
            width: 100%;
            border-radius: 25px;
            padding: 10px;
            font-weight: 500;
            border: none;
            color: #000;
        }

        .btn-success:hover {
            background: rgba(143, 234, 100, 0.8);
            color: #000;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h3 class="text-center mb-4">LOGIN</h3>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

       @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
       @endif


        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Username</label>
                <input type="text" class="form-control" name="username" placeholder="enter username" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" class="form-control" name="password" placeholder="enter password" required>
            </div>

            <button type="submit" class="btn btn-success">Login</button>
        </form>

        <script>
            window.history.pushState(null, "", window.location.href);
            window.onpopstate = function () {
                window.history.pushState(null, "", window.location.href);
                window.location.replace("/login");
            };
        </script>

    </div>

</body>
</html>







