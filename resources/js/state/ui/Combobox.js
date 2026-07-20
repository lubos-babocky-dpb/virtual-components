export class Combobox {

    open = false;

    search = '';

    openMenu() {
        this.open = true;
    }

    closeMenu() {
        this.open = false;
    }

    clear() {
        this.search = '';
    }

}