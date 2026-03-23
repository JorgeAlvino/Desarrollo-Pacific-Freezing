<div style="width: 100%; background: white; height: 100%; ">
	<div class="ui top attached tabular menu" id="menuTotal">
		<a class="item teal" data-tab="Registros"><i class="file alternate icon"></i> Registros</a>
		<a class="item right violet disabled" data-tab="Dudas"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="Registros" style="height: calc(100% - 46px);">
        
        <div class="ui stackable menu segment raised grid mobile only" style="margin-top: 0;">
            <a class="browse item" id="btn_submenu_registros">
                <b> Panel Registros &nbsp;&nbsp; <i class="bars icon"></i> </b>
            </a>
            
            <div class="ui popup bottom left transition hidden grid mobile only" id="popup_submenu_registros" style="max-width: 100%">
                <div class="ui fluid stackable menu" id="submenu_registros" style="margin: 0;">
                    <a class="item teal" data-tab="Contribuyente">Contribuyente&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="Retenedor">Retenedor&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="PercepcionVentaInterna">Percepcion Venta Interna&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="Percepcion">Percepcion&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="SSCO">SSCO&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                </div>
            </div>
        </div>
        <div class="ui fluid stackable menu grid tablet computer only" id="submenu_registros" style="margin: 0;">
            <a class="item teal" data-tab="Contribuyente">Contribuyente&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="Retenedor">Retenedor&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="PercepcionVentaInterna">Percepcion Venta Interna&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="Percepcion">Percepcion&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="SSCO">SSCO&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
        </div>
		<br>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Contribuyente" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Buen Contribuyente
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoContribuyente" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Retenedor" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente Retenedor
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoRetenedor" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="PercepcionVentaInterna" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente Percepción Venta Interna
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoPercepcionVentaInterna" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Percepcion" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente de Percepción
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoPercepcion" class=""></div>
		</div>
        <div class="ui basic bottom attached tab fluid segment" data-tab="SSCO" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Relación de sujetos sin capacidad operativa
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoSSCO" class=""></div>
		</div>
		
	</div>
	<div class="ui bottom attached tab segment" data-tab="Dudas" style="height: calc(100% - 15%);">
        <h1>Dudas</h1>
    </div>
</div>

<div class="ui modal" id="modalRegistro" style="max-height: 100%;">
	<div class="header">
		---
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		---
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="save icon"></i>
			Guardar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div><!---->

<script src="/be/kendouiErp/ErpDataSource.js"></script>
<script src="/be/kendouiErp/ErpGrid.js"></script>
<script src="/be/kendouiErp/ErpModal.js"></script>
<script src="/be/kendouiErp/ErpToolBar.js"></script>
<script src="/be/kendouiErp/ErpModal.js"></script>
<script src="/be/kendouiErp/ErpUpload.js"></script>
<script src="/be/kendouiErp/ErpComponents.js"></script>


<script defer type="text/javascript" charset="utf-8">

var startPage = function() {
    
    $('#menuTotal .item').tab({
        cache: true,
        onFirstLoad: function(tabPath, parameterArray, historyEvent){
            switch (tabPath) {
                case 'Registros':
                    $('#btn_submenu_registros').popup({
                        context: '#popup_submenu_registros',
                        position: 'bottom left',
                        hoverable  : true
                    });
                    $('#submenu_registros .item').tab({
                        onFirstLoad: function(tabPath, parameterArray, historyEvent){
                            let table = tabPath;
                            
                            switch(tabPath){
                                case 'Contribuyente':

                                    var ListadoContribuyente = ERP.Grid.init(
                                        {
                                            input: $("#ListadoContribuyente"),
                                        },
                                        {
                                            height: '100%',
                                            dataSource: {
                                                transport: {
                                                    read: {
                                                        url: '/documentos/wsg/procesos-padrones-sunat/listado-datos'
                                                    },
                                                    parameterMap: function(options){
                                                        let params = JSON.stringify($.makeArray(options));
                                                        
                                                        options = {};
                                                        options.params = params;
                                                        options.table = 'Contribuyente';
                                                        
                                                        return options;
                                                    }
                                                },
                                                serverFiltering: true,
                                                serverPaging: true,
                                                serverSorting: true,
                                                pageSize: 50,
                                                schema: {
                                                    model: {
                                                        id: 'pad_sunt_cont_id',
                                                        fields: {
                                                            pad_sunt_cont_id: { type: 'number' },
                                                            pad_sunt_cont_ruc: { type: 'string' },
                                                            pad_sunt_cont_nombre: { type: 'string' },
                                                            pad_sunt_cont_fecha_inicio: { type: 'date' },
                                                            pad_sunt_cont_resolucion: { type: 'string' }
                                                            
                                                        }
                                                    }
                                                }
                                            },
                                            columns: [
                                                {
                                                    field: "pad_sunt_cont_ruc", title: 'Ruc', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_cont_nombre", title: 'Razón Social', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Razón Social</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_cont_fecha_inicio", title: 'A Partir Del', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_cont_resolucion", title: 'Resolución', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Resolución</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                }
                                            ],
                                            toolbar: {
                                                overflow: {
                                                    mode: "none",
                                                },
                                                items: [
                                                    { type: 'button', text: ' Subir Archivo .Txt', attributes: { class: 'ui small teal button' }, icon: "upload", click: function(){ ModalSubirArchivo(tabPath) } },
                                                    { type: 'spacer' },
                                                    { type: 'button', text: ' Descargar Listado', attributes: { class: 'ui small green button' }, icon: 'file-excel', click: function(){ ListadoContribuyente.saveAsExcel() } }
                                                ]
                                            }
                                        }
                                    )

                                    break;
                                case 'Retenedor':

                                    var ListadoRetenedor = ERP.Grid.init(
                                        {
                                            input: $("#ListadoRetenedor"),
                                        },
                                        {
                                            height: '100%',
                                            dataSource: {
                                                transport: {
                                                    read: {
                                                        url: '/documentos/wsg/procesos-padrones-sunat/listado-datos'
                                                    },
                                                    parameterMap: function(options){
                                                        let params = JSON.stringify($.makeArray(options));
                                                        
                                                        options = {};
                                                        options.params = params;
                                                        options.table = 'Retenedor';
                                                        
                                                        return options;
                                                    }
                                                },
                                                serverFiltering: true,
                                                serverPaging: true,
                                                serverSorting: true,
                                                pageSize: 50,
                                                schema: {
                                                    model: {
                                                        id: 'pad_sunt_ret_id',
                                                        fields: {
                                                            pad_sunt_ret_id: { type: 'number' },
                                                            pad_sunt_ret_ruc: { type: 'string' },
                                                            pad_sunt_ret_nombre: { type: 'string' },
                                                            pad_sunt_ret_fecha_inicio: { type: 'date' },
                                                            pad_sunt_ret_resolucion: { type: 'string' }
                                                            
                                                        }
                                                    }
                                                }
                                            },
                                            columns: [
                                                {
                                                    field: "pad_sunt_ret_ruc", title: 'Ruc', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ret_nombre", title: 'Razón Social', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Razón Social</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ret_fecha_inicio", title: 'A Partir Del', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_ret_resolucion", title: 'Resolución', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Resolución</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                }
                                            ],
                                            toolbar: {
                                                overflow: {
                                                    mode: "none",
                                                },
                                                items: [
                                                    { type: 'button', text: ' Subir Archivo .Txt', size: 'large', attributes: { class: 'ui small teal button' }, icon: "upload", click: function(){ ModalSubirArchivo(tabPath) } },
                                                    { type: 'spacer' },
                                                    { type: 'button', text: ' Descargar Listado', size: 'large', attributes: { class: 'ui small green button' }, icon: 'file-excel', click: function(){ ListadoRetenedor.saveAsExcel() } }
                                                ]
                                            }
                                        }
                                    )
                                  
                                    break;
                                case 'PercepcionVentaInterna':

                                    var ListadoPercepcionVentaInterna = ERP.Grid.init(
                                        {
                                            input: $("#ListadoPercepcionVentaInterna"),
                                        },
                                        {
                                            height: '100%',
                                            dataSource: {
                                                transport: {
                                                    read: {
                                                        url: '/documentos/wsg/procesos-padrones-sunat/listado-datos'
                                                    },
                                                    parameterMap: function(options){
                                                        let params = JSON.stringify($.makeArray(options));
                                                        
                                                        options = {};
                                                        options.params = params;
                                                        options.table = 'PercepcionVentaInterna';
                                                        
                                                        return options;
                                                    }
                                                },
                                                serverFiltering: true,
                                                serverPaging: true,
                                                serverSorting: true,
                                                pageSize: 50,
                                                schema: {
                                                    model: {
                                                        id: 'pad_sunt_pvi_id',
                                                        fields: {
                                                            pad_sunt_pvi_id: { type: 'number' },
                                                            pad_sunt_pvi_ruc: { type: 'string' },
                                                            pad_sunt_pvi_nombre: { type: 'string' },
                                                            pad_sunt_pvi_fecha_inicio: { type: 'date' },
                                                            pad_sunt_pvi_resolucion: { type: 'string' }
                                                            
                                                        }
                                                    }
                                                }
                                            },
                                            columns: [
                                                {
                                                    field: "pad_sunt_pvi_ruc", title: 'Ruc', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_pvi_nombre", title: 'Razón Social', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Razón Social</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_pvi_fecha_inicio", title: 'A Partir Del', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_pvi_resolucion", title: 'Resolución', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Resolución</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                }
                                            ],
                                            toolbar: {
                                                overflow: {
                                                    mode: "none",
                                                },
                                                items: [
                                                    { type: 'button', text: ' Subir Archivo .Txt', size: 'large', attributes: { class: 'ui small teal button' }, icon: "upload", click: function(){ ModalSubirArchivo(tabPath) } },
                                                    { type: 'spacer' },
                                                    { type: 'button', text: ' Descargar Listado', size: 'large', attributes: { class: 'ui small green button' }, icon: 'file-excel', click: function(){ ListadoPercepcionVentaInterna.saveAsExcel() } }
                                                ]
                                            }
                                        }
                                    )

                                    break;
                                case 'Percepcion':

                                    var ListadoPercepcion = ERP.Grid.init(
                                        {
                                            input: $("#ListadoPercepcion"),
                                        },
                                        {
                                            height: '100%',
                                            dataSource: {
                                                transport: {
                                                    read: {
                                                        url: '/documentos/wsg/procesos-padrones-sunat/listado-datos'
                                                    },
                                                    parameterMap: function(options){
                                                        let params = JSON.stringify($.makeArray(options));
                                                        
                                                        options = {};
                                                        options.params = params;
                                                        options.table = 'Percepcion';
                                                        
                                                        return options;
                                                    }
                                                },
                                                serverFiltering: true,
                                                serverPaging: true,
                                                serverSorting: true,
                                                pageSize: 50,
                                                schema: {
                                                    model: {
                                                        id: 'pad_sunt_per_id',
                                                        fields: {
                                                            pad_sunt_per_id: { type: 'number' },
                                                            pad_sunt_per_ruc: { type: 'string' },
                                                            pad_sunt_per_nombre: { type: 'string' },
                                                            pad_sunt_per_fecha_inicio: { type: 'date' },
                                                            pad_sunt_per_resolucion: { type: 'string' }
                                                            
                                                        }
                                                    }
                                                }
                                            },
                                            columns: [
                                                {
                                                    field: "pad_sunt_per_ruc", title: 'Ruc', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_per_nombre", title: 'Razón Social', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Razón Social</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_per_fecha_inicio", title: 'A Partir Del', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_per_resolucion", title: 'Resolución', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Resolución</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                }
                                            ],
                                            toolbar: {
                                                overflow: {
                                                    mode: "none",
                                                },
                                                items: [
                                                    { type: 'button', text: ' Subir Archivo .Txt', size: 'large', attributes: { class: 'ui small teal button' }, icon: "upload", click: function(){ ModalSubirArchivo(tabPath) } },
                                                    { type: 'spacer' },
                                                    { type: 'button', text: ' Descargar Listado', size: 'large', attributes: { class: 'ui small green button' }, icon: 'file-excel', click: function(){ ListadoPercepcion.saveAsExcel() } }
                                                ]
                                            }
                                        }
                                    )

                                    break;
                                case 'SSCO':

                                    var ListadoSSCO = ERP.Grid.init(
                                        {
                                            input: $("#ListadoSSCO"),
                                        },
                                        {
                                            height: '100%',
                                            dataSource: {
                                                transport: {
                                                    read: {
                                                        url: '/documentos/wsg/procesos-padrones-sunat/listado-datos'
                                                    },
                                                    parameterMap: function(options){
                                                        let params = JSON.stringify($.makeArray(options));
                                                        
                                                        options = {};
                                                        options.params = params;
                                                        options.table = 'SSCO';
                                                        
                                                        return options;
                                                    }
                                                },
                                                serverFiltering: true,
                                                serverPaging: true,
                                                serverSorting: true,
                                                pageSize: 50,
                                                schema: {
                                                    model: {
                                                        id: 'pad_sunt_ssco_id',
                                                        fields: {
                                                            pad_sunt_ssco_id: { type: 'number' },
                                                            pad_sunt_ssco_ruc: { type: 'string' },
                                                            pad_sunt_ssco_razon_social: { type: 'string' },
                                                            pad_sunt_ssco_domicilio_fiscal: { type: 'string' },
                                                            pad_sunt_ssco_resolucion_SSCO: { type: 'string' },
                                                            pad_sunt_ssco_fecha_emision: { type: 'date' },
                                                            pad_sunt_ssco_fecha_firme: { type: 'date' },
                                                            pad_sunt_ssco_identidad_representante: { type: 'string' },
                                                            pad_sunt_ssco_nombres_representante: { type: 'string' },
                                                            pad_sunt_ssco_fecha_publicacion: { type: 'date' },
                                                        }
                                                    }
                                                }
                                            },
                                            columns: [
                                                {
                                                    field: "pad_sunt_ssco_ruc", title: 'Ruc', width: 150, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">RUC</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_razon_social", title: 'Razón Social', width: 250, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Razón Social</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_domicilio_fiscal", title: 'Domicilio Fiscal', width: 350, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Domicilio Fiscal</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_resolucion_SSCO", title: 'Resolución', width: 250, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Resolución</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_fecha_emision", title: 'Fecha Emisión', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Fecha Emisión</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_ssco_fecha_firme", title: 'Fecha Firme', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Fecha Firme</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                                {
                                                    field: "pad_sunt_ssco_identidad_representante", title: 'Identidad Representante', width: 250, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Identidad Representante</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_nombres_representante", title: 'Nombres Representante', width: 250, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Nombres Representate</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true
                                                },
                                                {
                                                    field: "pad_sunt_ssco_fecha_publicacion", title: 'Fecha Publicación', width: 200, attributes:{ style: "text-align: center;" },
                                                    headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid grey basic top attached label" style="height: 100%;">Fecha Publicación</div>',
                                                    hidden: false, sortable: false, filterable: true, columnMenu: true, format: "{0:dd/MM/yyyy}"
                                                },
                                            ],
                                            toolbar: {
                                                overflow: {
                                                    mode: "none",
                                                },
                                                items: [
                                                    { type: 'button', text: ' Subir Archivo .Txt', size: 'large', attributes: { class: 'ui small teal button' }, icon: "upload", click: function(){ ModalSubirArchivo(tabPath) } },
                                                    { type: 'spacer' },
                                                    { type: 'button', text: ' Descargar Listado', size: 'large', attributes: { class: 'ui small green button' }, icon: 'file-excel', click: function(){ ListadoSSCO.saveAsExcel() } }
                                                ]
                                            }
                                        }
                                    )

                                    break;
                            }
                        }
                    });
                    break;
            }
        }
    });
}

function ModalSubirArchivo(type){

    var modalSubirArchivo = ERP.Modal.init(
        {

        },
        {
            blurring: true,
            closable: false,
            title: 'Subir Archivo .TXT para ' + type,
            content: {
                type: 'upload',
                id: 'uploadFileArchivo',
                name: 'uploadFileArchivo',
                upload: {
                    config: {
                        button:{
                            class: 'ui looping pulsating transition button teal'
                        }
                    },
                    kendoConfig:{
                        async: {
                            saveUrl: '/documentos/wsg/procesos-padrones-sunat/registro-datos',
                            removeUrl: '/documentos/wsg/procesos-padrones-sunat/eliminar-datos',
                            autoUpload: false
                        },
                        success: function(e){

                            $.toast({
                                class: 'success',
                                message: e.response.success,
                                displayTime: 5000,
                                showProgress: 'bottom',
                                classProgress: 'black'
                            });

                            this.removeAllFiles();

                            $("#Listado" + type).data("kendoGrid").dataSource.read();

                            modalSubirArchivo.modal('hide');

                            $('body').dimmer('hide');

                        },
                        upload: function(e, status = true){

                            e.data = {
                                table: 'File',
                                datos: JSON.stringify({ pad_sunt_file_type: type })
                            };

                            modalSubirArchivo.dimmer({
                                displayLoader: true,
                                loaderVariation: 'slow orange medium elastic',
                                loaderText: 'Cargando archivo, un momento...',
                                variation: 'inverted',
                                closable: false
                            }).dimmer('show');

                        },
                        multiple: false,
                        validation: {
                            allowedExtensions: ['.txt'],
                        },
                        localization: {
                            select: 'Subir Archivo .TXT',
                            dropFilesHere: 'Seleccione ó Arrastre un archivo .TXT'
                        }
                    }
                }
            },
            actions: [{
                text: 'Cerrar',
                class: 'grey'
            }]
        }
    ).modal('show');

}
    
</script>