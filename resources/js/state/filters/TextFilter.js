export class TextFilter {

    value = '';

    get isActive() {
        return this.value.trim() !== '';
    }

    clear() {
        this.value = '';
    }

    match(text) {

        if (!this.isActive) {
            return true;
        }

        return String(text)
            .toLowerCase()
            .includes(this.value.toLowerCase());

    }

}