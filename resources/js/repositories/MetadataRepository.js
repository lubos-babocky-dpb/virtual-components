import { db } from '../database/Database.js';

export class MetadataRepository {

    async get(key, defaultValue = null) {

        const record = await db.metadata.get(key);

        return record
            ? record.value
            : defaultValue;
    }

    async set(key, value) {

        await db.metadata.put({
            key,
            value,
        });
    }

    async remove(key) {

        await db.metadata.delete(key);
    }

}