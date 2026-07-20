import { createApp } from 'vue';
import BookFilters from './components/BookFilters.vue';
import ConfirmModal from './components/ConfirmModal.vue';
import CoverPreview from './components/CoverPreview.vue';
import FlashMessage from './components/FlashMessage.vue';
import MobileMenu from './components/MobileMenu.vue';
import RentalPeriodSelector from './components/RentalPeriodSelector.vue';

const components = {
    BookFilters,
    ConfirmModal,
    CoverPreview,
    FlashMessage,
    MobileMenu,
    RentalPeriodSelector,
};

Object.entries(components).forEach(([name, component]) => {
    document.querySelectorAll(`[data-vue="${name}"]`).forEach((element) => {
        const props = element.dataset.props ? JSON.parse(element.dataset.props) : {};

        createApp(component, props).mount(element);
    });
});
