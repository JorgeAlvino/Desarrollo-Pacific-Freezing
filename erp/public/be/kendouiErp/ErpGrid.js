window.ERP = window.ERP || {};

window.ERP.Grid = {
    name: "ErpGrid",
    init: function(config, kendoConfig) {
        try {

            kendo.culture("es-PE");
            // 1. Validar input
            if (!config.input || config.input.length === 0) {
                console.error(`[${this.name}] El input no existe en el DOM.`);
                return;
            }

            // Verificar si el componente ya ha sido inicializado
            if (config.input.data("kendoGrid")) {
                console.warn(`[${this.name}] El componente ya está inicializado.`);
                return;
            }

            const toolbarConfig = ERP.ToolBar.build(kendoConfig.toolbar);

            const ErpConfig = {
                dataSource: ErpDataSource.build(kendoConfig.dataSource),
                toolbar: toolbarConfig ? [" "] : null,
                columnMenu: {
                    autoSize: true,
                    componentType: 'modern',
                    adaptiveMode: 'auto',
                    messages: {
                        apply: 'Aplicar', // Mensaje para aplicar cambios
                        autoSizeColumn: 'Ajustar automaticamente esta Columna', // Mensaje para ajustar automáticamente una columna
                        autoSizeAllColumns: 'Ajustar automaticamente todas las columnas', // Mensaje para ajustar automáticamente todas las columnas
                        buttonTitle: '{0} Editar la configuración de la columna', // Título del botón para editar configuración
                        clear:  'Limpiar', // Mensaje para limpiar configuración
                        clearAllFilters: 'Borrar todos los filtros', // Mensaje para borrar todos los filtros
                        column: 'Columna', // Mensaje para columna
                        columns: 'Columnas', // Mensaje para columnas
                        columnVisibility: 'Visibilidad de columna', // Mensaje para visibilidad de columna
                        filter: 'Filtro', // Mensaje para filtro
                        lock: 'Bloquear Columna', // Mensaje para bloquear columna
                        moveNext: 'Sigue adelante', // Mensaje para mover siguiente
                        movePrev: 'Mover anterior', // Mensaje para mover anterior
                        groupColumn: 'Agrupar Columna', // Mensaje para agrupar columna
                        ungroupColumn: 'Desagrupar columna', // Mensaje para desagrupar columna
                        reset: 'Limpiar', // Mensaje para restablecer configuración
                        sortAscending: 'Ordenar de forma ascendente', // Mensaje para ordenar ascendente
                        sortDescending: 'Ordenar de forma descendente', // Mensaje para ordenar descendente
                        setColumnPosition: 'Establecer posición de columna', // Mensaje para establecer posición de columna
                        settings: 'Configuración de columna', // Mensaje para configuración de columna
                        stick: 'Pegar Columna', // Mensaje para pegar columna
                        unstick: 'Despegar columna', // Mensaje para despegar columna
                        unlock: 'Desbloquear columna', // Mensaje para desbloquear columna
                    }
                },
                size: 'medium', // Tamaño del grid
                pageable: {
                    alwaysVisible: true, // Siempre visible
                    adaptiveMode: 'none', // Modo adaptable
                    buttonCount: 10, // Número de botones
                    info: true, // Mostrar información
                    input:  false, // Habilitar entrada de página
                    messages: {
                        display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
                        empty: '<div class="ui basic red label">No se encontraron registros</div>',
                        page: 'Página', // Mensaje de página
                        of: 'de {0}', // Mensaje de "de"
                        itemsPerPage: 'Items por página', // Mensaje de elementos por página
                        first: 'Ir a la primera página', // Mensaje para ir a la primera página
                        last: 'Ir a la última página', // Mensaje para ir a la última página
                        next: 'Ir a la página siguiente', // Mensaje para ir a la página siguiente
                        previous: 'Ir a la página anterior', // Mensaje para ir a la página anterior
                        refresh: 'Refrescar', // Mensaje para refrescar
                        morePages: 'Más Páginas' // Mensaje para más páginas
                    },
                    numeric: false,
                    pageSizes: false, // Mostrar opciones de tamaño de página
                    position: 'bottom', // Posición de paginación
                    previousNext: false,
                    refresh: true,
                    responsive:true // Habilitar diseño responsivo
                },
                filterable: {
                    extra: true, // Mostrar filtros adicionales
                    messages: {
                        and: 'y', // Mensaje para "y"
                        buttonTitle: '{0} Configuración de la columna de filtro', // Título del botón de filtro
                        clear: 'Limpiar', // Mensaje para limpiar filtro
                        filter: 'Filtro', // Mensaje para aplicar filtro
                        info: 'Mostrar elementos con valor que:', // Información del filtro
                        title: 'Mostrar elementos con valor que:', // Título del filtro
                        isFalse: 'Es falso', // Mensaje para falso
                        isTrue: 'Es verdadero', // Mensaje para verdadero
                        or: 'o', // Mensaje para "o"
                        search: 'Buscar', // Mensaje para buscar
                        selectValue: '-Seleccionar Valor-', // Mensaje para seleccionar valor
                        selectedItemsFormat: '{0} Items Seleccionados', // Formato de elementos seleccionados
                        operator: 'Operador', // Mensaje para operador
                        additionalOperator: 'Operador adicional', // Mensaje para operador adicional
                        value: 'Valor', // Mensaje para valor
                        additionalValue: 'Valor Adicional', // Mensaje para valor adicional
                        logic: 'Lógico', // Mensaje para lógica
                        checkAll: 'Seleccionar Todo' // Mensaje para seleccionar todo
                    },
                    mode: 'menu', // Modo de filtro
                    operators: {
                        string: {
                            eq: 'Es igual a', // Operador "igual a" para cadenas
                            neq: 'No es igual a', // Operador "no igual a" para cadenas
                            isnull: 'Es null', // Operador "es null" para cadenas
                            isnotnull: 'No es null', // Operador "no es null" para cadenas
                            isempty: 'Está vacío', // Operador "está vacío" para cadenas
                            isnotempty: 'No está vacío', // Operador "no está vacío" para cadenas
                            isnullorempty: 'No tiene valor', // Operador "no tiene valor" para cadenas
                            isnotnullorempty:  'Tiene valor', // Operador "tiene valor" para cadenas
                            startswith: 'Comienza con', // Operador "comienza con" para cadenas
                            doesnotstartwith: 'No empieza con', // Operador "no empieza con" para cadenas
                            contains: 'Contiene', // Operador "contiene" para cadenas
                            doesnotcontain: 'No contiene', // Operador "no contiene" para cadenas
                            endswith: 'Termina con', // Operador "termina con" para cadenas
                            doesnotendwith: 'No termina con' // Operador "no termina con" para cadenas
                        },
                        number: {
                            eq: 'Es igual a', // Operador "igual a" para números
                            neq:  'No es igual a', // Operador "no igual a" para números
                            isnull: 'Es null', // Operador "es null" para números
                            isnotnull: 'No es null', // Operador "no es null" para números
                            gte: 'Es mayor o igual a', // Operador "mayor o igual a" para números
                            gt: 'Es mayor que', // Operador "mayor que" para números
                            lte: 'Es menor o igual a', // Operador "menor o igual a" para números
                            lt: 'Es menor que' // Operador "menor que" para números
                        },
                        date: {
                            eq: 'Es igual a', // Operador "igual a" para fechas
                            neq: 'No es igual a', // Operador "no igual a" para fechas
                            isnull: 'Es null', // Operador "es null" para fechas
                            isnotnull: 'No es null', // Operador "no es null" para fechas
                            gte: 'Es posterior o igual a', // Operador "posterior o igual a" para fechas
                            gt: 'Es después', // Operador "después" para fechas
                            lte: 'Es anterior o igual a', // Operador "anterior o igual a" para fechas
                            lt: 'Es antes' // Operador "antes" para fechas
                        },
                        enums: {
                            eq: 'Es igual a', // Operador "igual a" para enumeraciones
                            neq: 'No es igual a', // Operador "no igual a" para enumeraciones
                            isnull: 'Es null', // Operador "es null" para enumeraciones
                            isnotnull: 'No es null' // Operador "no es null" para enumeraciones
                        }
                    }
                },
                messages: {
                    commands: {
                        cancel:  'Cancelar', // Comando para cancelar
                        canceledit: 'Cancelar Edición', // Comando para cancelar edición
                        create: 'Crear', // Comando para crear
                        destroy: 'Destruir', // Comando para destruir
                        edit:  'Editar', // Comando para editar
                        excel: 'Excel', // Comando para exportar a Excel
                        save: 'Guardar', // Comando para guardar
                        search: 'Buscar', // Comando para buscar
                        update: 'Actualizar' // Comando para actualizar
                    },
                    noRecords: 'Sin Registros', // Mensaje cuando no hay registros
                    expandCollapseColumnHeader: '', // Encabezado para expandir/colapsar columna
                    filterCellTitle: 'Celda de filtro', // Título de celda de filtro
                    groupingHeaderLabel: 'Encabezado de agrupación de cuadrícula', // Etiqueta de encabezado de agrupación
                    toolbarLabel:  'barra de herramientas de cuadrícula' // Etiqueta de barra de herramientas
                },
                scrollable: {
                    endless : true
                },
                sortable: {
                    mode: 'multiple'
                }
            };

            const finalConfig = $.extend(true, {}, ErpConfig, kendoConfig);

            const grid = config.input.kendoGrid(finalConfig).data("kendoGrid");

            config.input.find('table').css('min-width', '100%');
    		config.input.find('.k-toolbar-item').css('width', '100%');

            if (toolbarConfig) {
                ERP.ToolBar.render(config.input, toolbarConfig);
            }

            return grid;

        } catch (err) {
            console.error(`[${this.name}] Error de inicialización:`, err);
        }
    }
};



