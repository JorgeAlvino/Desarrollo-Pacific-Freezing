window.ERP = window.ERP || {};

window.ERP.Components = {
    render: function (config) {
        if (Array.isArray(config)) {
            return config.map(c => this.render(c)).join('');
        }

        const type = config.type || 'text';
        if (typeof this[type] === 'function') {
            return this[type](config);
        }
        return '';
    },

    _container: function (f) {
        let innerHtml = '';
        if (f.items) {
            innerHtml = this.render(f.items.map(i => ({ ...i, inForm: f.inForm })));
        } else if (f.content) {
            innerHtml = typeof f.content === 'object' 
                ? this.render(f.content) 
                : f.content;
        }
        return `<div id="${f.id || f.name || ''}" class="${f.class || ''}" style="${f.style || ''}">${innerHtml}</div>`;
    },

    // --- fomantic | semantic UI Components (HTML + Instance Logic) ---

    fields: function (f) {
        f.class = `fields ${f.class || ''}`;
        return this._container(f);
    },

    field: function (f) {
        f.class = `field ${f.wide ? f.wide + ' wide' : ''} ${f.class || ''}`;
        return this._container(f);
    },

    segments: function (f) {
        f.class = `ui segments ${f.class || ''}`;
        return this._container(f);
    },

    segment: function (f) {
        f.class = `ui segment ${f.class || ''}`;
        return this._container(f);
    },

    grid_fomantic: function (f) {
        f.class = `ui grid ${f.class || ''}`;
        return this._container(f);
    },
    row: function (f) {
        f.class = `row ${f.class || ''}`;
        return this._container(f);
    },
    column: function (f) {
        f.class = `column ${f.wide ? f.wide + ' wide' : ''} ${f.class || ''}`;
        return this._container(f);
    },
    divider: function(f){

        return `<div class="ui divider ${f.class || ''}" style="${f.style || ''}">${f.content || ''}</div>`;
        
    },
    template: function(f){

        return `${f.template || ''}`;

    },

    // --- Kendo UI Components (HTML + Instance Logic) ---

    listview: function (f) {
        return `<div id="${f.id || f.name}" class="${f.class || ''}" style="${f.style || ''}"></div>`;
    },
    form: function (f) {
        return `<form id="${f.id || f.name}" class="${f.class || ''}" style="${f.style || ''}"></form>`;
    },
    toolbar: function(f){
        return `<div id="${f.id || f.name}" class="${f.class || ''}" style="${f.style || ''}"></div>`;
    },
    upload: function (f) {
        return `<input type="file" id="${f.id || f.name}" name="${f.name}" ${f.required ? 'required' : ''}>`;
    },

    grid: function (f) {
        return `<div id="${f.id || f.name}" class="${f.class || ''}"></div>`;
    },

    datepicker: function (f) {
        return `<input id="${f.id || f.name}" name="${f.name}" style="width: 100%;" ${f.required ? 'required' : ''}>`;
    },

    dropdownlist: function (f) {
        return `<input id="${f.id || f.name}" name="${f.name}" style="width: 100%;" ${f.required ? 'required' : ''}>`;
    },

    textarea: function (f) {
        return `<textarea id="${f.id || f.name}" name="${f.name}" class="${f.class || ''}" ${f.required ? 'required' : ''}></textarea>`;
    }
};

const ComponentesRenderizados = {};

window.ERP.ComponentsInstancia = {
    render: function (config) {

        if (Array.isArray(config)) {
            config.forEach(c => this.render(c));
            return ComponentesRenderizados;
        }

        const type = config.type;
        if (!type) return;

        // Si tiene items, procesarlos recursivamente (para contenedores como field, segment, etc)
        if (config.items) {
            this.render(config.items);
        }
        
        // Verificar si el tipo existe en el mapa de Kendo
        const kendoMap = window.ERP.KendoInitMap[type];

        if (kendoMap) {
            
            const elementId = config.id || config.name;
            const $el = $(`#${elementId}`);
            
            // Obtener la configuración específica del componente (ej: config.upload, config.grid, etc.)
            const componentConfig = config[type] || {};

            if ($el.length > 0) {
                // Llamar al .init del componente ERP correspondiente (ErpGrid, ErpUpload, etc)
                // Fusionando el input detectado con cualquier config manual, y la configuración de Kendo
                const finalInitConfig = $.extend(true, { input: $el }, componentConfig.config || {});
                const finalKendoConfig = $.extend(true, {}, config, componentConfig.kendoConfig || {});

                ComponentesRenderizados[elementId] = kendoMap.fn.init(finalInitConfig, finalKendoConfig);

            } else {
                console.warn(`[ComponentsInstancia] No se encontró el elemento #${elementId} para inicializar ${type}`);
            }
        }

        return ComponentesRenderizados;
    }
};


window.ERP.KendoInitMap = {
    'upload':       { fn: window.ERP.Upload,       prop: 'upload' },
    'listview':     { fn: window.ERP.ListView,     prop: 'listview' },
    'toolbar':      { fn: window.ERP.ToolBar,      prop: 'toolbar' },
    'form':         { fn: window.ERP.Form,         prop: 'form' },

    'grid':         { fn: window.ERP.Grid,          prop: 'grid' },
    'datepicker':   { fn: window.ERP.DatePicker,    prop: 'datepicker' },
    'dropdownlist': { fn: window.ERP.DropDownList,  prop: 'dropdownlist' },
    'textarea':     { fn: window.ERP.TextArea,      prop: 'textarea' }
};