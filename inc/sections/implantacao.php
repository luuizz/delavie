<?php

$legendas = [
        ['id' => '1', 'nome' => 'Lounge com pergolado'],
        ['id' => '2', 'nome' => 'Quadra de beach tennis'],
        ['id' => '3', 'nome' => 'Pet place'],
        ['id' => '4', 'nome' => 'Playground'],
        ['id' => '5', 'nome' => 'Quadra poliesportiva'],
        ['id' => '6', 'nome' => 'Salão gourmet'],
        ['id' => '7', 'nome' => 'Portaria 24h'],
        ['id' => '8', 'nome' => 'Infraestrutura para salão de jogos'],
        ['id' => '9', 'nome' => 'Infraestrutura para academia'],
        ['id' => '10', 'nome' => 'Piscina praia'],
        ['id' => '11', 'nome' => 'Redário'],
        ['id' => '12', 'nome' => 'Pomar']
];

$infos = [
        ['metragem' => '41.807,57 m²', 'texto' => 'área total do empreendimento'],
        ['metragem' => '6.089,97 m²', 'texto' => 'área verde e lazer'],
        ['metragem' => '57 lotes', 'texto' => 'a partir de 300m²'],
]

?>

<section class="s-implantacao" id="implantacao">
    <div class="container">
        <div class="top-area">
            <div class="left text-white" data-aos="fade-right">
                <p>O Condomínio De La Vie foi cuidadosamente projetado em uma área total de 41.807,57 m2, maximizando
                    cada espaço para proporcionar experiências que encantam todas as idades!</p>
            </div>

            <div class="right" data-aos="fade-left">
                <div class="title-section bg-dark">
                    <span class="caption">Implantação</span>
                    <h2>
                        implantação
                        <span>MAIS QUE UMA OPORTUNIDADE: UM INVESTIMENTO NO BEM VIVER</span>
                    </h2>
                </div>
            </div>
        </div>

        <div class="main">
            <div class="left" data-aos="fade-right">
                <img src="assets/images/photos/img-implantacao.webp" alt="">
            </div>

            <div class="right" data-aos="fade-left">
                <div class="top-infos">
                    <span class="caption">Legenda</span>
                    <ul class="custom-caption">
                        <?php foreach ($legendas as $legenda): ?>
                            <li>
                                <span><?= $legenda['id'] ?></span>
                                <h3><?= $legenda['nome'] ?></h3>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="bottom-infos">
                    <?php foreach ($infos as $item) { ?>
                        <div class="item">
                            <h3><?= $item['metragem'] ?></h3>
                            <span><?= $item['texto'] ?></span>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="divider"></div>
</section>