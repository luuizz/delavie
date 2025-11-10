<?php

$dados = [
        ['tipo' => 'Número de Unidades:', 'valor' => 'O empreendimento conta com 57 (cinquenta e sete) lotes de unidades autônomas residenciais.'],
        ['tipo' => 'Área Total do Condomínio:', 'valor' => '41.807,57 m2'],
        ['tipo' => 'Área dos Lotes Residenciais:', 'valor' => 'Somam 21.842,92 m2, representando 52,25% da área total, com um lote médio de 383,21 m2.'],
        ['tipo' => 'Áreas Verdes:', 'valor' => '4.650,36 m2'],
        ['tipo' => 'Clube e Portaria:', 'valor' => '1.429,51 m2'],
        ['tipo' => 'Sistema de Lazer:', 'valor' => '4.660,46 m2'],
        ['tipo' => 'Vias de Circulação Internas:', 'valor' => '9.224,32 m2'],
        ['tipo' => 'Nº da Matrícula:', 'valor' => '57.778'],
];

?>

<section class="s-ficha" id="ficha-tecnica">
    <div class="container">
        <div class="title-section bg-dark" data-aos="fade-up">
            <h2>
                ficha <span>tecnica</span>
            </h2>
        </div>

        <div class="all-ficha-tecnica" data-aos="fade-up">
            <?php foreach ($dados as $item) { ?>
                <div class="item-ficha">
                    <h4><?= $item['tipo'] ?></h4>
                    <span><?= $item['valor'] ?></span>
                </div>
            <?php } ?>
        </div>
        <div class="scaffold">
            <button class="js-btn-scaffold btn-scaffold" aria-expanded="false">
                <span class="text">Ver mais</span> <i class="fa-solid fa-chevron-up"></i>
            </button>
        </div>
    </div>
</section>