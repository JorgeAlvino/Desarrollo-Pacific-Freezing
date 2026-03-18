window.ERP = window.ERP || {};

window.ERP.Upload = {
    name: "ErpUpload",
    init: function(config, kendoConfig) {
        try {
            // 1. Validar input
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El input no existe en el DOM.`);
                return;
            }

            // Verificar si el componente ya ha sido inicializado
            if (config.input.data("kendoUpload")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            const ErpConfig = {
                //dropZone: config.input.closest('.k-upload'), // Zona de arrastre
                localization: {
                    cancel: "Cancelar", // Botón para cancelar la acción
                    clearSelectedFiles: "Limpiar Selección", // Botón para limpiar la selección de archivos
                    dropFilesHere: "Arrastra o dale click para seleccionar una archivo", // Mensaje para arrastrar o seleccionar archivos
                    headerStatusPaused: "Pausado", // Estado de carga pausado
                    headerStatusUploaded: "Subido", // Estado de carga completada
                    headerStatusUploading: "Subiendo", // Estado de carga en progreso
                    uploadSuccess: "Se cargó con exito.", // Mensaje de carga exitosa
                    uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.", // Mensaje de error al subir archivo
                    invalidFileExtension: "Error, la extensión del archivo no es válida.", // Mensaje de error por extensión no válida
                    invalidFiles: "Error, el archivo seleccionado no es válido.", // Mensaje de error por archivos no válidos
                    invalidMaxFileSize: "Error, el archivo excede el tamaño máximo permitido.", // Mensaje de error por tamaño máximo excedido
                    invalidMinFileSize: "Error, el archivo es más pequeño que el tamaño mínimo permitido.", // Mensaje de error por tamaño mínimo no alcanzado
                    remove: "Eliminar", // Botón para eliminar archivo
                    retry: "Reintentar", // Botón para reintentar la carga
                    select: "Seleccione o arrastre aquí el archivo a actualizar.", // Mensaje para seleccionar o arrastrar archivo
                    statusFailed: "Error, No se pudo subir el archivo. Intente de nuevo.", // Estado de carga fallida
                    statusUploaded: "Subido", // Estado de carga completada
                    statusUploading: "Subiendo", // Estado de carga en progreso
                    uploadSelectedFiles: "Subir Archivos Seleccionados" // Botón para subir archivos seleccionados
                },
                error: function(e){

                    if (e.XMLHttpRequest.responseText) {

                        let errorResponse = JSON.parse(e.XMLHttpRequest.responseText);

                        $.toast({
                            class: 'error',
                            position: 'bottom attached',
                            title: 'Error',
                            message: errorResponse.error,
                            newestOnTop: true
                        });
                    
                    } else {

                        $.toast({
                            class: 'error',
                            position: 'bottom attached',
                            title: 'Error',
                            message: 'Error desconocido al subir el archivo.',
                            newestOnTop: true
                        });
                        
                    }

                },
             
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);
            
            const upload = config.input.kendoUpload(finalConfig).data("kendoUpload");

            config.input.css('padding', 'unset');
		    config.input.parent().find('.k-button').addClass(config.button?.class || '');

            return upload;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};
