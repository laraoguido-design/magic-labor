<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório Final - Fábrica de Looney</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --cor-looney: #ffcc00;
            --cor-sucesso: #00ff99;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            width: 100%;
            /* Ajuste o nome da imagem abaixo */
            background: linear-gradient(rgba(0, 0, 0, 0.58), rgba(0,0,0,0.8)), 
                        url('img/seu-fundo.png') no-repeat center center fixed;
            background-size: cover;
            color: white;
            font-family: 'Press Start 2P', cursive;
            
            /* FORÇA O CONTEÚDO A FICAR UM ABAIXO DO OUTRO */
            display: flex;
            flex-direction: column;
            align-items: center; 
        }

        .score-banner {
            width: 100%;
            text-align: center;
            padding: 30px 0;
            background: rgba(0, 0, 0, 0.7);
            border-bottom: 3px solid var(--cor-looney);
            margin-bottom: 20px;
        }

        .despedida-frida {
            background: rgba(0, 0, 0, 0.85);
            border: 2px solid var(--cor-looney);
            width: 90%;
            max-width: 800px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .frida-container {
            width: 200px;
            height: 200px;
            background: url('img/frida_personagem.png') no-repeat center center;
            background-size: contain;
            flex-shrink: 0;
        }

        .texto-despedida h1 { font-size: 14px; color: var(--cor-looney); margin: 0 0 10px 0; }
        .texto-despedida p { font-size: 10px; line-height: 1.5; font-family: sans-serif; margin: 0; }

        /* GRID DE CARDS CORRIGIDO */
        .mural-conquistas {
            display: flex;
            justify-content: center;
            flex-wrap: wrap; /* Permite que os cards pulem de linha se não couberem */
            gap: 15px;
            width: 95%;
            max-width: 1100px;
            margin-bottom: 40px;
        }

        .conquista-card {
            background: rgba(26, 26, 26, 0.95);
            border-bottom: 4px solid var(--cor-looney);
            padding: 15px;
            text-align: center;
            width: 180px; /* Largura fixa para os cards não espremerem */
            position: relative;
            box-sizing: border-box;
        }

        .conquista-card h3 { font-size: 10px; margin: 0 0 10px 0; color: #aaa; }

        /* ESTILO DO HOVER (CARD DE DETALHE) */
        .card-detalhe {
            display: none;
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--cor-looney);
            color: #000;
            padding: 10px;
            font-size: 10px;
            z-index: 5;
            flex-direction: column;
            justify-content: center;
            font-family: sans-serif;
            font-weight: bold;
            box-sizing: border-box;
        }

        .conquista-card:hover .card-detalhe { display: flex; }

        .conscientizacao {
            width: 100%;
            text-align: center;
            padding: 40px 0;
            background: rgba(0, 0, 0, 0.35);
            margin-top: auto; /* Empurra para o final da página */
        }

        .msg-seguranca {
            font-family: sans-serif;
            font-style: italic;
            color: var(--cor-sucesso);
            font-size: 14px;
            margin: 0 auto 20px auto;
            max-width: 600px;
            line-height: 1.4;
        }

        .btn-reiniciar {
            padding: 15px 30px;
            background: var(--cor-looney);
            color: black;
            border: none;
            font-family: 'Press Start 2P';
            font-size: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-reiniciar:hover { background: white; transform: scale(1.05); }
    </style>
</head>
<body>

    <div class="score-banner">
        <h2 id="placar-final">ACERTOS: ? / 5</h2>
    </div>

    <div class="despedida-frida">
        <div class="frida-container"></div>
        <div class="texto-despedida">
            <h1>"MISSÃO CUMPRIDA!"</h1>
            <p>Parabéns por finalizar sua jornada na Fábrica da Cidade de Looney. Sua atenção aos detalhes garantiu a segurança de todos!</p>
        </div>
    </div>

    <div class="mural-conquistas">
        <div class="conquista-card" id="card1">
            <h3>SETOR 1</h3>
            <span id="txt-s1" style="font-size: 8px;"></span>
            <div class="card-detalhe"> Calçados isolantes evitam choques elétricos fatais.</div>
        </div>

        <div class="conquista-card" id="card2">
            <h3>SETOR 2</h3>
            <span id="txt-s2" style="font-size: 8px;"></span>
            <div class="card-detalhe"> Postura correta evita lesões graves na coluna.</div>
        </div>

        <div class="conquista-card" id="card3">
            <h3>SETOR 3</h3>
            <span id="txt-s3" style="font-size: 8px;"></span>
            <div class="card-detalhe"> Filtros químicos protegem seus pulmões de gases invisíveis.</div>
        </div>

        <div class="conquista-card" id="card4">
            <h3>SETOR 4</h3>
            <span id="txt-s4" style="font-size: 8px;"></span>
            <div class="card-detalhe"> Ancoragem dupla é a diferença entre uma queda e a vida.</div>
        </div>

        <div class="conquista-card" id="card5">
            <h3>SETOR 5</h3>
            <span id="txt-s5" style="font-size: 8px;"></span>
            <div class="card-detalhe">RADIAÇÃO: Viseiras específicas bloqueiam raios UV e Infravermelho.</div>
        </div>
    </div>

    <div class="conscientizacao">
        <p class="msg-seguranca">
            "A segurança no trabalho não é apenas uma regra, mas um valor. Sua família te espera em casa."
        </p>
        <button class="btn-reiniciar" onclick="window.location.href='index.php'">JOGAR NOVAMENTE</button>
    </div>

    <script>
        let acertos = 0;
        function processar(idTxt, idCard, key) {
            let res = sessionStorage.getItem(key) || "Não feito";
            let el = document.getElementById(idTxt);
            el.innerText = res;
            if(res.includes("Correto")) {
                el.style.color = "#00ff99";
                acertos++;
            } else {
                el.style.color = "#ff4444";
                document.getElementById(idCard).style.borderColor = "#ff4444";
            }
        }
        processar('txt-s1', 'card1', 'escolha1');
        processar('txt-s2', 'card2', 'escolha2');
        processar('txt-s3', 'card3', 'escolha3');
        processar('txt-s4', 'card4', 'escolha4');
        processar('txt-s5', 'card5', 'escolha5');
        document.getElementById('placar-final').innerText = "ACERTOS: " + acertos + " / 5";
    </script>
</body>
</html>