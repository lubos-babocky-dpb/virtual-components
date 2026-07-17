import { AggregateRepository } from '../../repositories/AggregateRepository.js';
import { MetadataRepository } from '../../repositories/MetadataRepository.js';
import { MetadataKeys } from '../../constants/MetadataKeys.js';
import { StreamDownloader } from './StreamDownloader.js';

export class SyncService {

    constructor() {

        this.aggregateRepository = new AggregateRepository();
        this.metadataRepository = new MetadataRepository();
        this.streamDownloader = new StreamDownloader();
    }

    async start() {

        console.log('sync started');

        const initialSyncCompleted =
            await this.metadataRepository.get(
                MetadataKeys.INITIAL_SYNC_COMPLETED,
                false
            );

        if (!initialSyncCompleted) {

            console.log('Initial sync required');

            return;
        }

        console.log('Initial sync already completed');

    }

}