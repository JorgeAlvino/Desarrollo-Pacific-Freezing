var ErpToolBar = {
    build: function(config) {
        if (!config) return null;

        // Si el usuario pasa un array, lo tratamos como los ítems
        if (Array.isArray(config)) {
            return { items: config };
        }

        // Si es un objeto, lo devolvemos tal cual (ya trae items, resizable, etc.)
        return config;
    },

    render: function(gridElement, toolbarConfig) {
        const toolbarElement = gridElement.find(".k-grid-toolbar");
        
        if (toolbarElement.length > 0 && toolbarConfig && toolbarConfig.items) {
            toolbarElement.empty();

            const ErpConfig = {};

            // Combinamos opciones por defecto del ERP con las del usuario
            const finalToolbarConfig = $.extend(true, ErpConfig, toolbarConfig);

            return toolbarElement.kendoToolBar(finalToolbarConfig).data("kendoToolBar");
        }
    }
};