/**
 * Live notification popover backed by the authenticated cabinet endpoints.
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkNotifications', ({ endpoint, readTemplate, initialCount = 0 }) => ({
        open: false,
        loading: false,
        error: null,
        items: [],
        count: Number(initialCount),

        async toggle() {
            this.open = !this.open;
            if (this.open) await this.load();
        },

        close() {
            this.open = false;
        },

        async load() {
            this.loading = true;
            this.error = null;

            try {
                const response = await fetch(endpoint, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!response.ok) throw new Error(`Notification request failed: ${response.status}`);

                const payload = await response.json();
                if (!Array.isArray(payload.items) || !Number.isFinite(Number(payload.count))) {
                    throw new Error('Notification response has an invalid shape');
                }

                this.items = payload.items;
                this.count = Number(payload.count);
            } catch (error) {
                console.error(error);
                this.error = 'Не удалось загрузить уведомления. Попробуйте ещё раз.';
            } finally {
                this.loading = false;
            }
        },

        async openNotification(item) {
            if (item.unread) {
                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                    if (!csrf) throw new Error('Missing CSRF token');

                    const url = readTemplate.replace('__notification_id__', encodeURIComponent(item.id));
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });
                    if (!response.ok) throw new Error(`Mark notification read failed: ${response.status}`);

                    const result = await response.json();
                    if (!result.read) throw new Error('Notification was not marked as read');

                    item.unread = false;
                    this.count = Math.max(0, this.count - 1);
                } catch (error) {
                    console.error(error);
                    this.error = 'Не удалось отметить уведомление прочитанным.';
                    return;
                }
            }

            this.close();
            if (item.link) {
                try {
                    const target = new URL(item.link, window.location.origin);
                    if (!['http:', 'https:'].includes(target.protocol)) throw new Error('Unsupported notification link protocol');
                    window.location.assign(target.href);
                } catch (error) {
                    console.error(error);
                    this.error = 'Ссылка в уведомлении недействительна.';
                    this.open = true;
                }
            }
        },
    }));
});
