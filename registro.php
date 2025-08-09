<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $rg = $_POST['rg'] ?? '';
    $imagemFrente = $_FILES['imagem_frente'] ?? null;
    $imagemVerso = $_FILES['imagem_verso'] ?? null;

    if ($usuario && $senha && $rg && $imagemFrente && $imagemFrente['error'] === 0 && $imagemVerso && $imagemVerso['error'] === 0) {
        $usuarios = file_exists('users.json') ? json_decode(file_get_contents('users.json'), true) : [];

        if (isset($usuarios[$usuario])) {
            $erro = "Usuário já existe.";
        } else {
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }

            // Salva imagem da frente
            $ext1 = pathinfo($imagemFrente['name'], PATHINFO_EXTENSION);
            $nomeFrente = uniqid('frente_') . '.' . $ext1;
            move_uploaded_file($imagemFrente['tmp_name'], 'uploads/' . $nomeFrente);

            // Salva imagem do verso
            $ext2 = pathinfo($imagemVerso['name'], PATHINFO_EXTENSION);
            $nomeVerso = uniqid('verso_') . '.' . $ext2;
            move_uploaded_file($imagemVerso['tmp_name'], 'uploads/' . $nomeVerso);

            // Salva os dados do usuário
            $usuarios[$usuario] = [
                'senha' => $senha,
                'rg' => $rg,
                'imagem_frente' => $nomeFrente,
                'imagem_verso' => $nomeVerso
            ];

            file_put_contents('users.json', json_encode($usuarios, JSON_PRETTY_PRINT));
            header("Location: login.php");
            exit;
        }
    } else {
        $erro = "Preencha todos os campos e envie as duas imagens.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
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
    </style>
</head>
<body>
<div class="form-box">
    <h2>Registro</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Usuário:</label>
        <input type="text" name="usuario" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <label>RG:</label>
        <input type="text" name="rg" required>

        <label>Foto do RG (Frente):</label>
        <input type="file" name="imagem_frente" accept="image/*" required>

        <label>Foto do RG (Verso):</label>
        <input type="file" name="imagem_verso" accept="image/*" required>

        <input type="submit" value="Registrar">
    </form>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>
</div>
</body>
</html>
