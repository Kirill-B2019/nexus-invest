# Локальные ресурсы форм

Закрытая зона использует Nexus layout и Vite. Существующие формы напрямую используют следующие ресурсы из `public/app/`:

- `css/vendor/bootstrap.min.css` и `js/vendor/bootstrap.bundle.min.js` — модальное окно обрезки изображения в форме проекта.
- `css/vendor/cropper.min.css` и `js/vendor/cropper.min.js` — обрезка изображения в формах проекта и профиля.
- `js/vendor/jquery-3.3.1.min.js` — зависимость модального окна Bootstrap в форме проекта.
- `js/project-form.js` и `js/project-image-cropper.js` — логика формы проекта.
- `js/swal-confirm-forms.js` — подтверждение форм с атрибутом `data-swal-confirm` в Nexus layout.

Старый Dore layout и его runtime-ассеты удалены. Исходные HTML/SCSS-примеры шаблона в `resources/src/app/` сохранены отдельно и не загружаются закрытыми страницами.
