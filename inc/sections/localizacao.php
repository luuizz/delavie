<?php
$items_localizacao = [
        ['texto' => 'Jardim Barcelona', 'tempo' => '2 min'],
        ['texto' => 'Bairro Jardim São Marcos', 'tempo' => '3 min'],
        ['texto' => 'Centro Comercial da Galeria Novo Espaço', 'tempo' => '3 min'],
        ['texto' => 'Paróquia São Judas Tadeu', 'tempo' => '3 min'],
        ['texto' => 'Hospital São Marcos', 'tempo' => '4 min'],
        ['texto' => 'SESI', 'tempo' => '4 min'],
        ['texto' => 'Hotel Recreio São Jorge', 'tempo' => '5 min'],
        ['texto' => 'Supermercado Nova', 'tempo' => '6 min'],
        ['texto' => 'Prefeitura Municipal de Jaboticabal', 'tempo' => '8 min'],
        ['texto' => 'UNESP', 'tempo' => '13 min'],
        ['texto' => 'Clube de Campo Dr. Laffranchi', 'tempo' => '15 min'],
]

?>

<section class="s-localizacao" id="localizacao">
    <div class="container">
        <div class="left-info" data-aos="fade-right">
            <div class="title-section">
                <span class="caption">
                    Localização
                </span>
                <h2>
                    localização
                    <span>QUE FAZ TODA A DIFERENÇA</span>
                </h2>
            </div>
            <ul class="custom-list">
                <?php foreach ($items_localizacao as $index => $item) : ?>
                    <li>
                        <span><?= $item['texto']; ?></span>
                        <span class="dots"></span>
                        <span><?= $item['tempo']; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="right-infos" data-aos="fade-left">
            <p>Localizado no coração do bairro Monterrey, uma região de alta valorização imobiliária em Jaboticabal, o
                empreendimento acolhe os sonhos de famílias que buscam bem-estar, sofisticação, tecnologia e
                privacidade. Com poucas unidades, lazer privativo e infraestrutura de alto padrão, o De La Vie cria uma
                atmosfera única, onde o design moderno e elegante integra sua rotina e cuida de você em cada
                detalhe.</p>
            <div class="info">
                <figure class="icon">
                    <img src="assets/images/icons/icon-gps.svg" alt="">
                </figure>
                <h3>
                    <span>Visite o plantão de vendas:</span>
                    <strong>Av. General Glicério, 600</strong> - Centro, Jaboticabal, SP
                </h3>
            </div>
        </div>
    </div>

    <iframe class="mapa" data-aos="fade-up"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4686.702991260299!2d-48.323937199999996!3d-21.256581999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94b96b7c803f6a49%3A0x8aa8c15cb71c4d5a!2sAv.%20Gen.%20Glic%C3%A9rio%2C%20600%20-%20Centro%2C%20Jaboticabal%20-%20SP%2C%2014870-520!5e1!3m2!1spt-BR!2sbr!4v1762378442702!5m2!1spt-BR!2sbr"
            width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
