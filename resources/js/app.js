import { initNavbar } from './modules/navbar';
import { initCalculator } from './modules/calculator';
import { initDashboard } from './modules/dashboard';
import { initRecommendations } from './modules/recommendations';
import { initAuth } from './modules/auth';

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initCalculator();
    initDashboard();
    initRecommendations();
    initAuth();
});
