window.ERP = window.ERP || {};

window.ERP.ListView = {
    name: "ErpListView",
    init: function(config, kendoConfig) {
        try {
            // 1. Validar input
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El contenedor no existe en el DOM.`);
                return;
            }

            // Verificar si el componente ya ha sido inicializado
            if (config.input.data("kendoListView")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);

                // config.input.data("kendoListView").destroy();
                return;
            }

            const ErpConfig = {
                dataSource: ErpDataSource.build(kendoConfig.dataSource),
                template: 'Agregar Template al View'
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            let listview =  config.input.kendoListView(finalConfig).data("kendoListView");

            config.input.find('.k-listview-content').css('height', '100%');

            return listview;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};
