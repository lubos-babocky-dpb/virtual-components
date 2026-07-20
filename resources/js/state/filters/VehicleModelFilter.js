import { Combobox } from '../ui/Combobox.js';

export class VehicleModelFilter {

    value = '';
    items = [];
    combobox = new Combobox();

    get filteredModels() {
        const search = this.combobox.search.toLowerCase();
        return this.items.filter(item =>
            item.toLowerCase().includes(search)
        );
    }

    match(vehicle_model_title) {
        if (!this.value) {
            return true;
        }
        return vehicle_model_title === this.value;
    }

    select(item) {
        this.value = item;
        this.combobox.search = item;
        this.combobox.closeMenu();
    }

    clear() {
        this.value = '';
        this.combobox.clear();
    }
}