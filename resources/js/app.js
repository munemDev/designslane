// Fonts & icons (self-hosted via @fontsource, SIL OFL)
import '@fontsource-variable/inter/wght.css';
import '@fontsource-variable/bricolage-grotesque/wght.css';
import '@fontsource/instrument-serif/latin-400-italic.css';
import '../css/icons.css';
import 'swiper/css';

import { Collapse, Modal, Offcanvas, Tab } from 'bootstrap';
import { initHeader } from './modules/header';
import { initMotion } from './modules/motion';
import { initPortfolio } from './modules/portfolio';
import { initForms, captureUtm } from './modules/forms';
import { initVideos } from './modules/video';
import { initSliders } from './modules/sliders';
import { initPricing } from './modules/pricing';
import { initOrder } from './modules/order';
import { initBrief } from './modules/brief';
import { initReviews } from './modules/reviews';
import { initHeroBrief } from './modules/hero-brief';

window.bootstrap = { Collapse, Modal, Offcanvas, Tab };

const ready = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

// In-page links need real section heights (see content-visibility in _base.scss).
document.addEventListener('click', (e) => {
    if (e.target.closest?.('a[href*="#"]')) document.documentElement.classList.add('full-layout');
}, { capture: true });

ready(() => {
    captureUtm();
    initHeader();
    initPortfolio();
    initForms();
    initVideos();
    initPricing();
    initOrder();
    initReviews();
    initBrief();
    initHeroBrief();
    initSliders();
    initMotion();
});
