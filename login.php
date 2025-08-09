<?php
session_start();
$usuarios = json_decode(file_get_contents("users.json"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if (isset($usuarios[$usuario]) && $usuarios[$usuario]['senha'] === $senha) {
        $_SESSION['usuario'] = $usuario;
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Login inválido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial;
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, label {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background: #1877f2;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        .erro {
            color: red;
            text-align: center;
        }
        p {
            text-align: center;
            margin-top: 10px;
        }
        a {
            color: #1877f2;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Login</h2>
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="usuario" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <input type="submit" value="Entrar">
    </form>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>

    <p>Não tem uma conta? <a href="registro.php">Registre-se aqui</a></p>
</div>
</body>
</html>
