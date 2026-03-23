window.ERP = window.ERP || {};

window.ERP.Form = { 
    name: "ErpForm",
    init: function(config, kendoConfig) {
        try {

            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El contenedor no existe en el DOM.`);
                return;
            }

            const ErpConfig = {
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            let form =  config.input.kendoForm(finalConfig).data("kendoForm");

            return form;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};