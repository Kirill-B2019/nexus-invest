import './bootstrap';

import Alpine from 'alpinejs';
import './audiences'; // регистрирует Alpine-компонент 'audiences' через alpine:init
import './lk';         // НЕКСУС ЛК: nkShell/nkDropdown/nkTabs/nkFilter/nkModal/nkWizard/nkCalc
window.Alpine = Alpine;

Alpine.start();
