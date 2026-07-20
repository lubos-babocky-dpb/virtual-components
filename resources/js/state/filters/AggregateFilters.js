import { ComponentTypeFilter } from './ComponentTypeFilter.js';
import { TextFilter } from './TextFilter.js';
import { VehicleModelFilter } from './VehicleModelFilter.js';

export class AggregateFilters {

    serial_number = new TextFilter();
    vehicle_model_title = new VehicleModelFilter();
    component_type_title = new ComponentTypeFilter();
    vehicle_code = new TextFilter();
    task_item_id = new TextFilter();

    match(item) {
        return this.serial_number.match(item.serial_number)
            && this.vehicle_model_title.match(item.vehicle_model_title)
            && this.component_type_title.match(item.component_type_title)
            && this.vehicle_code.match(item.vehicle_code)
            && this.task_item_id.match(item.task_item_id);
    }

    clear() {
        this.serial_number.clear();
        this.vehicle_model_title.clear();
        this.component_type_title.clear();
        this.vehicle_code.clear();
        this.task_item_id.clear();
    }
}