<?php
$destaques = [
        [
                'icon' => 'assets/images/icons/icon-infra-subterranea.svg',
                'title' => 'Infraestrutura subterrânea:',
                'text' => 'Toda a rede elétrica, de dados e iluminação foi projetada para ser 100% subterrânea, eliminando a poluição visual e garantindo um visual moderno e elegante às vias internas.'
        ],
        [
                'icon' => 'assets/images/icons/icon-abastecimento.svg',
                'title' => 'Segurança e autonomia no abastecimento:',
                'text' => 'O empreendimento ampliará o poço e reservatório do bairro trazendo tecnologia de ponta, não apenas garantindo eficiência e sustentabilidade para os moradores, mas também contribuindo para o reforço da infraestrutura hídrica do bairro.'
        ],
        [
                'icon' => 'assets/images/icons/icon-seguranca.svg',
                'title' => 'Segurança inteligente:',
                'text' => 'Portaria 24h com controle de acesso automatizado e monitoramento inteligente, promovendo segurança que combina presença humana e tecnologia para cuidar do que importa.'
        ],
        [
                'icon' => 'assets/images/icons/icon-topografia.svg',
                'title' => 'Topografia privilegiada',
                'text' => 'Com terreno plano e vistas abertas para as áreas verdes, o De La Vie oferece facilidade na construção e máxima valorização dos lotes.'
        ],
        [
                'icon' => 'assets/images/icons/icon-tech-cuida.svg',
                'title' => 'Tecnologia que cuida:',
                'text' => 'Iluminação e irrigação automatizadas garantem bem-estar nas áreas verdes e de lazer, com respeito ao meio ambiente e à rotina dos moradores.'
        ],
]

?>

<section class="s-diferenciais" id="diferenciais">
    <div class="container">
        <div class="top">
            <img src="assets/images/photos/img-diferenciais.webp" alt="">
            <div class="title-section">
                <span class="caption">diferenciais</span>
                <h2>
                    diferenciais
                    <span>CONFIRA O QUE TORNA ESSE PROJETO ÚNICO:</span>
                </h2>
            </div>

        </div>

        <div class="all-features">
            <?php foreach ($destaques as $destaque) { ?>
                <div class="item">
                    <div class="icon">
                        <img src="<?= $destaque['icon'] ?>" alt="Ícone">
                    </div>
                    <div class="infos">
                        <h3><?= $destaque['title'] ?></h3>
                        <p><?= $destaque['text'] ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="detalhe"></div>
</section>
