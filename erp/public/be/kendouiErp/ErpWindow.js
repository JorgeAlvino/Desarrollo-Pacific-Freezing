window.ERP = window.ERP || {};

window.ERP.Window = {
    name: "ErpWindow",
    init: function(config, kendoConfig) {

        let configContent = kendoConfig.content.template;

        try {
            // 1. Validar input
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El contenedor no existe en el DOM.`);
                return;
            }

            // Verificar si el componente ya ha sido inicializado
            if (config.input.data("kendoWindow")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            if (kendoConfig && typeof kendoConfig.content.template === 'object') {
                kendoConfig.content.template = this.build(configContent);
            }

            const ErpConfig = {
                //width: 300,
                title: "Ventana",
                visible: true,
                actions: [ "Minimize", "Pin", "Close"],
                content: {
                    template: 'Agregar Template al Window'
                },
                //modal: true,
                position: {
                    top: 0,
                    right: '50%',
                    
                },
                activate: function(){

                    if (configContent && typeof configContent === 'object') {

                        window.ERP.ComponentsInstancia.render(configContent);
        
                    }

                }
                //appendTo: "#ContenedorPrincipalProduccionProgramacion",
                //resizable: true
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            let windowComponent = config.input.kendoWindow(finalConfig).data("kendoWindow");

            return windowComponent;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    },
    build: function(config) {
        
        return window.ERP.Components.render(config);
    }
};
