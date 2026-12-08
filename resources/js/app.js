// Fonts & icons (self-hosted via @fontsource, SIL OFL)
import '@fontsource-variable/inter/wght.css';
import '@fontsource-variable/bricolage-grotesque/wght.css';
import '@fontsource/instrument-serif/latin-400-italic.css';
import '../css/icons.css';

import { Collapse, Modal, Offcanvas, Tab } from 'bootstrap';
import { initHeader } from './modules/header';
import { initMotion } from './modules/motion';
import { initPortfolio } from './modules/portfolio';
import { initForms, captureUtm } from './modules/forms';
import { initVideos } from './modules/video';
import { initSliders } from './modules/sliders';
import { initPricing } from './modules/pricing';
import { initBrief } from './modules/brief';
import { initReviews } from './modules/reviews';
import { initHeroBrief } from './modules/hero-brief';

window.bootstrap = { Collapse, Modal, Offcanvas, Tab };

const ready = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

ready(() => {
    captureUtm();
    initHeader();
    initPortfolio();
    initForms();
    initVideos();
    initPricing();
    initReviews();
    initBrief();
    initHeroBrief();
    initSliders();
    initMotion();
});
