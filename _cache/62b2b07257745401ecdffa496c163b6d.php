<div style="width: 100%; background: white; height: 100%; padding: 15px;" id="ContenedorPrincipalVentasProgramacion">

	<h5 class="ui header">
        <i class="save icon"></i>
        <div class="content">
            Registro Orden de Pago
            <div class="sub header">Modulo Pagos</div>
        </div>
    </h5>
    <form class="ui form" id="campos">
    <div class="ui three stackable cards">
        <div class="card raised">
            <div class="content">
                <a onclick="addCuentaDebito();"><i class="right floated link plus icon"></i></a>
                <div class="header">Cuenta de débito <span class="ui red text">*</span></div>
                <div class="meta">Se puede filtrar por N° de Cuenta</div>
                <div class="description">
                    <input id="dropdownlistCuentaDebito" name="cuenta_debito" class="ui vertically fitted segment">
                </div>
            </div>
        </div>
        <div class="card raised">
            <div class="content">
                <div class="description">
                  
                        <div class="two fields">
                            <div class="field required">
                                <input id="dropdownlistLocalidad" class="ui mini vertically fitted segment" name="localidad" style="margin: unset;">
                            </div>
                             <div class="field required">
                                <input id="dropdownlistTipoMoneda" class="ui mini vertically fitted segment" name="tipo_moneda" style="margin: unset;">
                            </div>
                        </div>
                         <div class="field required">
                                <input id="dropdownlistPeriodoIso" class="ui mini vertically fitted segment" name="semana_orden" style="margin: unset;">
                            </div>
                        <div class="two fields">
                            <div class="field required">
                                <input id="dropdownlistTipoPago" class="ui mini vertically fitted segment" name="tipo_pago" style="margin: unset;">
                            </div>
                            <div class="field required">
                                <input id="dropdownlistFormaPago" class="ui mini vertically fitted segment" name="forma_pago" style="margin: unset;">
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
        <div class="card raised">
            <div class="content">
                <div class="description">
                   
                        <div class="two fields">
                            <div class="field">
                                <input id="dropdownlistTipoProceso" class="ui mini vertically fitted segment" name="tipo_proceso" style="margin: unset;">
                            </div>
                            <div class="field">
                                <input type="text" id="datepickerFechaProceso" placeholder="Fecha Proceso" name="fecha_proceso" style="height: 32px;">
                            </div>
                        </div>
                        <div class="two fields">
                            <div class="field">
                                <input id="dropdownlistHoraProceso" class="ui mini vertically fitted segment" name="hora_proceso" style="margin: unset;">
                            </div>
                            
                        </div>
                        <div class="field">
                            <textarea id="textareaComentario" name="comentario" style="top: 0;"> </textarea>
                        </div>
                    
                </div>
            </div>
        </div>
    </div>
    </form>

    <div class="ui segment raised" style="height: calc(100% - 300px);">
        <div id="ListadoDetalle"></div>
    </div>

</div>



<script src="/be/kendouiErp/ErpDataSource.js"></script>
<script src="/be/kendouiErp/ErpLoader.js"></script>
<script src="/be/kendouiErp/ErpDropDownList.js"></script>
<script src="/be/kendouiErp/ErpDatePicker.js"></script>
<script src="/be/kendouiErp/ErpTextArea.js"></script>
<script src="/be/kendouiErp/ErpGrid.js"></script>
<script src="/be/kendouiErp/ErpToolBar.js"></script>

<script defer type="text/javascript" charset="utf-8">

    var cuentaDebito = ErpDropDownList.init(
        {
            input: $("#dropdownlistCuentaDebito"),
        },
        {
            autoBind: false,
            label: false,
            dataTextField: 'ddc_numero_cuenta',
            dataValueField: 'ddc_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'DestinatarioCuenta';
                        options.joins =  JSON.stringify({ localidad: true, empresa: true, entidad_financiera: true, tipo_moneda: true, tipo_cuenta: true });
                        
                        return options;
                    }
                },
                serverFiltering: true,
                filter: { field: "ddc_emp_id", operator: "eq", value: '<?= $idEmpresaEntornoTrabajo ?>' },
                schema: {
                    model: {
                        id: 'ddc_id',
                        fields: {
                            ddc_numero_cuenta: { type: 'string' },
                            tcu_nombre: { type: 'string' },
                        }
                    }
                }
            },
            height: 400,
            template: function(dataItem){

                let template = '<div class="ui items"><div class="item"><a class="ui tiny image"><img src="'+ dataItem.efi_url_imagen +'"></a><div class="content"><div class="header">'+ dataItem.efi_nombre_comercial +'</div><div class="description"><p>' + dataItem.tcu_nombre +' - '+ dataItem.tim_codigo +' / '+ dataItem.loc_abreviatura +'<p></p>N° Cuenta: '+dataItem.ddc_numero_cuenta+'</p>'+ (dataItem.ddc_codigo_cuenta_interbancaria ? '<p>CCI: '+ dataItem.ddc_codigo_cuenta_interbancaria +'</p>' : '') +'<p></div><div class="extra">'+ (dataItem.ddc_observacion ? '<i class="green eye icon"></i>'+ dataItem.ddc_observacion : '')+'</div></div></div></div>';

                return template;

            },
            valueTemplate: function(dataItem){

                    let valueTemplate = '<div class="ui mini items"><div class="item"><a class="ui tiny image"><img src="'+ dataItem.efi_url_imagen +'"></a><div class="content"><div class="header">'+ dataItem.efi_nombre_comercial +'</div><div class="description"><p>' + dataItem.tcu_nombre +' - '+ dataItem.tim_codigo +' / '+ dataItem.loc_abreviatura +'<p></p>N° Cuenta: '+dataItem.ddc_numero_cuenta+'</p>'+ (dataItem.ddc_codigo_cuenta_interbancaria ? '<p>CCI: '+ dataItem.ddc_codigo_cuenta_interbancaria +'</p>' : '') +'<p></div><div class="extra">'+ (dataItem.ddc_observacion ? '<i class="green eye icon"></i>'+ dataItem.ddc_observacion : '')+'</div></div></div></div>';

                return valueTemplate;

            },
            select: function(e){

                TipoProceso.enable(false);
                TipoProceso.select(-1);
                TipoProceso.dataSource._filter = [];

                FechaProceso.enable(false);
                FechaProceso.value(null);

                HoraProceso.enable(false);
                HoraProceso.select(-1);

                if(e.dataItem.ddc_id == ''){

                    return;

                }

                if(e.dataItem.tim_id && !TipoMoneda.dataSource.get(e.dataItem.tim_id) ){

                    TipoMoneda.dataSource.read().then(function(){

                        TipoMoneda.value(e.dataItem.tim_id);

                    });

                }

                TipoMoneda.value(e.dataItem.tim_id);

                if(e.dataItem.efi_id == 2){ //bcp

                    TipoProceso.dataSource._filter.filters = [{ field: "tip_id", operator: "eq", value: 3 }];

                    TipoProceso.dataSource.read().then(function(){

                            TipoProceso.value(3);

                    });

                    TipoProceso.enable(true);
                    FechaProceso.enable(true);
                    FechaProceso.value(new Date());

                    return;

                }

                if(e.dataItem.efi_id == 5){ // bbva

                    TipoProceso.dataSource.filter([]);
                    TipoProceso.enable(true);

                    return;
                }
                
            },
            filter: 'contains',
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    ErpDropDownList.init(
        {
            input: $("#dropdownlistLocalidad"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: true,
            label: {
                content: 'Localidad'
            },
            dataTextField: 'loc_nombre',
            dataValueField: 'loc_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'EmpresaOrganizacion';
                        options.joins = JSON.stringify({ localidad: true });
                        
                        return options;
                    }
                },
                serverFiltering: true,
                filter: [
                    { field: "emo_emp_id", operator: "eq", value: '<?= $idEmpresaEntornoTrabajo ?>' },
                    { field: "emo_estado", operator: "eq", value: 1 }
                ],
                schema: {
                    model: {
                        id: 'loc_id',
                        fields: {
                            loc_id: { type: 'number' },
                            loc_nombre: { type: 'string' },
                        }
                    }
                }
            },
            height: 400,
            value: '<?= $idLocalidadEntornoTrabajo ?>',
            filter: 'contains',
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    ErpDropDownList.init(
        {
            input: $("#dropdownlistPeriodoIso"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Semana Orden'
            },
            dataTextField: 'pdi_numero',
            dataValueField: 'pdi_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'PeriodoIso';
                        
                        return options;
                    }
                },
                serverFiltering: true,
                filter: [
                    { field: "pdi_id", operator: "gte", value: '<?= $rsPeriodoSemana['pdi_id'] ?>'},
                ],
                schema: {
                    model: {
                        id: 'pdi_id',
                        fields: {
                            pdi_id: { type: 'number' }
                        }
                    }
                }
            },
            height: 400,
            template: 'Semana #= pdi_numero # ( #= kendo.toString(kendo.parseDate(pdi_fecha_inicio), "dd/MM/yyyy") # - #= kendo.toString(kendo.parseDate(pdi_fecha_fin), "dd/MM/yyyy") #)',
            valueTemplate: 'Semana #= pdi_numero # ( #= kendo.toString(kendo.parseDate(pdi_fecha_inicio), "dd/MM/yyyy") # - #= kendo.toString(kendo.parseDate(pdi_fecha_fin), "dd/MM/yyyy") #)',
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    ErpDropDownList.init(
        {
            input: $("#dropdownlistTipoPago"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Tipo Pago'
            },
            dataTextField: 'ptp_nombre',
            dataValueField: 'ptp_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'TipoPago';
                        
                        return options;
                    }
                },
                serverFiltering: true,
                filter: { field: "ptp_estado", operator: "eq", value: '1' },
                schema: {
                    model: {
                        id: 'ptp_id',
                        fields: {
                            ptp_id: { type: 'number' },
                            ptp_nombre: { type: 'string' },
                        }
                    }
                }
            },
            height: 400,
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    ErpDropDownList.init(
        {
            input: $("#dropdownlistFormaPago"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Forma Pago'
            },
            dataTextField: 'pfp_nombre',
            dataValueField: 'pfp_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'FormaPago';
                        
                        return options;
                    }
                },
                serverFiltering: false,
                filter: { field: "pfp_ptp_id", operator: "eq", value: '2' },
                schema: {
                    model: {
                        id: 'pfp_id',
                        fields: {
                            pfp_id: { type: 'number' },
                            pfp_nombre: { type: 'string' },
                        }
                    }
                }
            },
            height: 400,
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    var TipoMoneda = ErpDropDownList.init(
        {
            input: $("#dropdownlistTipoMoneda"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Tipo Moneda'
            },
            dataTextField: 'tim_descripcion',
            dataValueField: 'tim_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'TipoMoneda';
                        
                        return options;
                    }
                },
                schema: {
                    model: {
                        id: 'tim_id',
                        fields: {
                            tim_id: { type: 'number' },
                            tim_descripcion: { type: 'string' },
                        }
                    }
                }
            },
            height: 400,
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    var TipoProceso = ErpDropDownList.init(
        {
            input: $("#dropdownlistTipoProceso"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Tipo Proceso'
            },
            dataTextField: 'tip_nombre',
            dataValueField: 'tip_id',
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'TipoProceso';
                        
                        return options;
                    }
                },
                serverFiltering: true,
                schema: {
                    model: {
                        id: 'tip_id',
                        fields: {
                            tip_id: { type: 'number' },
                            tip_nombre: { type: 'string' },
                        }
                    }
                }
            },
            select: function(e){

                FechaProceso.enable(false);
                HoraProceso.enable(false);

                if(e.dataItem.tip_id == 1){

                    return;

                }

                if(e.dataItem.tip_id == 2){ 

                    HoraProceso.enable(true);

                    return;

                }

                 if(e.dataItem.tip_id == 3){

                    FechaProceso.enable(true);

                    return;

                }

            },
            enable: false,
            height: 400,
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    var FechaProceso = ErpDatePicker.init(
        {
            input: $("#datepickerFechaProceso"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            label: {
                content: 'Fecha Proceso'
            },
            enable: false,
            componentType: 'modern',
            fillMode: 'outline',
            format: '{0:dd/MM/yyyy}',
            dateInput: false,
            autoFill: true
        }
    );

    var HoraProceso = ErpDropDownList.init(
        {
            input: $("#dropdownlistHoraProceso"),
            optionLabelTemplate: {
                color: 'teal'
            }
        },
        {
            autoBind: false,
            label: {
                content: 'Hora Proceso'
            },
            dataTextField: 'text',
            dataValueField: 'id',
            dataSource: {
                data: [
                    { id: "B", text: 'B / 11:00 a.m.'},
                    { id: "C", text: 'C / 03:00 P.m.'},
                    { id: "D", text: 'D / 07:00 P.m.'}

                ]
            },
            enable: false,
            height: 400,
            filter: false,
            fillMode: 'flat',
            rounded: 'large'
        }
    );

    ErpTextArea.init(
        {
            input: $("#textareaComentario")
        },
        {
            placeholder: 'Comentario (opcional)',
            rows: 2,
            fillMode: 'outline',
            resize: "auto"
        }
    );

    var ListadoDetalle = ErpGrid.init(
        {
            input: $("#ListadoDetalle")
        },
        {
            dataSource: {
                transport: {
                    read: {
                        url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                    },
                    parameterMap: function(options){
                        let params = JSON.stringify($.makeArray(options));
                        
                        options = {};
                        options.params = params;
                        options.table = 'ProgramacionDetalle';
                        options.joins = JSON.stringify({
                            forma_pago: true, 
                            tipo_pago: true, 
                            tipo_moneda:true, 
                            documento_orden_pago:true, 
                            empresa_area: true,
                            localidad: true,
                            documento: true, 
                            tipo_documento: true, 
                            periodo_semana: true,
                            documento_remitente_cuenta: true,
                            remitente_cuenta: true,
                            entidad_financiera: true,
                            tipo_cuenta: true,
                            documento_cuota: true,
                            periodo_semana_cuota: true,
                            documento_remitente_cuenta_cuota: true,
                            remitente_cuenta_cuota: true,
                            entidad_financiera_cuota: true,
                            tipo_cuenta_cuota: true
                        });
                        
                        return options;
                    }
                },
                serverFiltering: true,
                serverPaging: true,
                serverSorting: true,
                pageSize: 50,
                filter: [
                    { field: "pgd_id", operator: "eq", value: 0 }
                ],
                schema: {
                    model: {
                        id: 'pgd_id',
                        fields: {
                            pgd_id: { type: 'number' },
                            tdo_nombre: { type: 'string' },
                             dcu_fecha_vencimiento: { type: 'date' },
                        }
                    }
                }
            },
            height: '100%',
            columns: [
                {
                    field: "pgd_id", title: 'Tool', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;"}, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Tool</div>', 
                    template: '<div class="ui labels"><a class="ui label teal icon"><i class="eye icon"></i></a><a class="ui label red icon" onclick="removerSeleccion(#= pgd_id #);"><i class="trash icon"></i></a></div>',
                    hidden: false, sortable: false, filterable: true, columnMenu: true
                },
                {
                    field: "tdo_nombre", title: 'Tipo Doc.', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Tipo Doc.</div>',
                    hidden: false, sortable: false, filterable: true, columnMenu: true
                },
                // {
                //     field: "", title: 'O. Pago', width: 150, attributes:{ style: "text-align: center;" },
                //     headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">O. Pago</div>',
                //     hidden: false, sortable: false, filterable: true, columnMenu: true
                // },
                {
                    field: "dcu_fecha_vencimiento", title: 'Vencimiento', width: 200, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Vencimiento</div>',
                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: '{0:dd/MM/yyyy}'
                },
                {
                    field: "pdi_numero", title: 'Semana', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Semana</div>',
                    template: function(dataItem){
                        return dataItem.pdi_numero_c || dataItem.pdi_numero || '---';
                    },
                    hidden: false, sortable: false, filterable: false, columnMenu: true
                },
                {
                    field: "dcu_rte_nombre", title: 'Nombre Remitente', width: 200, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Nombre Remitente</div>',
                    template: function(dataItem){
                        let nombre = dataItem.dcu_rte_nombre || "---";

                        return nombre.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                    },
                    hidden: false, sortable: false, filterable: true, columnMenu: true
                },
                {
                    field: "dcu_rte_numero", title: 'RUC/DNI', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC/DNI</div>',
                    hidden: false, sortable: false, filterable: false, columnMenu: true
                },
                {
                    field: "dcu_serie", title: 'Serie', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Serie</div>',
                    hidden: false, sortable: false, filterable: false, columnMenu: true
                },
                {
                    field: "dcu_numero", title: 'Número', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Número</div>',
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "dcc_numero", title: 'Cuota', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Cuota</div>',
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "ptp_nombre", title: 'T.P.', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">T.P.</div>',
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "pfp_nombre", title: 'F.P.', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">F.P.</div>',
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "op_importe", title: 'Importe', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Importe</div>',
                    template: function(dataItem){
                        let importe = dataItem.op_importe ? dataItem.tim_simbolo + ' ' + kendo.toString(dataItem.op_importe, "c", dataItem.tim_simbolo) : '---';

                        return importe;
                    },
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "efi_abreviacion", title: 'Banco', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Banco</div>',
                    template: function(dataItem){
                        return dataItem.efi_abreviacion_c || dataItem.efi_abreviacion || '---';
                    },
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "tcu_abreviatura", title: 'T.C.', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">T.C.</div>',
                    template: function(dataItem){
                        return dataItem.tcu_abreviatura_c || dataItem.tcu_abreviatura || '---';
                    },
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "ema_area", title: 'Área', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Área</div>',
                    template: function(dataItem){
                        let area = dataItem.ema_area || "---";

                        return area.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                    },
                    hidden: false, sortable: false, filterable: false
                },
                {
                    field: "loc_nombre", title: 'Localidad', width: 150, attributes:{ style: "text-align: center;" },
                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Localidad</div>',
                    template: function(dataItem){
                        let localidad = dataItem.loc_nombre || "---";

                        return localidad.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                    },
                    hidden: false, sortable: false, filterable: false
                }
            ],
            columnMenu: false,
            filterable: false,
            pageable: false,
            toolbar: {
                overflow: {
                    mode: "none",
                },
                items: [
                    { type: 'button', text: ' Agregar Pago', attributes: { class: 'ui mini inverted green button' }, badge: {text:<?= $disponibles ?>, themeColor: 'tertiary', max: 50}, icon: "plus", click: function(){ modalAgregarPago(); } },
                    { type: 'spacer' },
                    {
                        template: '<span class="ui text blue aligned center">TIPO CUENTA: CC(CUENTA CORRIENTE) / CA(CUENTA AHORROS) / <br> CM(CUENTA MAESTRA) / CR(CUENTA RECAUDADORA)</span>'
                    },
                    { type: 'spacer' },
                    { type: 'button', text: ' Registrar Orden de Pago', attributes: { class: 'ui mini blue button' }, icon: 'save', click: function(){ registroOrdenPago(); } }
                ]
            }
        }
    );


    var validator = $("#campos").kendoValidator({
        //errorTemplate: "<span></span>", 
        errorTemplate: function(input){

            $.toast({ 
                message: input.field + ' ' + input.message,
                class: 'error', 
                showIcon: 'exclamation', 
                showProgress: 'bottom',
                classProgress: 'white',
                transition: {
                    showMethod   : 'zoom',
                    showDuration : 500,
                    hideMethod   : 'fade',
                    hideDuration : 500
                }
            });

            return "";

        },
        rules: {
            requiredERP: function(input) {
                
                if(input.is("[name='comentario']")){ 

                    return true; // El campo comentario es opcional

                }
                
                return $.trim(input.val()) !== "";
                
            }
        },
        messages: {
            requiredERP: "Obligatorio"
        }
    }).data("kendoValidator");

    function modalAgregarPago(){

       let ModalAgregarPago = $.modal({
            title: 'Listado de Pagos Pendientes',
            content: '<div id="listadoOrdenesPago"></div>',
            class: 'fullscreen',
            classContent: 'scrolling',
            autofocus: false,
            closable: false,
            closeIcon: true,
            onShow: function(){

                $(this).css('max-height', '100%');
				$(this).find('.content').css('max-height', 'calc(90vh - 10rem)');
				$(this).find('.content.scrolling').css('height', 'calc(90vh - 10rem)');
				$(this).find('.content').css('max-width', 'unset');

                ErpGrid.init(
                    {
                        input: $("#listadoOrdenesPago")
                    },
                    {
                        dataSource: {
                            transport: {
                                read: {
                                    url: '/programacion/wsg/procesos-registro-orden-pago/listado-datos'
                                },
                                parameterMap: function(options){
                                    let params = JSON.stringify($.makeArray(options));
                                    
                                    options = {};
                                    options.params = params;
                                    options.table = 'ProgramacionDetalle';
                                    options.joins = JSON.stringify({
                                        forma_pago: true, 
                                        tipo_pago: true, 
                                        tipo_moneda:true, 
                                        documento_orden_pago:true, 
                                        empresa_area: true,
                                        localidad: true,
                                        documento: true, 
                                        tipo_documento: true, 
                                        periodo_semana: true,
                                        documento_remitente_cuenta: true,
                                        remitente_cuenta: true,
                                        entidad_financiera: true,
                                        tipo_cuenta: true,
                                        documento_cuota: true,
                                        periodo_semana_cuota: true,
                                        documento_remitente_cuenta_cuota: true,
                                        remitente_cuenta_cuota: true,
                                        entidad_financiera_cuota: true,
                                        tipo_cuenta_cuota: true
                                    });
                                    
                                    return options;
                                }
                            },
                            serverFiltering: true,
                            serverPaging: true,
                            serverSorting: true,
                            pageSize: 50,
                            filter: [
                                { field: "pgd_eliminado", operator: "eq", value: 0 },
                                { field: "pgd_situacion", operator: "eq", value: 1 },
                                { field: "pgd_emp_id", operator: "eq", value: <?= $idEmpresaEntornoTrabajo ?> },
                                { field: "pgd_loc_id", operator: "eq", value: <?= $idLocalidadEntornoTrabajo ?> },
                                {
                                    logic: 'or',
                                    filters: [
                                        { field: "pgd_estado", operator: "eq", value: 0},
                                        { field: "pgd_estado", operator: "eq", value: 3},

                                    ]
                                }
                            ],
                            schema: {
                                model: {
                                    id: 'pgd_id',
                                    fields: {
                                        pgd_id: { type: 'number' },
                                        tdo_nombre: { type: 'string' },
                                        dcu_fecha_vencimiento: { type: 'date' },
                                    }
                                }
                            }
                        },
                        height: '100%',
                        columnMenu: false,
                        filterable: false,
                        columns: [
                            {
                                field: "", width: 75, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;"></div>',
                                hidden: false, sortable: false, filterable: true, columnMenu: true, selectable: true
                            },
                            {
                                field: "tdo_nombre", title: 'Tipo Doc.', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Tipo Doc.</div>',
                                hidden: false, sortable: false, filterable: true, columnMenu: true
                            },
                            // {
                            //     field: "", title: 'O. Pago', width: 150, attributes:{ style: "text-align: center;" },
                            //     headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">O. Pago</div>',
                            //     hidden: false, sortable: false, filterable: true, columnMenu: true
                            // },
                            {
                                field: "dcu_fecha_vencimiento", title: 'Vencimiento', width: 200, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Vencimiento</div>',
                                hidden: false, sortable: false, filterable: true, columnMenu: true, format: '{0:dd/MM/yyyy}'
                            },
                            {
                                field: "pdi_numero", title: 'Semana', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Semana</div>',
                                template: function(dataItem){
                                    return dataItem.pdi_numero_c || dataItem.pdi_numero || '---';
                                },
                                hidden: false, sortable: false, filterable: false, columnMenu: true
                            },
                            {
                                field: "dcu_rte_nombre", title: 'Nombre Remitente', width: 200, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Nombre Remitente</div>',
                                template: function(dataItem){
                                    let nombre = dataItem.dcu_rte_nombre || "---";

                                    return nombre.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                                },
                                hidden: false, sortable: false, filterable: true, columnMenu: true
                            },
                            {
                                field: "dcu_rte_numero", title: 'RUC/DNI', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC/DNI</div>',
                                hidden: false, sortable: false, filterable: false, columnMenu: true
                            },
                            {
                                field: "dcu_serie", title: 'Serie', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Serie</div>',
                                hidden: false, sortable: false, filterable: false, columnMenu: true
                            },
                            {
                                field: "dcu_numero", title: 'Número', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Número</div>',
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "dcc_numero", title: 'Cuota', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Cuota</div>',
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "ptp_nombre", title: 'T.P.', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">T.P.</div>',
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "pfp_nombre", title: 'F.P.', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">F.P.</div>',
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "op_importe", title: 'Importe', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Importe</div>',
                                template: function(dataItem){
                                    let importe = dataItem.op_importe ? dataItem.tim_simbolo + ' ' + kendo.toString(dataItem.op_importe, "c", dataItem.tim_simbolo) : '---';

                                    return importe;
                                },
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "efi_abreviacion", title: 'Banco', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Banco</div>',
                                template: function(dataItem){
                                    let icono = '<i class="pen link icon" onclick="editBanco('+dataItem.dcu_id+')"></i>';

                                    return (dataItem.efi_abreviacion_c || dataItem.efi_abreviacion || '---') + '  ' + icono;
                                },
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "tcu_abreviatura", title: 'T.C.', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">T.C.</div>',
                                template: function(dataItem){
                                    return dataItem.tcu_abreviatura_c || dataItem.tcu_abreviatura || '---';
                                },
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "ema_area", title: 'Área', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Área</div>',
                                template: function(dataItem){
                                    let area = dataItem.ema_area || "---";

                                    return area.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                                },
                                hidden: false, sortable: false, filterable: false
                            },
                            {
                                field: "loc_nombre", title: 'Localidad', width: 150, attributes:{ style: "text-align: center;" },
                                headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Localidad</div>',
                                template: function(dataItem){
                                    let localidad = dataItem.loc_nombre || "---";

                                    return localidad.toLowerCase().replace(/(^|\s)\S/g, l => l.toUpperCase());
                                },
                                hidden: false, sortable: false, filterable: false
                            }
                        ],
                        toolbar: {
                            size: 'small',
                            overflow: {
                                mode: "none",
                            },
                            items: [
                                {
                                    type: 'button', text: ' Agregar', attributes: { class: 'ui mini basic green button' }, icon: "plus", 
                                    click: function(){

                                        let idsSeleccionados = ListadoDetalle.dataSource.data().map(item => item.pgd_id);

                                        let ids = [...$("#listadoOrdenesPago").data('kendoGrid').selectedKeyNames(),  ...idsSeleccionados];

                                        if(ids.length > 0){

                                            ListadoDetalle.dataSource.filter({
                                                logic: "or",
                                                filters: ids.map(id => ({
                                                    field: "pgd_id",
                                                    operator: "eq",
                                                    value: id
                                                }))
                                            });

                                            ModalAgregarPago.modal('hide');

                                        }

                                    } 
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    template: '<span class="ui red text">Al presionar "Agregar" se asignará los seleccionados al listado de registro</span>'
                                }
                            ]
                        },
                        dataBound: function(e){

                            var dataView = this.dataSource.view();

                            let ids = ListadoDetalle.dataSource.data().map(item => item.pgd_id);

                            $.each(dataView, function(index, element){

                                let row = $("#listadoOrdenesPago tbody").find("tr[data-uid=" + element.uid + "]");

                                if(ids.includes(element.pgd_id)
                                ){

                                    row.find('.k-checkbox').remove();
                                    row.addClass("k-state-disabled");

                                }

                                if(!element.efi_abreviacion_c && !element.efi_abreviacion){

                                    row.find('.k-checkbox').remove();
                                    row.addClass("k-state-disabled");

                                }

                                if(element.dcu_bloqueo == 1){

                                    row.find('.k-checkbox').remove();
                                    row.find('td').first().html('<i class="material-icons">lock_outline</i>');

                                }

                            });
                            
                        },
                        pageable: {
                            responsive: false
                        }
                    }
                );

            }
        }).modal('show');

        ModalAgregarPago.css('max-height', '100%');
		ModalAgregarPago.find('.content').css('max-height', 'calc(90vh - 10rem)');
		ModalAgregarPago.find('.content').css('max-width', 'unset');

    }

    function editBanco(idDocumento){

        MainDialog({
                tipo: 'prompt',
                titulo: 'Editar banco asignado',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMediumDos',
                contenido: {
                    url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-editar-banco-asignado/',
                    datos: {
                        idDocumento: idDocumento
                    },
                    frmAjx: {
                        idFrm: '#OP_frmEditarBancoAsignado',
                        success: function(data) {

                            $("#listadoOrdenesPago").data('kendoGrid').dataSource.read();

                        }
                    },
                    success: function() {
                        UpdateMDL();
                    }
                },
                botones: {
                    aceptar: {
                        idAceptar: '#BP_btnDialogPromptMediumDosActualizar',
                        visible: false,
                    },
                    cancelar: {
                        idCancelar: '#BP_btnDialogPromptMediumDosCancelar',
                        click: function() {
                            
                        }
                    }
                }
            });


    }

    function addCuentaDebito(){

        MainDialog({
            tipo: 'prompt',
            titulo: 'Agregar cuenta de débito bancaria',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/programacion/wsg/procesos-registro-orden-pago/contenido-agregar-cuenta-bancaria/',
                data: {idEmpresa: <?= $idEmpresaEntornoTrabajo ?> },
                frmAjx: {
                    idFrm: '#OP_frmAgregarCuentaBancaria',
                    success: function(data) {
                        
                    }
                },
                success: function() {
                    UpdateMDL();
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    visible: true
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar'
                }
            }
        });

    }

    function removerSeleccion(id){
        
        let dataSource = ListadoDetalle.dataSource;

        let item = dataSource.get(id);

        dataSource.remove(item);
    }

    function registroOrdenPago(){

        if (validator.validate()) {

            let pagos = ListadoDetalle.dataSource.data();

            if(pagos.length == 0){

                $.toast({ 
                    message: 'Asignar al menos un pago', 
                    class: 'error', 
                    showIcon: 'exclamation',
                    transition: {
                        showMethod   : 'zoom',
                        showDuration : 500,
                        hideMethod   : 'fade',
                        hideDuration : 500
                    }
                });

                return;

            }            

            let formValues = $("#campos").serializeArray(); 

            let debito = cuentaDebito.dataItem();

            formValues.push({ name: 'entidad_financiera', value: debito.efi_id });

            let idsSeleccionados = pagos.map(item => item.pgd_id);

            formValues.push({ name: 'pagos', value: idsSeleccionados });

            let loading = $("body").dimmer({
                closable: false,
                displayLoader: true,
                loaderVariation: 'slow blue medium elastic',
                loaderText: 'Cargando...'
            }).dimmer('show');

            $.ajax({
                method: 'post',
                url: '/programacion/wsg/procesos-registro-orden-pago/guardar-orden-pago',
                data: { datos : JSON.stringify(formValues)}
            }).done(function(response){

                loading.dimmer('hide');

                if (response.status == 1) {

                    console.log(response);
                    
                }

                if (response.status == 2) {
					location.href = '/#programacion/listado-ordenes-pago';
				}

            });

        }

    }

    var startPage = function() { 

     

    }   

</script>     