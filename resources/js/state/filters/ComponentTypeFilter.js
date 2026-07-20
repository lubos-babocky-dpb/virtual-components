export class ComponentTypeFilter {

    value = '';
    items = [];

    

    match(component_type_title) {

        if (!this.value) {
            return true;
        }

        return component_type_title === this.value;
    }

    clear() {
        this.value = '';
    }
}