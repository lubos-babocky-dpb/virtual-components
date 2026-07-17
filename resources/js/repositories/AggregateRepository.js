import { db } from '../database/Database';

export class AggregateRepository {

    async count() {
        return await db.items.count();
    }


    async findPage(page = 1, limit = 20) {

        const offset = (page - 1) * limit;

        return await db.items
            .orderBy('dismounted_at')
            .reverse()
            .offset(offset)
            .limit(limit)
            .toArray();
    }


    async bulkPut(items) {
        return await db.items.bulkPut(items);
    }

}