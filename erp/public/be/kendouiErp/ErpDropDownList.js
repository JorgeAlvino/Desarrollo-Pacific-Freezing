window.ERP = window.ERP || {};

window.ERP.DropDownList = {
    name: "ErpDropDownList",
    init: function(config, kendoConfig) {
        try {
            // 1. Validar input
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El input no existe en el DOM.`);
                return;
            }

            // Verificar si el componente ya ha sido inicializado
            if (config.input.data("kendoDropDownList")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            const ErpConfig = {
                dataSource: ErpDataSource.build(kendoConfig.dataSource),
                optionLabel: " - Seleccionar - ",
                // optionLabelTemplate: '<div class="ui mini basic '+ config.optionLabelTemplate?.color+' label fluid center aligned"> - Seleccionar - </div>',
                optionLabelTemplate: '<span class="ui text '+ config.optionLabelTemplate?.color + '"> - Seleccionar - </span>',
                noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>'
            };
            

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            return config.input.kendoDropDownList(finalConfig).data("kendoDropDownList");

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};



