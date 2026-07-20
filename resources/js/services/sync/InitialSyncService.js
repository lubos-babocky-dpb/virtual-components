import { StreamDownloader } from './StreamDownloader.js';
import { ApiEndpoints } from '../../constants/ApiEndpoints.js';
import { aggregateDataService } from '../AggregateDataService.js';

export class InitialSyncService {
    constructor() {
        this.streamDownloader = new StreamDownloader();
    }
    async run() {
        console.log('Starting initial sync...');
        await this.streamDownloader.download(
            ApiEndpoints.aggregates.stream,
            async batch => {

                await aggregateDataService.importBatch(batch);

                console.log(`Received batch (${batch.length} records)`);

            }
        );
        console.log('Initial sync finished.');
    }

}