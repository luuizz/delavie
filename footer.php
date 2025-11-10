<?php
include 'inc/data/social-network.php'; ?>

<footer>
    <div class="container">
        <div class="left-area">
            <div class="top">
                <div class="left-side">
                    <img src="assets/images/logos/logo-delavie-footer.svg" alt="Logotipo da De La Vie" class="logo">

                    <ul>
                        <?php foreach ($dados_socials as $item) { ?>
                            <li>
                                <a href="<?= $item['link'] ?>" target="_blank" rel="nofollow noopener noreferrer">
                                    <img src="<?= $item['image'] ?>" alt="Icone">
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>

                <div class="right-side">
                    <div class="logo-comercial">
                        <h6>COMERCIALIZAÇÃO:</h6>
                        <img src="assets/images/logos/logo-nosralla.png" alt="Logotipo Nosralla">
                    </div>

                    <ul class="contatos">
                        <li>
                            <a href="" class="link-contact whatsapp" target="_blank" rel="nofollow noopener noreferrer">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>16 99624-5005</span>
                            </a>
                        </li>
                        <?php foreach ($dados_socials as $item) { ?>
                            <li>
                                <a href="<?= $item['link'] ?>" class="link-contact" target="_blank"
                                   rel="nofollow noopener noreferrer">
                                    <i class="<?= $item['icon_class'] ?>"></i>
                                    <span><?= $item['label_url'] ?></span>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>

            <div class="legal">
                <p>Material preliminar sujeito a alterações. Conforme a Lei 4591/64 e o Código de Defesa do
                    Consumidor, o empreendimento será comercializado apenas após o Registro do Memorial de
                    Incorporação. As imagens e perspectivas do empreendimento são meramente ilustrativas e possuem
                    sugestão de decoração e/ou de paisagismo, podendo ser alteradas sem prévio aviso. As áreas
                    comuns e unidades serão entregues conforme memorial descritivo. Incorporador responsável:
                    CONDOMÍNIO DE LA VIE SPE LTDA inscrita no CNPJ 51.447.668/0001-12. </p>
            </div>
        </div>

        <div class="right-area">
            <h5>Receba agora mais informações com exclusividade!</h5>
            <h6>Cadastre-se aqui:</h6>

            <form class="form-footer" action="">
                <div class="form-group">
                    <input type="text" placeholder="Nome" required name="nome" id="nome">
                </div>

                <div class="form-group">
                    <input type="email" placeholder="E-mail" required name="email" id="email">
                </div>

                <div class="form-group">
                    <input type="tel" placeholder="Telefone" required name="telefone" id="telefone">
                </div>

                <div class="form-group">
                    <textarea name="mensagem" placeholder="Mensagem" id="mensagem" rows="10"></textarea>
                </div>

                <div class="form-button">
                    <button>Enviar</button>
                </div>
            </form>
        </div>
    </div>
</footer>

<?php include 'inc/components/copy.php'; ?>
<script src="assets/js/plugins.js"></script>
<script src="assets/js/all.js"></script>
</body>
</html>
