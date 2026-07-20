import { db } from '../database/Database.js';

class AggregateRepository extends EventTarget {

    async count() {

        return db.items.count();
    }

    async findPage(page = 1, limit = 20, filters = null) {

        const offset = (page - 1) * limit;

        let query = db.items
            .orderBy('dismounted_at')
            .reverse();

        if(filters) {
            query = query.filter(item => filters.match(item));
        }

        return query
            .offset(offset)
            .limit(limit)
            .toArray();
    }

    async bulkPut(items) {
        await db.items.bulkPut(items);
        this.dispatchEvent(
            new Event('changed')
        );
    }

    async getComponentTypes() {
        return db.items
            .orderBy('component_type_title')
            .uniqueKeys();
    }

    async getVehicleModels() {
        return db.items
            .orderBy('vehicle_model_title')
            .uniqueKeys();
    }
}

export const aggregateRepository =
    new AggregateRepository();