<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Setor 5 - Forja de Plasma</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* Efeito de Ofuscamento mencionado na mecânica */
        .flash-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: white;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s;
            z-index: 100;
        }
        .blinding { opacity: 0.8; }

        /* Estilos da Transição e Modal (Padronizado) */
        .intro-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.9); 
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
            border: 2px solid #ff4444; /* Vermelho Alerta */
            background: #111;
        }

        /* Controle de visibilidade da UI */
        .footer-ui, .hazard-mana, #timer-display {
            opacity: 0;
            transition: opacity 1s ease;
        }

        .show-ui { opacity: 1 !important; }
        .hidden { opacity: 0; visibility: hidden; }
    </style>
</head>
<body class="scenery-forge">
    <div id="flash" class="flash-overlay"></div>

    <div id="modal-intro" class="intro-overlay" onclick="iniciarSetor()">
        <div class="intro-box">
            <h2 style="color: #ff4444; margin-bottom: 15px;">RISCO RADIANTE: SETOR 5</h2>
            <p style="font-size: 14px; line-height: 1.6; font-family: sans-serif;">
                "Um operário levantou a viseira porque estava embaçada. <strong>A curiosidade derrete a sua cara!</strong> No mundo real, radiações infravermelhas e UV de soldas ou forjas queimam a retina em milissegundos. Se o EPI embaçou, limpe-o fora da área de risco. Nunca exponha seus olhos ao plasma!"
            </p>
            <p style="font-size: 10px; margin-top: 20px; color: #888;">[ CLIQUE PARA ENTRAR NA FORJA - RÁPIDO! ]</p>
        </div>
    </div>
    
    <header class="hud">SETOR 5: FORJA DE PLASMA MÁGICO</header>
    
    <div class="game-area">
        <div class="hazard-mana" id="hazard" style="border-color: #ff4444; color: #ff4444;">
            ☢️ RADIAÇÃO : VISEIRA NECESSÁRIA!
        </div>
        <div id="timer-display" style="position: absolute; top: 20%; color: var(--secundaria); font-size: 20px;">TEMPO: 5s</div>
    </div>

    <div class="footer-ui" id="footer">
        <p id="dialogo-frida">Frida: "ABAIXE A VISEIRA! A radiação do plasma vai derreter sua visão! Rápido!"</p>
        <div class="buttons" id="control-btns">
            <button class="btn-pixel" onclick="reagir('Correto')">ABAIXAR VISEIRA</button>
            <button class="btn-pixel" onclick="reagir('Errado')">LIMPAR COM A MÃO</button>
        </div>
        <div class="frida-mini"></div>
    </div>

    <script>
        let tempo = 5;
        let contagem;

        function iniciarSetor() {
            // Revela a UI
            document.getElementById('modal-intro').classList.add('hidden');
            document.getElementById('footer').classList.add('show-ui');
            document.getElementById('hazard').classList.add('show-ui');
            document.getElementById('timer-display').classList.add('show-ui');
            
            // Inicia o cronômetro
            const timerDoc = document.getElementById('timer-display');
            const flash = document.getElementById('flash');

            contagem = setInterval(() => {
                tempo--;
                timerDoc.innerText = "TEMPO: " + tempo + "s";
                
                if(tempo <= 2) flash.classList.add('blinding'); 

                if(tempo <= 0) {
                    clearInterval(contagem);
                    reagir('Lento');
                }
            }, 1000);
        }

        function reagir(acao) {
            clearInterval(contagem);
            document.getElementById('flash').classList.remove('blinding');
            
            let msg = "";
            if(acao === 'Correto') {
                sessionStorage.setItem('escolha5', "Viseira Abaixada (Correto)");
                msg = "✅ REFLEXO PURO! \n\nVocê baixou a viseira a tempo. No mundo real, filtros de policarbonato protegem contra a catarata traumática causada pelo calor extremo. Frida respira aliviada!";
            } else if(acao === 'Errado') {
                sessionStorage.setItem('escolha5', "Tirou a Proteção (Erro Grave)");
                msg = "❌ ERRO FATAL! \n\nLimpar o visor na área de exposição causou uma queimadura na córnea. No mundo real, a radiação térmica não precisa de contato físico para ferir você.";
            } else {
                sessionStorage.setItem('escolha5', "Tempo Esgotado (Acidente)");
                msg = "💥 TARDE DEMAIS! \n\nA falta de agilidade causou um acidente ocular grave. Segurança exige reflexos e atenção constante aos sinais de alerta.";
            }

            alert(msg);
            window.location.href = "fim.php";
        }
    </script>
</body>
</html>