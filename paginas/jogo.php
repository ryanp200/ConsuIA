<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capítulo 1 - Domingo de Decisões</title>
    <link rel="stylesheet" href="../estilos/geral.css">
    <link rel="stylesheet" href="../estilos/jogos.css">
    <style>

    </style>
</head>
<body>
    <?php include_once 'componentes/navegacao.html'; ?>

    <section>
        <h1 class="titulo-fase">Fase 1: Domingo de Manhã</h1>
        <p class="texto-escrever">
            Você acorda em um domingo ensolarado. A cama está quentinha, o sol entra pela janela, e você está com tempo de sobra para aproveitar o dia. Seu celular vibra com notificações de promoções e mensagens de amigos.
        </p>

        <section class="escolhas">
            <button data-escolha="1">Pedir café da manhã delivery</button>
            <button data-escolha="2">Preparar algo em casa</button>
        </section>

        <section class="pontuacao">
            Pontuação: <span id="score">0</span>
        </section>
    </section>

    <script>
        const textoElement = document.querySelector('.texto-escrever');
        const botoesSection = document.querySelector('.escolhas');
        const botoes = document.querySelectorAll('.escolhas button');
        const scoreElement = document.getElementById('score');
        let score = 0;

        function typeText(texto, callback) {
            textoElement.textContent = '';
            let i = 0;
            function digitar() {
                if (i < texto.length) {
                    textoElement.textContent += texto.charAt(i);
                    i++;
                    setTimeout(digitar, 40);
                } else {
                    if(callback) callback(); // executa após terminar a digitação
                }
            }
            digitar();
        }

        // Função chamada após digitar o texto inicial
        function mostrarEscolhas() {
            botoesSection.style.display = 'flex';
        }

        // Definir eventos dos botões
        botoes.forEach(botao => {
            botao.addEventListener('click', () => {
                const escolha = botao.getAttribute('data-escolha');

                if(escolha === "1") {
                    // Delivery = compra desnecessária
                    typeText(
                        "Você decide pedir um café da manhã delivery. A comida chega quentinha, mas você percebe que gastou mais do que precisava. É tentador, mas nem sempre o mais rápido é o melhor.",
                        null
                    );
                    score -= 1; // penalidade por compra desnecessária
                } else if(escolha === "2") {
                    // Preparar em casa = compra consciente
                    typeText(
                        "Você decide preparar algo em casa. O cheiro do café e pão fresco enche a cozinha. Você sente orgulho de economizar e cuidar de si mesmo, aproveitando o tempo livre.",
                        null
                    );
                    score += 1; // recompensa por compra consciente
                }

                scoreElement.textContent = score;
                // desabilita os botões para não clicar novamente
                botoes.forEach(b => b.disabled = true);
            });
        });

        // Digita o texto inicial e só depois mostra as escolhas
        typeText(textoElement.textContent, mostrarEscolhas);
    </script>
</body>
</html>
