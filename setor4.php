<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Setor 4 - Manutenção em Altura</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* Estilos da Transição e Modal (Padronizado para manter a experiência) */
        .intro-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); 
            z-index: 1000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 1s ease, visibility 1s;
            cursor: pointer;
        }

        .intro-box {
            text-align: center;
            max-width: 600px;
            padding: 20px;
            color: white;
            border: 2px solid #00d4ff; /* Azul Céu/Altura */
            background: #111;
        }

        /* Controle de visibilidade da UI para o efeito suave */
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
<body class="scenery-height">
    
    <div id="modal-intro" class="intro-overlay" onclick="iniciarSetor()">
        <div class="intro-box">
            <h2 style="color: #00d4ff; margin-bottom: 15px;">RISCO DE QUEDA: SETOR 4</h2>
            <p style="font-size: 14px; line-height: 1.6; font-family: sans-serif;">
                "Dez metros de altura não permitem erros. No mundo real, a gravidade é uma constante implacável. <strong>Estar com o cinto no corpo, mas sem ancoragem, é apenas carregar peso inútil.</strong> Um desequilíbrio, uma lufada de vento ou uma tontura momentânea podem ser fatais se você não estiver conectado a um ponto seguro."
            </p>
            <p style="font-size: 10px; margin-top: 20px; color: #888;">[ CLIQUE NA TELA PARA ANCORAR O TÉCNICO ]</p>
        </div>
    </div>

    <header class="hud">SETOR 4: MANUTENÇÃO EM ALTURA (RISCO DE QUEDA)</header>
    
    <div class="game-area">
        <div class="hazard-mana" id="hazard" style="border-color: #00d4ff; color: #00d4ff;">
             ALTITUDE: 10 METROS | PLATAFORMA 04
        </div>
    </div>

    <div class="footer-ui" id="footer">
        <p>Frida: "Aquele técnico subiu na torre mas não ancorou o cinto! Qual é o procedimento obrigatório?"</p>
        
        <div class="buttons">
            <button class="btn-pixel" onclick="escolher('Errado', 'Confiar no equilíbrio')">CONFIAR NO EQUILÍBRIO</button>
            <button class="btn-pixel" onclick="escolher('Correto', 'Ancoragem Dupla')">ANCORAGEM EM PONTO SEGURO</button>
        </div>
        <div class="frida-mini"></div>
    </div>

    <script>
        function iniciarSetor() {
            // Remove o modal escuro e revela o jogo suavemente
            document.getElementById('modal-intro').classList.add('hidden');
            document.getElementById('footer').classList.add('show-ui');
            document.getElementById('hazard').classList.add('show-ui');
        }

        function escolher(status, item) {
            sessionStorage.setItem('escolha4', item + " (" + status + ")");
            
            let mensagem = "";

            if(status === 'Correto') {
                mensagem = "✅ CORRETO: SISTEMA ANTI-QUEDAS ATIVO.\n\n" +
                           "O uso do cinto tipo paraquedista com talabarte duplo garante que você esteja sempre conectado a um ponto de ancoragem seguro. " +
                           "Em caso de mal súbito ou desequilíbrio, o sistema trava a queda imediatamente, evitando o impacto contra o solo.";
            } else {
                mensagem = "❌ ERRO: QUEDA LIVRE.\n\n" +
                           "O equilíbrio humano é falho e pode ser afetado por vento, tontura ou distração. " +
                           "Estar com o cinto vestido mas não ancorado é o mesmo que estar sem proteção. " +
                           "Uma queda de apenas 2 metros já pode ser fatal ou causar paralisia irreversível.";
            }

            alert(mensagem);
            window.location.href = "setor5.php"; 
        }
    </script>
</body>
</html>