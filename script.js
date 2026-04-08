const introLines = [
    "Olá! Eu sou a Frida.",
    "Convido você em uma jornada pela fábrica onde trabalho na incrível cidade de Looney!",
    "Embarque comigo em uma jornada imersiva e segura...",
    "Vamos ao Setor 1: Central Tecnológica!"
];

let introStep = 0;
let choicesMade = [];

function changeScreen(id) {
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    if(id === 'screen-game') startLevel1();
}

function nextIntro() {
    introStep++;
    if(introStep < introLines.length) {
        document.getElementById('intro-text').innerText = introLines[introStep];
    } else {
        changeScreen('screen-game');
    }
}

function startLevel1() {
    const actions = document.getElementById('actions');
    const dialog = document.getElementById('dialog-box');
    dialog.innerText = "O PAINEL ESTÁ EM CURTO! COMO PROCEDER?";
    
    const options = [
        {t: "CONSERTAR SEM EPI", d: 50, r: "Perigoso"},
        {t: "USAR LUVAS ISOLANTES", d: 0, r: "Profissional"},
        {t: "JOGAR ÁGUA", d: 100, r: "Crítico"}
    ];

    actions.innerHTML = "";
    options.forEach(opt => {
        let btn = document.createElement('button');
        btn.innerText = opt.t;
        btn.onclick = () => {
            choicesMade.push(`${opt.t}: ${opt.r}`);
            finishGame(opt.d);
        };
        actions.appendChild(btn);
    });
}

function finishGame(damage) {
    let life = 100 - damage;
    document.getElementById('life-bar').style.width = life + "%";
    
    setTimeout(() => {
        changeScreen('screen-report');
        const stats = document.getElementById('report-stats');
        stats.innerHTML = `
            <p>INTEGRIDADE DA FRIDA: ${life}%</p>
            <p>AÇÕES TOMADAS:</p>
            <ul>${choicesMade.map(c => `<li>${c}</li>`).join('')}</ul>
            <p>${life < 100 ? "TREINAMENTO RECOMENDADO!" : "EXCELENTE TRABALHO!"}</p>
        `;
    }, 1000);
}