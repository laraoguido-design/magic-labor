<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Magic Labor - Introdução</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body class="page-intro">
    <div class="overlay">
        
        <div class="frida-canto"></div>

        <div id="dialog-bubble" class="bubble" onclick="passarFala()">
            <p id="fala">Olá! Eu sou a Frida...</p>
            <span style="font-size: 8px; color: var(--secundaria);">(clique para continuar)</span>
        </div>

    </div>

<script>
    const falas = [
        "Olá! Eu sou a Frida.",
        "Bem-vindo à Magic Labor!",
        "Estarei no canto da tela te guiando nesta inspeção.",
        "Vamos para o Setor 1?" // Última fala
    ];
    let i = 0;

    function passarFala() {
        i++;
        if (i < falas.length) {
            document.getElementById('fala').innerText = falas[i];
            
            // Se for a última fala, muda o fundo para o cenário do Setor 1
            if (i === falas.length - 1) {
                document.body.style.backgroundImage = "url('img/entrada.png')"; // Substitua pelo nome real da sua imagem
            }
        } else {
            window.location.href = "setor1.php"; //
        }
    }
</script>
</body>
</html>