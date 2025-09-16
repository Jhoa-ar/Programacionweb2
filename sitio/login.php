<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(20, 15, 10, 0.85), rgba(60, 45, 35, 0.85));
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            color: #f5f0eb;
        }

        .login-card {
            background: linear-gradient(rgba(60, 40, 25, 0.85), rgba(90, 60, 40, 0.85));
            border-radius: 25px;
            box-shadow: 0px 15px 40px rgba(0, 0, 0, 0.6);
            padding: 50px 35px;
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        img {
            border-radius: 50%;
            width: 180px;
            height: 180px;
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
        }

        h2 {
            color: #f5f0eb; 
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-floating .form-control {
            background-color: rgba(45, 30, 20, 0.8);
            color: #f5f0eb;
            border: 1px solid #6b4226;
            border-radius: 12px;
        }

        .form-floating .form-control:focus {
            border-color: #b8865b;
            box-shadow: 0 0 10px rgba(184, 134, 91, 0.4);
        }

        .form-floating label {
            color: #d9c6b2;
        }

        .btn-custom {
            background-color: #6b4226;
            color: #f5f0eb;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #59321f;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 35px 20px;
            }

            img {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="login-card">
            <img src="./imagenes/1.png" alt="Usuario">
            <h2 class="titulo-login">Usuario</h2>
            <form action="validarlogin.php" method="POST" class="mt-3">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="Usuario" id="usuario" placeholder="Usuario">
                    <label for="usuario">Usuario</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" name="Clave" id="clave" placeholder="Clave">
                    <label for="clave">Clave</label>
                </div>
                <button type="submit" class="btn btn-custom btn-lg w-100">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
