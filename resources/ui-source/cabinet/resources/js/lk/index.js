/**
 * НЕКСУС ЛК 2026-12-07 Точка входа Alpine-модулей закрытой части.
 *
 * Подключение — в resources/js/app.js после существующих импортов:
 *   import './lk';
 *
 * Модули регистрируют Alpine-компоненты через alpine:init (см. audiences.js):
 *   nkShell, nkDropdown, nkTabs, nkFilter, nkModal, nkWizard, nkCalc
 */
import './nkShell';
import './nkDropdown';
import './nkTabs';
import './nkFilter';
import './nkModal';
import './nkWizard';
import './nkCalc';
