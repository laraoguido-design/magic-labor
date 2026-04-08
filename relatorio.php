<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Segurança</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="screen-report">
    <div class="report-card">
        <h2>RELATÓRIO DE PARTIDA</h2>
        <div id="resultado">
            </div>
        <a href="index.php" class="btn-pixel">VOLTAR AO INÍCIO</a>
    </div>

    <script>
        const e1 = sessionStorage.getItem('escolha1') || "Não realizada";
        const e2 = sessionStorage.getItem('escolha2') || "Não realizada";
        
        document.getElementById('resultado').innerHTML = `
            <p><strong>Setor 1:</strong> ${e1}</p>
            <p><strong>Setor 2:</strong> ${e2}</p>
        `;
    </script>
</body>
</html>