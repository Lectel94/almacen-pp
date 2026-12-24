class ChunkedDownloader {
    constructor() {
        this.chunkSize = 5000; // Registros por chunk
        this.currentOffset = 0;
        this.totalRecords = 0;
        this.downloadType = null;
        this.data = [];
        this.isDownloading = false;
        this.progressCallback = null;
        this.completeCallback = null;
        this.errorCallback = null;
    }

    async start(totalRecords, downloadType, callbacks) {
        this.totalRecords = totalRecords;
        this.downloadType = downloadType;
        this.progressCallback = callbacks.onProgress;
        this.completeCallback = callbacks.onComplete;
        this.errorCallback = callbacks.onError;
        this.currentOffset = 0;
        this.data = [];
        this.isDownloading = true;

        try {
            await this.processNextChunk();
        } catch (error) {
            if (this.errorCallback) {
                this.errorCallback(error);
            }
        }
    }

    async processNextChunk() {
        if (!this.isDownloading) return;

        if (this.currentOffset >= this.totalRecords) {
            // Descarga completa
            this.downloadCSV();
            return;
        }

        const chunk = Math.min(this.chunkSize, this.totalRecords - this.currentOffset);

        try {
            const response = await fetch('/livewire/message/process-chunk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    component: 'livewire.admin.audit-logs',
                    method: 'processChunk',
                    params: [this.currentOffset, chunk, this.downloadType]
                })
            });

            const result = await response.json();

            if (result.success && result.data) {
                this.data.push(...result.data);
                this.currentOffset += chunk;

                const progress = Math.round((this.currentOffset / this.totalRecords) * 100);
                if (this.progressCallback) {
                    this.progressCallback(progress, this.currentOffset, this.totalRecords);
                }

                // Procesar siguiente chunk
                await this.processNextChunk();
            } else {
                throw new Error(result.error || 'Error al procesar el chunk');
            }
        } catch (error) {
            if (this.errorCallback) {
                this.errorCallback(error);
            }
        }
    }

    downloadCSV() {
        if (this.data.length === 0) {
            if (this.errorCallback) {
                this.errorCallback(new Error('No hay datos para descargar'));
            }
            return;
        }

        // Crear el contenido CSV
        const headers = [
            'ID',
            'Fecha y Hora',
            'Usuario',
            'Email',
            'Acción',
            'Modelo',
            'ID del Modelo',
            'Descripción',
            'IP',
            'User Agent',
            'URL',
            'Valores Antiguos',
            'Valores Nuevos'
        ];

        let csvContent = '\uFEFF' + headers.join(',') + '\n';

        for (const row of this.data) {
            const escapedRow = row.map(cell => {
                if (cell === null || cell === undefined) return '';
                const stringCell = String(cell);
                if (stringCell.includes(',') || stringCell.includes('"') || stringCell.includes('\n')) {
                    return '"' + stringCell.replace(/"/g, '""') + '"';
                }
                return stringCell;
            });
            csvContent += escapedRow.join(',') + '\n';
        }

        // Descargar archivo
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.setAttribute('download', `audit_logs_${this.downloadType}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);

        this.isDownloading = false;

        if (this.completeCallback) {
            this.completeCallback();
        }
    }

    cancel() {
        this.isDownloading = false;
    }
}

window.ChunkedDownloader = ChunkedDownloader;
