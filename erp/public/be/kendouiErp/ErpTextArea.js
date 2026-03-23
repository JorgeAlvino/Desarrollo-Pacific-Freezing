window.ERP = window.ERP || {};

window.ERP.TextArea = {
    name: "ErpTextArea",
    init: function(config, kendoConfig) {
        try {
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El input no existe en el DOM.`);
                return;
            }

            if (config.input.data("kendoTextArea")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            const ErpConfig = {
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            return config.input.kendoTextArea(finalConfig).data("kendoTextArea");

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};
