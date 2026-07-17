if (window.Alpine) {
    Alpine.data('aggregatesTableComponent', () => ({
        init() {
            console.log('===== AGGREGATES COMPONENT INIT =====');
        },
    }));
} else {
    console.log('===== ALPINE DOES NOT EXIST =====');
}
