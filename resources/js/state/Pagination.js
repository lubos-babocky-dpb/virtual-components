export class Pagination {

    page = 1;
    limit = 20;
    totalItemsCount = 0;

    get totalPages() {
        return Math.max(
            1, // empty result still has one (empty) page
            Math.ceil(this.totalItemsCount / this.limit)
        );
    }

    next() {
        if (this.page < this.totalPages) {
            this.page++;
            return true;
        }
        return false;
    }

    previous() {
        if (this.page > 1) {
            this.page--;
            return true;
        }
        return false;
    }
}