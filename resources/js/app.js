import './bootstrap';

import Alpine from 'alpinejs';
import './audiences'; // регистрирует Alpine-компонент 'audiences' через alpine:init
import './lk/nkShell';
import './lk/nkDropdown';
import './lk/nkNotifications';
import './lk/nkTabs';
import './lk/nkFilter';
import './lk/nkModal';
import './lk/nkWizard';
import './lk/nkCalc';
window.Alpine = Alpine;

Alpine.start();
