
var ErpLoader = {
    basePath: '/be/newkendoui/js/',
    loadedFiles: new Set(),

    load: function(files) {
        return Promise.all(files.map(file => {
            if (this.loadedFiles.has(file)) return Promise.resolve();

            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = `${this.basePath}${file}`;
                script.async = true;
                script.onload = () => {
                    this.loadedFiles.add(file);
                    resolve();
                };
                script.onerror = () => {
                    const msg = `[ErpLoader] Error crítico: No se pudo cargar el archivo ${file} en la ruta ${this.basePath}`;
                    console.error(msg);
                    reject(msg);
                };
                document.head.appendChild(script);
            });
        }));
    }
};