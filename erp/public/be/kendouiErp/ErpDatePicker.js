window.ERP = window.ERP || {};

window.ERP.DatePicker = {
    name: "ErpDatePicker",
    init: function(config, kendoConfig) {
        try {
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El input no existe en el DOM.`);
                return;
            }

            if (config.input.data("kendoDatePicker")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            const ErpConfig = {
                culture: 'es-ES'
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            return config.input.kendoDatePicker(finalConfig).data("kendoDatePicker");

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};
