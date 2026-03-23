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

            kendo.ui.progress(modalComponent, true);

            // Inicializar las instancias de Kendo UI sobre el HTML generado

            setTimeout(function() {

                if (configContent && typeof configContent === 'object') {

                    let componente = window.ERP.ComponentsInstancia.render(configContent);

                    modalComponent.erp = componente;

                }

                if(config.ajax){

                    try{
    
                        $.ajax({
                            method: config.ajax.method,
                            url: config.ajax.url,
                            data: config.ajax.data
                        }).done(function(jsn){
        
                            config.ajax?.done(jsn);
    
                            kendo.ui.progress(modalComponent, false);

                            modalComponent.datos = jsn.datos;
        
                        });
    
                    } catch (err) {
                        console.error(`[ErpDialog] Error de ejecución de Ajax:`, err);
                    }
    
                }else{

                    kendo.ui.progress(modalComponent, false);

                }

            }, 50);

            modalComponent.configContent = configContent;

            return modalComponent;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    },
    build: function(config) {
        
        return window.ERP.Components.render(config);
    }
};