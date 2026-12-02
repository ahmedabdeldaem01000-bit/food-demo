import Swiper from 'swiper';
import { A11y, Autoplay, EffectFade, Keyboard, Navigation, Pagination } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const sliderOptions = {
    hero: {
        slidesPerView: 1,
        spaceBetween: 0,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: 850,
        autoplay: !reducedMotion,
        breakpoints: {},
    },
    offers: {
        slidesPerView: 1.08,
        spaceBetween: 14,
        speed: 550,
        breakpoints: {
            560: { slidesPerView: 1.55, spaceBetween: 16 },
            760: { slidesPerView: 2, spaceBetween: 18 },
            1080: { slidesPerView: 2.7, spaceBetween: 20 },
        },
    },
    categories: {
        slidesPerView: 2.05,
        spaceBetween: 12,
        speed: 500,
        breakpoints: {
            480: { slidesPerView: 2.6, spaceBetween: 14 },
            680: { slidesPerView: 3.5, spaceBetween: 16 },
            900: { slidesPerView: 4.5, spaceBetween: 18 },
            1180: { slidesPerView: 6, spaceBetween: 20 },
        },
    },
    products: {
        slidesPerView: 1.12,
        spaceBetween: 12,
        speed: 550,
        breakpoints: {
            520: { slidesPerView: 1.65, spaceBetween: 14 },
            700: { slidesPerView: 2.25, spaceBetween: 16 },
            920: { slidesPerView: 3, spaceBetween: 18 },
            1180: { slidesPerView: 4, spaceBetween: 20 },
        },
    },
};

function initializeSwiper(element) {
    if (element.swiper) return;

    const type = element.dataset.swiper;
    const options = sliderOptions[type];
    if (!options) return;

    const section = element.closest('[data-swiper-section]') ?? element.parentElement;
    const nextButton = section?.querySelector('[data-swiper-next]') ?? null;
    const previousButton = section?.querySelector('[data-swiper-prev]') ?? null;
    const pagination = section?.querySelector('.swiper-pagination') ?? null;
    const slideCount = element.querySelectorAll('.swiper-slide').length;

    const modules = [A11y, Keyboard];
    const config = {
        ...options,
        modules,
        watchOverflow: true,
        grabCursor: type !== 'hero',
        keyboard: { enabled: true, onlyInViewport: true },
        loop: type === 'hero' && slideCount > 1,
        navigation: nextButton && previousButton
            ? { nextEl: nextButton, prevEl: previousButton }
            : false,
        pagination: pagination
            ? { el: pagination, clickable: true, dynamicBullets: type === 'hero' }
            : false,
        a11y: {
            enabled: true,
            prevSlideMessage: 'Previous slide',
            nextSlideMessage: 'Next slide',
            paginationBulletMessage: 'Go to slide {{index}}',
        },
    };

    if (type === 'hero') {
        config.modules = [...modules, Autoplay, EffectFade, Navigation, Pagination];
        config.autoplay = element.dataset.swiperAutoplay === 'true' && !reducedMotion
            ? { delay: 6200, disableOnInteraction: false, pauseOnMouseEnter: true }
            : false;
    } else {
        config.modules = [...modules, Navigation, Pagination];
    }

    const swiper = new Swiper(element, config);

    if (type === 'hero') {
        const currentSlide = section?.querySelector('[data-slide-current]');
        const updateCounter = () => {
            if (currentSlide) {
                currentSlide.textContent = String(swiper.realIndex + 1).padStart(2, '0');
            }
        };

        swiper.on('slideChange', updateCounter);
        updateCounter();
    }
}

export function initializeStorefrontSwipers(root = document) {
    root.querySelectorAll('[data-swiper]').forEach(initializeSwiper);
}

initializeStorefrontSwipers();
