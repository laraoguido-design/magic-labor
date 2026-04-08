<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Setor 3 - Laboratório Químico</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* Estilos da Transição e Modal (Padronizado) */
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
            border: 2px solid #00ff00; /* Verde Químico */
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
<body class="scenery-lab">
    
    <div id="modal-intro" class="intro-overlay" onclick="iniciarSetor()">
        <div class="intro-box">
            <h2 style="color: #00ff00; margin-bottom: 15px;">RISCO QUÍMICO: SETOR 3</h2>
            <p style="font-size: 14px; line-height: 1.6; font-family: sans-serif;">
                "Sentiu esse cheiro? Provavelmente não. No mundo real, muitos dos gases mais perigosos são <strong>incolores e inodoros</strong>. Usar uma máscara comum em um laboratório é como tentar segurar água com uma peneira: as moléculas do gás atravessam o tecido e atacam seus pulmões e sangue diretamente."
            </p>
            <p style="font-size: 10px; margin-top: 20px; color: #888;">[ CLIQUE NA TELA PARA EQUIPAR O OPERÁRIO ]</p>
        </div>
    </div>

    <header class="hud">SETOR 3: LABORATÓRIO DE ESSÊNCIAS (RISCO QUÍMICO)</header>
    
    <div class="game-area">
        <div class="hazard-mana" id="hazard" style="border-color: #00ff00; color: #00ff00;">
             ALERTA: VAPORES INCOLORES DETECTADOS
        </div>
    </div>

    <div class="footer-ui" id="footer">
        <p>Frida: "Aquele operário está entrando na nuvem de gás sem proteção respiratória!</p>
            <p> O que ele precisa usar?"</p>
        
        <div class="buttons">
            <button class="btn-pixel" onclick="escolher('Errado', 'Máscara Simples')">MÁSCARA DE PANO</button>
            <button class="btn-pixel" onclick="escolher('Correto', 'Respirador com Filtro')">RESPIRADOR QUÍMICO</button>
        </div>
        <div class="frida-mini" style="margin-right:30px;"></div>
    </div>

    <script>
        function iniciarSetor() {
            // Remove o modal escuro e revela o jogo suavemente
            document.getElementById('modal-intro').classList.add('hidden');
            document.getElementById('footer').classList.add('show-ui');
            document.getElementById('hazard').classList.add('show-ui');
        }

        function escolher(status, item) {
            sessionStorage.setItem('escolha3', item + " (" + status + ")");
            
            let mensagem = "";

            if(status === 'Correto') {
                mensagem = "✅ CORRETO: PROTEÇÃO RESPIRATÓRIA ESPECÍFICA.\n\n" +
                           "Gases e vapores químicos não são retidos por máscaras comuns. É necessário o uso de respiradores com filtros de carvão ativado, " +
                           "que realizam a adsorção química dos contaminantes antes que cheguem aos pulmões. " +
                           "Muitos gases perigosos são inodoros, por isso a proteção nunca deve ser baseada no olfato.";
            } else {
                mensagem = "❌ ERRO: EXPOSIÇÃO POR INALAÇÃO.\n\n" +
                           "Máscaras de pano ou cirúrgicas protegem apenas contra poeiras e partículas grandes (risco mecânico). " +
                           "Vapores químicos atravessam esse material facilmente, atingindo a corrente sanguínea pelos alvéolos pulmonares. " +
                           "Isso pode causar tonturas, desmaios e danos crônicos ao sistema respiratório.";
            }

            alert(mensagem);
            window.location.href = "setor4.php"; 
        }
    </script>
</body>
</html>