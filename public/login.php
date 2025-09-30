<?php
session_start();

// Se já está logado, redireciona para index
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    // Usuário/senha hardcoded
    if ($username === "admin" && $password === "admin") {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Usuário ou senha inválidos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Login - FluxPort</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #1E1E2F;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: #2C2C3C;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            width: 350px;
            text-align: center;
        }

        .login-container img {
            width: 120px;
            margin-bottom: 25px;
        }

        .login-container h2 {
            color: #FFFFFF;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .login-container form {
            display: flex;
            flex-direction: column;
        }

        .login-container label {
            color: #CCCCCC;
            margin-bottom: 5px;
            font-size: 14px;
            text-align: left;
        }

        .login-container input {
            padding: 12px 15px;
            margin-bottom: 15px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            background: #3A3A4F;
            color: #FFFFFF;
        }

        .login-container button {
            background: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .login-container button:hover {
            background: #45A049;
        }

        .error-message {
            color: #FF6B6B;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* Responsivo */
        @media(max-width: 400px) {
            .login-container {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <img src="/assets/logo_branca-fluxport.svg" alt="FluxPort Logo">
        <h2>Bem-vindo ao FluxPort</h2>

        <?php if ($error): ?>
            <p class="error-message"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Usuário:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Senha:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
</body>

</html>