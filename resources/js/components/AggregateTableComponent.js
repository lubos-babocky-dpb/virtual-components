import { aggregateRepository } from '../repositories/AggregateRepository.js';
import { aggregateDataService } from '../services/AggregateDataService.js';
import { syncService } from '../services/sync/SyncService.js';
import { AggregateFilters } from '../state/filters/AggregateFilters.js';
import { Pagination } from '../state/Pagination.js';
import { Selection } from '../state/Selection.js';

export class AggregateTableComponent {

    pagination = new Pagination();
    selection = new Selection();
    filters = new AggregateFilters();
    lastReload = 0;
    items = [];
    statusMessage = 'Inicializujem...';

    async init() {
        await this.reload();

        this.filters.component_type_title.items = await aggregateRepository.getComponentTypes();
        this.filters.vehicle_model_title.items = await aggregateRepository.getVehicleModels();

        console.log(this.filters.component_type_title);

        aggregateDataService.addEventListener(
            'changed',
            async () => {
                const now = Date.now();
                if(now - this.lastReload < 1000) {
                    return;
                }
                this.lastReload = now;
                await this.reload();
            }
        );
        await syncService.start();
    }

    async changePage(direction) {
        const changed = direction > 0
            ? this.pagination.next()
            : this.pagination.previous();
        if(changed) {
            await this.reload();
        }
    }

    async reload() {
        this.pagination.totalItemsCount = await aggregateRepository.count();
        this.items = await aggregateRepository.findPage(
            this.pagination.page,
            this.pagination.limit,
            this.filters
        );
        this.statusMessage = `Načítaných ${this.pagination.totalItemsCount} záznamov`;
    }

    async filterChanged() {
        this.pagination.page = 1;
        await this.reload();
    }
}