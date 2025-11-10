const thumbsSlide = new Swiper('.area-thumbs', {
    watchSlidesProgress: true,
    freeMode: true,
    slidesPerView: 10,
    spaceBetween: 30,
    slideToClickedSlide: true,
    breakpoints: {
        320: {slidesPerView: 1.5, spaceBetween: 16},
        560: {slidesPerView: 3.5, spaceBetween: 16},
        768: {slidesPerView: 4, spaceBetween: 20},
        1024: {slidesPerView: 10, spaceBetween: 30},
    },
});

const mainSlide = new Swiper('.slide-main', {
    slidesPerView: 1,
    loopedSlides: 10,
    thumbs: {swiper: thumbsSlide},
    navigation: {
        nextEl: '.slide-main .swiper-button-next',
        prevEl: '.slide-main .swiper-button-prev',
    },
});

// compensa o offset no clique da thumb
thumbsSlide.on('click', (swiper) => {
    if (swiper.clickedIndex == null) return;

    // realIndex corrige o deslocamento causado pelos slides duplicados
    const realIndex = swiper.clickedSlide.dataset.swiperSlideIndex
        ? parseInt(swiper.clickedSlide.dataset.swiperSlideIndex)
        : swiper.clickedIndex;

    // centraliza a thumb clicada com offset calculado
    const offset = Math.floor(swiper.params.slidesPerView / 2);
    swiper.slideToLoop(realIndex - offset);
    mainSlide.slideToLoop(realIndex);
});

// mantém as thumbs alinhadas no slide principal
mainSlide.on('slideChange', () => {
    const realIndex = mainSlide.realIndex;
    const offset = Math.floor(thumbsSlide.params.slidesPerView / 2);

    thumbsSlide.slideToLoop(realIndex - offset);
});

Fancybox.bind('[data-fancybox]', {theme: 'light'});