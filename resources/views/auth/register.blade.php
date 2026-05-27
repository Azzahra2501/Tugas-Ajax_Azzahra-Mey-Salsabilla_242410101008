<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dailo Register</title>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Manrope',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
            linear-gradient(
                135deg,
                #fff5f7,
                #eef4ff,
                #f7f2ff
            );
            overflow:hidden;
            position:relative;
            padding:20px;
        }

        body::before{
            content:"";
            position:absolute;
            width:420px;
            height:420px;
            border-radius:50%;
            background:#ff7eb6;
            filter:blur(130px);
            opacity:.22;
            top:-140px;
            left:-120px;
        }

        body::after{
            content:"";
            position:absolute;
            width:420px;
            height:420px;
            border-radius:50%;
            background:#8b5cf6;
            filter:blur(130px);
            opacity:.22;
            bottom:-140px;
            right:-120px;
        }

        .card{
            width:390px;
            background:rgba(255,255,255,.72);
            backdrop-filter:blur(22px);
            border:1px solid rgba(255,255,255,.5);
            border-radius:32px;
            padding:34px;
            position:relative;
            z-index:10;
            box-shadow:
            0 14px 40px rgba(124,77,255,.08);
        }

        .logo{
            font-size:34px;
            font-weight:800;
            text-align:center;
            margin-bottom:8px;
            background:
            linear-gradient(
                135deg,
                #7c4dff,
                #ff4fa3
            );
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .desc{
            text-align:center;
            color:#71717a;
            font-size:13px;
            line-height:1.7;
            margin-bottom:30px;
        }

        .group{
            margin-bottom:18px;
        }

        .group label{
            display:block;
            margin-bottom:8px;
            color:#454b68;
            font-size:13px;
            font-weight:700;
        }

        .group input{
            width:100%;
            border:none;
            outline:none;
            padding:15px;
            border-radius:16px;
            background:white;
            border:2px solid #edf0ff;
            font-size:14px;
            transition:.3s;
            color:#1e1e2f;
        }

        .group input:focus{
            border-color:#8b5cf6;
            box-shadow:
            0 0 0 4px rgba(139,92,246,.10);
        }

        .group input::placeholder{
            color:#a1a1aa;
        }

        .btn{
            width:100%;
            border:none;
            padding:16px;
            border-radius:18px;
            cursor:pointer;
            background:
            linear-gradient(
                135deg,
                #7c4dff,
                #a855f7,
                #ff4fa3
            );
            color:white;
            font-size:14px;
            font-weight:700;
            transition:.3s;
            margin-top:10px;
            box-shadow:
            0 12px 24px rgba(124,77,255,.20);
        }

        .btn:hover{
            transform:translateY(-2px);
        }

        .bottom{
            margin-top:24px;
            text-align:center;
            color:#71717a;
            font-size:13px;
        }

        .bottom a{
            text-decoration:none;
            color:#7c4dff;
            font-weight:700;
        }

        .error{
            background:#ffe4e6;
            color:#e11d48;
            padding:14px;
            border-radius:16px;
            margin-bottom:18px;
            font-size:13px;
            display:none;
            font-weight:600;
        }

    </style>
</head>
<body>

<div class="card">

    <div class="logo">
        Dailo
    </div>

    <div class="desc">
        Buat akun baru untuk mulai mengatur
        aktivitas harian dengan lebih terorganisir.
    </div>

    <div class="error"
         id="errorBox"></div>

    <div class="group">

        <label>Username</label>

        <input type="text"
               id="username"
               placeholder="Buat username">

    </div>

    <div class="group">

        <label>Password</label>

        <input type="password"
               id="password"
               placeholder="Buat password">

    </div>

    <div class="group">

        <label>Konfirmasi Password</label>

        <input type="password"
               id="password_confirmation"
               placeholder="Ulangi password">

    </div>

    <button type="button"
            class="btn"
            id="registerBtn">

        Register

    </button>

    <div class="bottom">

        Sudah punya akun?
        <a href="/login">
            Login
        </a>

    </div>

</div>

<script>

$("#registerBtn").click(function(){

    $("#registerBtn").html("Loading...");

    $.ajax({

        url:"{{ route('register') }}",

        type:"POST",

        data:{

            _token:"{{ csrf_token() }}",

            username:$("#username").val(),

            password:$("#password").val(),

            password_confirmation:
            $("#password_confirmation").val()

        },

        success:function(){

            window.location.href="/dashboard";

        },

        error:function(xhr){

            $("#registerBtn").html("Register");

            let message = "Register gagal";

            if(xhr.responseJSON &&
               xhr.responseJSON.errors){

                let errors =
                xhr.responseJSON.errors;

                if(errors.username){

                    message =
                    errors.username[0];

                }

                else if(errors.password){

                    message =
                    errors.password[0];

                }

            }

            $("#errorBox")
            .fadeIn()
            .html(message);

        }

    });

});

</script>

</body>
</html>