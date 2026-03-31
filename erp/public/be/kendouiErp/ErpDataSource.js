var ErpDataSource = {
    /**
     * Prepara el objeto de configuración para un Kendo DataSource.
     * @param {Object|Array} config - Configuración del usuario o Array de datos.
     * @returns {Object} Configuración lista para Kendo.
     */
    build: function(config) {

        if(!config){
            return;
        }

        // Si el usuario pasa un array directamente [{}, {}]
        if (Array.isArray(config)) {
            return { data: config };
        }

        // Si el objeto de configuración tiene el atributo 'data', se utiliza directamente
        if (config.data) {
            return { data: config.data };
        }

        // Si es un objeto de configuración (URL, transporte, etc.)
        return $.extend(true, {
            transport: {
                read: {
                    dataType: "jsonp"
                }
            },
            pageSize: 50,
            schema: {
                data: 'data',
                total: 'count'
            }
        }, config);
    }
};



// const ErpDataSource = {
//     name: "ErpDataSource",
//     files: [
//         'kendo.core.min.js',
//         'kendo.data.min.js'
//     ],

//     /**
//      * Inicializa un Kendo DataSource respetando la estructura oficial.
//      * @param {Object} userConfig - Configuración nativa (transport.read.url, etc.)
//      */
//     init: async function(userConfig) {
//         try {

//             await ErpLoader.load(this.files);

//             // 1. Si es un Array, es un DataSource local simple
//             if (Array.isArray(userConfig)) {
//                 return new kendo.data.DataSource({ data: userConfig });
//             }

//             if (userConfig.data) {
//                 return new kendo.data.DataSource(userConfig);
//             }

//             // 2. Definimos los valores por defecto del ERP siguiendo la jerarquía oficial
//             const erpDefaults = {
//                 transport: {
//                     read: {
//                         type: "POST",
//                         dataType: "jsonp"
//                     }
//                 },
//                 schema: {
//                     data: "data",
//                     total: "count"
//                 },
//                 serverPaging: true,
//                 serverFiltering: true,
//                 serverSorting: true,
//                 pageSize: 50
//             };

//             // 3. Fusionamos: userConfig sobreescribe a erpDefaults
//             // Usamos $.extend(true, ...) para fusionar objetos anidados (como transport o schema)
//             const finalConfig = $.extend(true, {}, erpDefaults, userConfig);

//             // 4. Retornamos la instancia nativa
//             return new kendo.data.DataSource(finalConfig);

//         } catch (err) {
//             console.error(`[${this.name}] Error de inicialización:`, err);
//             return null;
//         }
//     }
// };