window.ERP = window.ERP || {};

window.ERP.Modal = {
    name: "ErpModal",
    init: function(config, fomanticConfig) {

        let configContent = fomanticConfig.content;
        
        try {

            if (fomanticConfig && typeof fomanticConfig.content === 'object') {
                fomanticConfig.content = this.build(configContent);
            }

            // Configuración por defecto para el ERP
            const ErpConfig = {
                content: 'content',
                title: 'titulo',
                closeIcon: true,
            };

            // Fusionar configuraciones
            const finalConfig = $.extend(true, {}, ErpConfig, fomanticConfig);

            // Inicializar modal de Fomantic UI
            let modalComponent = $.modal(finalConfig);

            // Inicializar las instancias de Kendo UI sobre el HTML generado

            if (configContent && typeof configContent === 'object') {

                window.ERP.ComponentsInstancia.render(configContent);

            }

            return modalComponent;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    },
    build: function(config) {
        
        return window.ERP.Components.render(config);
    }
};