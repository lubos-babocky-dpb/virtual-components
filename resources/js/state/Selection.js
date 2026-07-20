export class Selection {

    selected = [];

    isSelected(serialNumber) {
        return this.selected.includes(serialNumber);
    }

    toggle(serialNumber) {

        if (this.isSelected(serialNumber)) {
            this.selected =
                this.selected.filter(
                    x => x !== serialNumber
                );
            return;
        }

        this.selected.push(serialNumber);

    }

    clear() {
        this.selected = [];
    }

}