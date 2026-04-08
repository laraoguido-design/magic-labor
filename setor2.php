<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Setor 2 - Armazém de Cristais</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* Estilos da Transição e Modal (Mesma lógica do Setor 1 para manter padrão) */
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
            border: 2px solid var(--secundaria);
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
<body class="scenery-warehouse">
    
    <div id="modal-intro" class="intro-overlay" onclick="iniciarSetor()">
        <div class="intro-box">
            <h2 style="color: var(--secundaria); margin-bottom: 15px;">ANÁLISE ERGONÔMICA: SETOR 2</h2>
            <p style="font-size: 14px; line-height: 1.6; font-family: sans-serif;">
                "Olha o Grog! Ele está tentando levantar 300kg usando apenas a força da coluna. No mundo real, os discos das suas vértebras agem como amortecedores; se você os esmaga desse jeito, o dano é permanente. <strong>Ergonomia não é conforto, é integridade física!</strong> Use as pernas, não as costas."
            </p>
            <p style="font-size: 10px; margin-top: 20px; color: #888;">[ CLIQUE NA TELA PARA ORIENTAR O OPERÁRIO ]</p>
        </div>
    </div>

    <header class="hud">SETOR 2: ARMAZÉM DE CRISTAIS INSTÁVEIS</header>
    
    <div class="game-area">
        <div class="hazard-mana" id="hazard" style="border-color: var(--secundaria); color: var(--secundaria);">
             CARGA CRÍTICA: 300kg MANA/BRUTO
        </div>
    </div>

    <div class="footer-ui" id="footer">
        <p>Frida: "O Grog está forçando a coluna com esses cristais!</p>
            <p> Qual a orientação de segurança?"</p>
        
        <div class="buttons">
            <button class="btn-pixel" onclick="escolher('Errado', 'Força Bruta')">FORÇAR BRAÇO E COSTAS</button>
            <button class="btn-pixel" onclick="escolher('Correto', 'Cinto de Gravidade')">FLEXIONAR JOELHOS E USAR CINTO EPI</button>
        </div>
        <div class="frida-mini" style="margin-right:30px;"></div>
    </div>

    <script>
        function iniciarSetor() {
            // Remove o modal escuro e revela o jogo
            document.getElementById('modal-intro').classList.add('hidden');
            document.getElementById('footer').classList.add('show-ui');
            document.getElementById('hazard').classList.add('show-ui');
        }

        function escolher(status, item) {
            sessionStorage.setItem('escolha2', item + " (" + status + ")");
            
            let mensagem = "";

            if(status === 'Correto') {
                mensagem = "✅ CORRETO: BIOMECÂNICA APLICADA.\n\n" +
                           "Ao dobrar os joelhos e manter a carga próxima ao corpo, você utiliza a força das pernas (músculos mais resistentes) e mantém o alinhamento das vértebras. " +
                           "O cinto de estabilização ajuda a manter a pressão intra-abdominal, protegendo os discos intervertebrais de compressões perigosas.";
            } else {
                mensagem = "❌ ERRO: SOBRECARGA LOMBAR.\n\n" +
                           "Levantar peso curvando o tronco para frente multiplica a pressão na região lombar em até 10 vezes devido ao efeito de alavanca. " +
                           "Essa prática causa microlesões nos discos da coluna, podendo resultar em hérnias, pinçamentos de nervos e afastamento imediato por lesão grave.";
            }

            alert(mensagem);
            window.location.href = "setor3.php";
        }
    </script>
</body>
</html>