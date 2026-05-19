<?php
ob_start();
session_start();

if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    ob_end_clean();
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    if ($usuario === 'administrador' && $contrasena === 'unitecnica') {
        $_SESSION['logueado'] = true;
        $_SESSION['usuario']  = 'administrador';
        ob_end_clean();
        header("Location: index.php");
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
ob_end_clean();
?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap"
    rel="stylesheet">

    <title>Login — CRUD SYSTEM</title>

    <style>

        :root {
            --bg:        #0d1117;
            --bg2:       #161b22;
            --bg3:       #21262d;
            --accent:    #0d6efd;
            --accent2:   #0dcaf0;
            --text:      #e6edf3;
            --text-muted:#8b949e;
            --border:    #30363d;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(13,110,253,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,110,253,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(13,110,253,.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: fadeUp .5s ease both;
        }

        .login-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 24px 64px rgba(0,0,0,.4);
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .logo-text h1 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1;
            margin-bottom: 3px;
        }

        .logo-text small {
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .login-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 6px;
            display: block;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 18px;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            padding: 12px 14px 12px 42px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s ease, box-shadow .2s ease;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(13,110,253,.15);
        }

        .form-control::placeholder { color: #4d5566; }

        .error-msg {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            border-radius: 10px;
            color: #ea868f;
            font-size: 13px;
            padding: 10px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--accent), #0a58ca);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 13px;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease;
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(13,110,253,.35);
        }

        .btn-login:active { transform: translateY(0); }

        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

    </style>

</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">
            <div class="logo-icon">⚙</div>
            <div class="logo-text">
                <h1>CRUD SYSTEM</h1>
                <small>Sistema de Usuarios</small>
            </div>
        </div>

        <h2 class="login-title">Iniciar Sesión</h2>
        <p class="login-subtitle">Ingresa tus credenciales para acceder al sistema.</p>

        <?php if ($error): ?>
            <div class="error-msg">
                <i class="bi bi-x-circle-fill"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label class="form-label">Usuario</label>
            <div class="input-group-custom">
                <i class="bi bi-person-fill input-icon"></i>
                <input type="text"
                class="form-control"
                name="usuario"
                placeholder="Ingresa tu usuario"
                value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>"
                required>
            </div>

            <label class="form-label">Contraseña</label>
            <div class="input-group-custom">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password"
                class="form-control"
                name="contrasena"
                placeholder="Ingresa tu contraseña"
                required>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Ingresar
            </button>

        </form>

        <div class="login-footer">
            CRUD SYSTEM &mdash; Acceso restringido
        </div>

    </div>
</div>

</body>
</html>