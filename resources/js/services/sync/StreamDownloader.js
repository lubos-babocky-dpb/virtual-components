export class StreamDownloader {

    /**
     * @param {string} url
     * @param {function(Array<Object>): Promise<void>} onBatch
     * @param {Object} options
     * @param {number} options.batchSize
     */
    async download(url, onBatch, options = {}) {

        const batchSize = options.batchSize ?? 500;

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        if (!response.body) {
            throw new Error('Response body is empty.');
        }

        const reader = response.body.getReader();
        const decoder = new TextDecoder();

        let buffer = '';
        let batch = [];

        while (true) {

            const { done, value } = await reader.read();

            if (done) {
                break;
            }

            buffer += decoder.decode(value, { stream: true });

            const lines = buffer.split('\n');

            buffer = lines.pop();

            for (const line of lines) {

                if (!line.trim()) {
                    continue;
                }

                batch.push(JSON.parse(line));

                if (batch.length >= batchSize) {

                    await onBatch(batch);

                    batch = [];
                }
            }

            await new Promise(resolve => requestAnimationFrame(resolve));
        }

        if (buffer.trim()) {
            batch.push(JSON.parse(buffer));
        }

        if (batch.length > 0) {
            await onBatch(batch);
        }
    }

}