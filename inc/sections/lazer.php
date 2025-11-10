<?php
$areas_atuacao = [
        ['icon' => 'assets/images/icons/icon-salao-gourmet.svg', 'text' => 'Salão Gourmet'],
        ['icon' => 'assets/images/icons/icon-infra-salao-jogos.svg', 'text' => 'Infraestrutura para salão de jogos'],
        ['icon' => 'assets/images/icons/icon-piscina-praia.svg', 'text' => 'Piscina praia'],
        ['icon' => 'assets/images/icons/infra-academia.svg', 'text' => 'Infraestrutura para academia'],
        ['icon' => 'assets/images/icons/icon-quadra-poliesportiva.svg', 'text' => 'Quadra poliesportiva'],
        ['icon' => 'assets/images/icons/icon-quadra-tennis.svg', 'text' => 'Quadra de beach tennis'],
        ['icon' => 'assets/images/icons/icon-playground.svg', 'text' => 'Playground'],
        ['icon' => 'assets/images/icons/icon-redario.svg', 'text' => 'Redário'],
        ['icon' => 'assets/images/icons/icon-pomar.svg', 'text' => 'Pomar'],
];

$galeria = [
        ['foto' => 'assets/images/photos/galeria/img-academia.webp', 'descricao' => 'Image 1'],
        ['foto' => 'assets/images/photos/galeria/img-brinquedoteca.webp', 'descricao' => 'Image 2'],
        ['foto' => 'assets/images/photos/galeria/img-complexo-esportes.webp', 'descricao' => 'Image 3'],
        ['foto' => 'assets/images/photos/galeria/img-gourmet-winebar.webp', 'descricao' => 'Image 4'],
        ['foto' => 'assets/images/photos/galeria/img-piscina.webp', 'descricao' => 'Image 5'],
        ['foto' => 'assets/images/photos/galeria/img-playground-infantil.webp', 'descricao' => 'Image 6'],
        ['foto' => 'assets/images/photos/galeria/img-portaria-secundaria.webp', 'descricao' => 'Image 7'],
        ['foto' => 'assets/images/photos/galeria/img-praca-petplace.webp', 'descricao' => 'Image 8'],
        ['foto' => 'assets/images/photos/galeria/img-quadra_interna.webp', 'descricao' => 'Image 9'],
        ['foto' => 'assets/images/photos/galeria/img-salao-festas.webp', 'descricao' => 'Image 10'],
        ['foto' => 'assets/images/photos/galeria/img-academia.webp', 'descricao' => 'Image 1'],
        ['foto' => 'assets/images/photos/galeria/img-brinquedoteca.webp', 'descricao' => 'Image 2'],
        ['foto' => 'assets/images/photos/galeria/img-complexo-esportes.webp', 'descricao' => 'Image 3'],
        ['foto' => 'assets/images/photos/galeria/img-gourmet-winebar.webp', 'descricao' => 'Image 4'],
        ['foto' => 'assets/images/photos/galeria/img-piscina.webp', 'descricao' => 'Image 5'],
        ['foto' => 'assets/images/photos/galeria/img-playground-infantil.webp', 'descricao' => 'Image 6'],
        ['foto' => 'assets/images/photos/galeria/img-portaria-secundaria.webp', 'descricao' => 'Image 7'],
        ['foto' => 'assets/images/photos/galeria/img-praca-petplace.webp', 'descricao' => 'Image 8'],
        ['foto' => 'assets/images/photos/galeria/img-quadra_interna.webp', 'descricao' => 'Image 9'],
        ['foto' => 'assets/images/photos/galeria/img-salao-festas.webp', 'descricao' => 'Image 10'],
];

?>

<section class="s-lazer" id="lazer">
    <div class="container">
        <div class="top">
            <div class="left-area text-white" data-aos="fade-right">
                <p>O lazer integrado faz parte do conceito do De La Vie para abranger todas as áreas da sua vida e visa
                    oferecer experiências sensoriais além das expectativas em um espaço de 4.660,46 m2.</p>
            </div>
            <div class="right-area" data-aos="fade-left">
                <div class="title-section bg-dark inverted">
                    <span class="caption">Lazer</span>
                    <h2>
                        UM VERDADEIRO
                        CLUBE PRIVATIVO
                        <span>ao seu dispor</span>
                    </h2>
                </div>
            </div>
        </div>

        <div class="slide-main" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($galeria as $item) { ?>
                    <div class="swiper-slide">
                        <img data-fancybox src="<?= $item['foto'] ?>" alt="<?= $item['descricao'] ?>">
                    </div>
                <?php } ?>
            </div>

            <div class="swiper-button-prev">
                <img src="assets/images/icons/button-arrow.svg" alt="Ícone de seta">
            </div>
            <div class="swiper-button-next">
                <img src="assets/images/icons/button-arrow.svg" alt="Ícone de seta">
            </div>
        </div>
    </div>

    <div class="area-thumbs">
        <div class="swiper-wrapper">
            <?php foreach ($galeria as $item) { ?>
                <div class="swiper-slide">
                    <img src="<?= $item['foto'] ?>" alt="<?= $item['descricao'] ?>">
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="container">
        <ul class="areas-atuacao">
            <?php foreach ($areas_atuacao as $key => $item) { ?>
                <li>
                    <div class="icon">
                        <img src="<?= $item['icon'] ?>" alt="<?= $item['text'] ?>">
                    </div>
                    <span><?= $item['text'] ?></span>
                </li>
            <?php } ?>
        </ul>
    </div>

    <div class="divider"></div>
</section>