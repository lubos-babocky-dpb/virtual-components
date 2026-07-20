import { MetadataRepository } from '../../repositories/MetadataRepository.js';
import { MetadataKeys } from '../../constants/MetadataKeys.js';
import { StreamDownloader } from './StreamDownloader.js';
import { InitialSyncService } from './InitialSyncService.js';
import { aggregateRepository } from '../../repositories/AggregateRepository.js';

class SyncService {

    constructor() {
        this.metadataRepository = new MetadataRepository();
        this.streamDownloader = new StreamDownloader();
        this.initialSyncService = new InitialSyncService();
    }

    async start() {

        console.count('SyncService.start');

        const initialSyncCompleted =
            await this.metadataRepository.get(
                MetadataKeys.INITIAL_SYNC_COMPLETED,
                false
            );

        if (!initialSyncCompleted) {

            console.log('Initial sync required');

            await this.initialSyncService.run();

            return;
        }

        console.log('Initial sync already completed');

    }

}

export const syncService = new SyncService();