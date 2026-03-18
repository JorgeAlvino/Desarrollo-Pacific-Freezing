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
                layout: "viewport",
                grid: { cols: 2, gutter: 20 },
                orientation: "vertical"
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            return config.input.kendoForm(finalConfig).data("kendoForm");

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    },
    build: function(config) {
        // Crea un contenedor temporal para el formulario
        const $formContainer = $('<div class="erp-form-container"></div>');
        // Inicializa el componente Kendo Form
        this.init({ input: $formContainer }, config);
        return $formContainer;
    }
};