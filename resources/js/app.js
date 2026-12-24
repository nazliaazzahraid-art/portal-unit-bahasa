import Alpine from 'alpinejs';

Alpine.data('scheduleFilters', (initialType = 'all', initialStatus = 'all') => ({
    type: initialType,
    status: initialStatus,

    setType(type) {
        this.type = type;
        this.navigate();
    },

    setStatus(status) {
        this.status = status;
        this.navigate();
    },

    navigate() {
        const url = new URL(window.location.href);

        if (this.type === 'all') {
            url.searchParams.delete('type');
        } else {
            url.searchParams.set('type', this.type);
        }

        if (this.status === 'all') {
            url.searchParams.delete('status');
        } else {
            url.searchParams.set('status', this.status);
        }

        window.location.assign(url.toString());
    },
}));

window.Alpine = Alpine;
Alpine.start();
