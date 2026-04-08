<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Setor 1 - Entrada</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* Estilos da Transição e Modal */
        .intro-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); /* Fundo escurecido estilo Modal */
            z-index: 1000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 1s ease, visibility 1s; /* Transição suave */
            cursor: pointer;
        }

        .intro-box {
            text-align: center;
            max-width: 600px;
            padding: 20px;
            color: white;
            border: 2px solid var(--secundaria);
            background: #111;
        }

        /* Esconder a UI do jogo inicialmente para a transição */
        .footer-ui, .hazard-mana {
            opacity: 0;
            transition: opacity 1.5s ease;
        }

        .show-ui {
            opacity: 1 !important;
        }

        .hidden {
            opacity: 0;
            visibility: hidden;
        }
    </style>
</head>
<body class="scenery-gate">

    <div id="modal-intro" class="intro-overlay" onclick="iniciarSetor()">
        <div class="intro-box">
            <h2 style="color: var(--secundaria); margin-bottom: 15px;">INSPEÇÃO TÉCNICA: SETOR 1</h2>
            <p style="font-size: 14px; line-height: 1.6; font-family: sans-serif;">
                "Pare! Está vendo aquele vazamento de Mana? No mundo real, chamamos isso de <strong>fuga de corrente</strong>. 
                Se o seu pé tocar o solo sem o isolamento certo, seu corpo vira o caminho para a terra e você sofre um choque fatal. 
                Segurança não é mágica, é física!"
            </p>
            <p style="font-size: 10px; margin-top: 20px; color: #888;">[ CLIQUE NA TELA PARA AGIR ]</p>
        </div>
    </div>
    
    <header class="hud">SETOR 1: PORTARIA MÁGICA</header>
    
    <div class="game-area">
        <div class="hazard-mana" id="hazard"> VAZAMENTO DE MANA</div>
    </div>

    <div class="footer-ui" id="footer">
        <p>Frida pergunta: Qual equipamento usar na entrada para evitar choques de mana?</p>
        
        <div class="buttons">
            <button class="btn-pixel" onclick="escolher('Errado', 'Botas de Ferro')">BOTAS DE FERRO</button>
            <button class="btn-pixel" onclick="escolher('Correto', 'Botas Isolantes')">BOTAS ISOLANTES</button>
        </div>
        <div class="frida-mini"></div>
    </div>

    <script>
        function iniciarSetor() {
            // 1. Esconde o modal suavemente
            document.getElementById('modal-intro').classList.add('hidden');
            
            // 2. Mostra a interface do jogo e o perigo com fade-in
            document.getElementById('footer').classList.add('show-ui');
            document.getElementById('hazard').classList.add('show-ui');
        }

        function escolher(status, item) {
            sessionStorage.setItem('escolha1', item + " (" + status + ")");
            let mensagem = "";

            if(status === 'Correto') {
                mensagem = "✅ CORRETO: ISOLAMENTO ATIVO.\n\n" +
                           "Ao utilizar calçados isolantes (dielétricos), você interrompe o fluxo da corrente elétrica para o solo. " +
                           "A borracha impede que seu corpo sirva de condutor, evitando a fibrilação cardíaca e queimaduras internas.";
            } else {
                mensagem = "❌ ERRO: CONDUTIVIDADE ALTA.\n\n" +
                           "O metal é um excelente condutor de eletricidade. Ao usar botas de ferro em uma área com fuga de corrente, " +
                           "você facilita a passagem da descarga elétrica por órgãos vitais até o chão. O resultado seria um choque fatal.";
            }
            alert(mensagem);
            window.location.href = "setor2.php";
        }
    </script>
</body>
</html>