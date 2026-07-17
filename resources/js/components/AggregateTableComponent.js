import { AggregateRepository } from '../repositories/AggregateRepository.js';
import { SyncService } from '../services/sync/SyncService.js';

export function AggregateTableComponent() {

    const repository = new AggregateRepository();
    const syncService = new SyncService();

    return {

        items: [],
        page: 1,
        limit: 20,
        totalItemsCount: 0,

        statusMessage: 'Inicializujem...',

        async init() {

            this.totalItemsCount =
                await repository.count();

            this.items =
                await repository.findPage(
                    this.page,
                    this.limit
                );

            this.statusMessage =
                `Načítaných ${this.totalItemsCount} záznamov`;

            syncService.start();
        }

    };
}