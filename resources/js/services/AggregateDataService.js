import { aggregateRepository } from "../repositories/AggregateRepository";

class AggregateDataService {

    async importBatch(batch) {
        await aggregateRepository.bulkPut(batch);
    }

    addEventListener(...args) {
        aggregateRepository.addEventListener(...args);
    }

    removeEventListener(...args) {
        aggregateRepository.removeEventListener(...args);
    }
}

export const aggregateDataService = new AggregateDataService();