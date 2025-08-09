<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$usuarios = json_decode(file_get_contents('users.json'), true);
$dados = $usuarios[$usuario];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
    <style>
        body {
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .flip-container {
            perspective: 1000px;
            margin: 20px auto;
            width: 300px;
            height: 190px;
        }
        .flipper {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.8s;
            cursor: pointer;
        }
        .flip-container.flip .flipper {
            transform: rotateY(180deg);
        }
        .front, .back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 8px;
            overflow: hidden;
        }
        .front img, .back img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .back {
            transform: rotateY(180deg);
        }
        a {
            display: inline-block;
            margin-top: 20px;
            background: #1877f2;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Olá, <?php echo htmlspecialchars($usuario); ?>!</h2>
    <p>RG: <strong><?php echo htmlspecialchars($dados['rg']); ?></strong></p>

    <div class="flip-container" id="rgCard">
        <div class="flipper">
            <div class="front">
                <img src="uploads/<?php echo htmlspecialchars($dados['imagem_frente']); ?>" alt="Frente RG">
            </div>
            <div class="back">
                <img src="uploads/<?php echo htmlspecialchars($dados['imagem_verso']); ?>" alt="Verso RG">
            </div>
        </div>
    </div>

    <a href="logout.php">Sair</a>
</div>

<script>
    document.getElementById('rgCard').addEventListener('click', function() {
        this.classList.toggle('flip');
    });
</script>
</body>
</html>
