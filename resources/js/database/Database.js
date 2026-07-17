import Dexie from 'dexie';
import { AggregateSchema } from './schemas/AggregateSchema';
import { MetadataSchema } from './schemas/MetadataSchema.js';

class Database extends Dexie {

    constructor() {
        super('AggDB');

        this.version(1).stores({
            ...AggregateSchema,
            ...MetadataSchema,
        });
    }
}

export const db = new Database();