window.ERP = window.ERP || {};

window.ERP.Dialog = {
    name: "ErpDialog",
    init: function(config, kendoConfig) {

        let configContent = kendoConfig.content;

        try {

            if (config.id && $(`#${config.id}`).data("kendoDialog")) {
                //console.warn(`[${this.name} - ${config.id}] El componente ya está inicializado. `);
                $(`#${config.id}`).data("kendoDialog").destroy();
            }

            let dialog;

            var $dialogElement = $(config.id ? `<div id="${config.id}" />` : `<div />`).appendTo("body");

            if (kendoConfig && typeof kendoConfig.content === 'object') {
                kendoConfig.content = this.build(configContent);
            }

            const ErpConfig = {
                animation: {
                    close: {
                        effects: "fade:out",
                        duration: 500
                    }
                },
                close: function(e){

                    // e.preventDefault(); 

                    // var wrapper = this.wrapper;
                    // //var overlay = wrapper.prev(".k-overlay"); // El fondo oscuro de Kendo

                    // // Animamos la salida del diálogo con Fomantic (ej: 'scale out')
                    // wrapper.transition({
                    //     animation: 'scale out',
                    //     duration: 300,
                    //     onComplete: function() {
                    //         // Cuando Fomantic termina, destruimos Kendo para limpiar la memoria
                    //         dialog.destroy();
                    //         //$dialogElement.remove();
                    //         //overlay.remove();
                    //     }
                    // });

                }
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            dialog = $dialogElement.kendoDialog(finalConfig).data("kendoDialog");

            kendo.ui.progress($dialogElement, true);

            setTimeout(function() {

                if (configContent && typeof configContent === 'object') {

                    let componente = window.ERP.ComponentsInstancia.render(configContent);

                    dialog.erp = componente;

                }

                if(config.ajax){

                    try{
    
                        $.ajax({
                            method: config.ajax.method,
                            url: config.ajax.url,
                            data: config.ajax.data
                        }).done(function(jsn){
        
                            config.ajax?.done(jsn);
    
                            kendo.ui.progress($dialogElement, false);

                            dialog.datos = jsn.datos;
        
                        });
    
                    } catch (err) {
                        console.error(`[ErpDialog] Error de ejecución de Ajax:`, err);
                    }
    
                }else{

                    kendo.ui.progress($dialogElement, false);

                }

            }, 50);

            dialog.configContent = configContent;

            return dialog;

        } catch (err) {
            console.error(`[ErpDialog] Error de inicialización:`, err);
        }
    },
    build: function(config) {
        
        return window.ERP.Components.render(config);
    }
};
