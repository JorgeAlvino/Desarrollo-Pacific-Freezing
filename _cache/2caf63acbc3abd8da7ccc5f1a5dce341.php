<div style="width: 100%; background: white; height: 100%;" id="ContenedorPrincipalPlanilla">

	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral"  style="margin: 0;">
		<div class="item header active"><i class="laptop icon"></i> Modulo Planilla | RR.HH.</div>
		<a class="item teal" data-tab="Inicio"><i class="home icon"></i> Inicio</a>
	
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Inicio" style="width: 100%; height: calc(100% - 53.84px);">
	
		<h2 class="ui header">
			<i class="home icon"></i>
			<div class="content">
				Listado de Planilla
				<div class="sub header">Detalles del listado</div>
			</div>
		</h2>

		<div id="ListadoInicio" class=""></div>
		
	</div>

</div>

<script type="text/javascript" charset="utf-8">
    	
var startPage = function() {

    kendo.culture("es-PE");

    // <?php if ($idUser != 1) { ?>
    
    // 	$('#ContenedorPrincipalVentas').dimmer({
    // 		displayLoader: true,
    // 		closable: false,
    // 		loaderVariation: 'slow orange medium elastic',
    // 		loaderText: 'En Cambios...'
    // 	}).dimmer('show');
    
    // <?php } ?>
    
    $("#menuGeneral .item").tab({
        ignoreFirstLoad: true,
        onFirstLoad: function(tabPath, parameterArray, historyEvent){
            
            switch(tabPath){
                case 'Inicio':

                    kendoGridNuevo({
                        input: $("#Listado" + tabPath),
                        grid: {
                            height: "calc(100% - 53.84px)",
                            dataSource: {
                                transport: {
                                    read: {
                                        url: '/asistencia/wsg/procesos-planilla/listado-datos',
                                    },
                                    parameterMap: function(options){
                                        let params = JSON.stringify($.makeArray(options));
                                        
                                        options = {};
                                        options.params = params;
                                        options.table = 'PlanillaReporte';
                                        
                                        return options;
                                    }
                                },
                                serverFiltering: true,
                                filter: { field: "pla_rpo__edo_id", operator: "neq", value: 7},
                                schema: {
                                    model: {
                                        id: 'pla_rpo_id',
                                        fields: {
                                            pla_rpo_fecha_inicio: { type: 'date', editable: false },
                                            pla_rpo_fecha_final: { type: 'date', editable: false },
                                        }
                                    }
                                }
                            },
                            toolbar: [
                                {
                                    template: '<a class="ui teal icon label" onclick="ModalReporte();"><i class="plus icon"></i> Nuevo Reporte</a>' +
                                              '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel icon"></i> Excel Listado</a>'
                                }
                            ],
                            columns: [
                                {
                                    title: "Listado Archivos",
                                    headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Archivos</div>',
                                    headerAttributes: { style: "background: white; text-align: center; color: blue;"},
                                    columns: [
                                        {
                                            field: "pla_rpo_fecha_inicio", title: 'Fecha Inicial', width: 150, attributes:{ style: "text-align: center;" },
                                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Inicial</div>',
                                            hidden: false, sortable: false, filterable: true, format: "{0:d}"
                                        },
                                        {
                                            field: "pla_rpo_fecha_final", title: 'Fecha Final', width: 150, attributes:{ style: "text-align: center;" },
                                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Fecha Final</div>',
                                            hidden: false, sortable: false, filterable: true, format: "{0:d}"
                                        },
                                        {
                                            field: "pla_rpo_nombre", title: 'Nombre Excel', width: 150, attributes:{ style: "text-align: center;" },
                                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Nombre Excel</div>',
                                            hidden: false, sortable: false, filterable: true
                                        },
                                        {
                                            field: "", title: 'Descargar Excel', width: 150, attributes:{ style: "text-align: center;" },
                                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid green basic top attached label" style="height: 100%;">Descargar Excel</div>',
                                            template: '<a class="ui green icon label" onclick="DescargarExcel(#= pla_rpo_id #);"><i class="file excel icon"></i> </a>',
                                            hidden: false, sortable: false, filterable: false
                                        },
                                    ]
                                    
                                }
                            ],
                            dataBound: function (e) {
                                UpdateMDL();
                                
                                $('.label.icon').popup();
                                
                            },
                            scrollable: {
                                endless :true
                            },
                            columnMenu: {
                                autoSize: true,
                                componentType: 'modern',
                                adaptiveMode: 'auto',
                                filterable: true
                            },
                            pageable: {
                                refresh: true,
                                previousNext: false,
                                numeric: false,
                                messages: {
                                    display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
                                    empty: '<div class="ui basic red label">No se encontraron registros</div>'	
                                }
                            },
                            sortable: {
                                mode: 'multiple'
                            }
                        }
                    });

                    break;
            }
        }
    });
    
}

function listadoEstados(element){

    element.kendoDropDownList({
        dataSource: {
            transport: {
                read: {
                    dataType: "jsonp",
                    url: "/ventas/wsg/procesos-venta/listado-datos",
                },
                parameterMap: function(options){
                    let params = JSON.stringify($.makeArray(options));
                    
                    options = {};
                    //options.params = params;
                    options.table = 'EstadoModulo';
                    options.modulo = 70; // Modulo Ventas ws_modulo
                    
                    return options;
                }
            },
            schema: {
                data: 'data',
                total: 'count',
                model: {
                    id: 'edo_mod_id',
                    fields: {
                        edo_nombre: { type: 'string', editable: false }
                    }
                }
            }
        },
        dataTextField: "edo_nombre",
        dataValueField: "edo_id",
        optionLabel: "-- Seleccione --",
        optionLabelTemplate: "-- Seleccione --",
        filter: "contains",
        height: 400
    });
}

function DescargarExcel(id){

    console.log(id);

    $.fileDownload('/asistencia/wsg/procesos-planilla/descargar-excel',{
        data:{id: id},
        httpMethod: 'POST'
    });
}

//----------------------- Funciones Puerto -----------------------//
	
function ModalReporte(id){

    let modalReporte = modalRegistro({
        modal: {
            id: 'modalReporte',
            title: {
                icon: 'file excel',
                content: 'Registro Reporte'
            },
            blurring: true,
            closable: true,
            classContent: 'scrolling',
            content: [
                {
                    type: 'form',
                    id: 'formRegistroReporte',
                    fields: [
                        {
                            type: 'hidden',
                            name: 'pla_rpo_id',
                            validation: {
                                optional: true,
                                rules: [
                                    { type: 'integer' }
                                ]
                            }
                        },
                        {
                            type: 'fields',
                            count: 'two',
                            fields: [
                                {
                                    type: 'date',
                                    name: 'pla_rpo_fecha_inicio',
                                    id: 'dateFechaInicio',
                                    label: 'Fecha - Inicio',
                                    date: {
                                        label: {
                                            content: 'Fecha - Inicio'
                                        },
                                        componentType: 'modern',
                                        fillMode: 'outline',
                                        format: 'dd/MM/yyyy',
                                        dateInput: true,
                                        autoFill: true
                                    },
                                    validation: {
                                        rules: [
                                            { type: 'empty' },
                                            {
                                                type: 'regExp',
                                                value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
                                                prompt: 'Formato inválido (DD/MM/YYYY)'
                                            }
                                        ]
                                    }
                                },
                                {
                                    type: 'date',
                                    name: 'pla_rpo_fecha_final',
                                    id: 'dateFechaFinal',
                                    label: 'Fecha - Final',
                                    date: {
                                        label: {
                                            content: 'Fecha - Final'
                                        },
                                        componentType: 'modern',
                                        fillMode: 'outline',
                                        format: 'dd/MM/yyyy',
                                        dateInput: true,
                                        autoFill: true
                                    },
                                    validation: {
                                        rules: [
                                            { type: 'empty' },
                                            {
                                                type: 'regExp',
                                                value: /^(0?[1-9]|[12][0-9]|3[01])\/(0?[1-9]|1[0-2])\/\d{4}$/,
                                                prompt: 'Formato inválido (DD/MM/YYYY)'
                                            }
                                        ]
                                    }
                                },
                            ]
                        }
                    ],
                    formValidation:{
                        closeModal: false,
                        clearFields: false,
                        ajax:{
                            url:'/asistencia/wsg/procesos-planilla/registro-datos',
                            data: { table: 'PlanillaReporte' },
                            success: function(jsn){

                                $("#ListadoInicio").data("kendoGrid").dataSource.read();

                            }
                        }
                    }
                }
            ],
            onShow: function(){

                let dimmerReporte = $(this).dimmer({
                    dimmerName: 'dimmerReporte',
                    displayLoader: true,
                    loaderVariation: 'slow orange medium elastic',
                    loaderText: 'cargando...'
                }).dimmer('show');

            },
            onVisible: function(){

                if(!id){

                    $(this).dimmer('hide');

                    return;

                }

            },
            onHide: function(){

            },
            onHidden: function(){

                $(this).remove();

            }
        }
    });

}

//----------------------------------------------------------------//



//--------------------------------------------//

function FormValidation(data){

    let form =  data.form.form({
        on: 'change',
        preventLeaving: true,
        inline: true,
        fields: data.fields,
        keyboardShortcuts: false,
        dateHandling: 'formatter',
        onSuccess: function(event, fields) {
            event.preventDefault(); // Prevenir el envío del formulario

            data.modal.dimmer('show');

            $.ajax({
                method: 'post',
                url: data.ajax.url,
                data: {...data.ajax.data, datos: JSON.stringify({...fields, ...data.ajax.data.datos}) } 
            }).done(function(jsn){
                
                $.toast({
                    class: (jsn.status == 1) ? 'error' : 'success',
                    message: (jsn.status == 1) ? jsn.error : jsn.success,
                    displayTime: 5000,
                    showProgress: 'bottom',
                    classProgress: 'black'
                });
                
                if(jsn.field){

                    data.form.form('add prompt', jsn.field, jsn.error ?? 'El valor ingresado ya existe');
                }

                if(jsn.status == 1){

                    (data.ajax.fail) ? data.ajax.fail(jsn) : '';
                    
                }
                
                if(jsn.status == 2){

                    (data.ajax.success) ? data.ajax.success(jsn) : '';
                    (data.closeModal === true) ?  data.modal.modal('hide') : '';
                    (data.clearFields === true) ? data.form.form('clear') : '';
                    
                }
                
                data.modal.dimmer('hide');
                
            });
            
        },
        onFailure: function(formErrors, fields) {
            
            $.toast({
                class: 'warning',
                message: 'Error de datos',
                displayTime: 5000,
                showProgress: 'bottom',
                classProgress: 'black'
            });
            
            return false; // Prevenir el envío del formulario
        },
        onValid: data.onValid,
        text: {
            and: 'y'
        },
        prompt: {
            range                : '{name} debe estar en un rango de {min} a {max}',
            maxValue             : '{name} debe tener un valor máximo de {ruleValue}',
            minValue             : '{name} debe tener un valor mínimo de {ruleValue}',
            empty                : '{name} debe tener un valor',
            checked              : '{name} debe ser comprobado',
            email                : '{name} debe ser un correo electrónico válido',
            url                  : '{name} debe ser una url válida',
            regExp               : '{name} no está formateado correctamente',
            integer              : '{name} debe ser un número entero',
            decimal              : '{name} debe ser un número decimal',
            number               : '{name} debe ser un número',
            is                   : '{name} debe ser \'{ruleValue}\'',
            isExactly            : '{name} debe ser exactamente \'{ruleValue}\'',
            not                  : '{name} no se puede establecer en \'{ruleValue}\'',
            notExactly           : '{name} no puede ser exactamente igual a \'{ruleValue}\'',
            contain              : '{name} no puede contener \'{ruleValue}\'',
            containExactly       : '{name} no puede contener exactamente \'{ruleValue}\'',
            doesntContain        : '{name} debe contener \'{ruleValue}\'',
            doesntContainExactly : '{name} debe contener exactamente \'{ruleValue}\'',
            minLength            : '{name} debe tener al menos {ruleValue} caracteres',
            exactLength          : '{name} debe tener exactamente {ruleValue} caracteres',
            maxLength            : '{name} no puede tener más de {ruleValue} caracteres',
            size                 : '{name} debe tener una longitud entre {min} y {max} caracteres',
            match                : '{name} debe coincidir con el campo {ruleValue}',
            different            : '{name} debe tener un valor diferente al campo {ruleValue}',
            creditCard           : '{name} debe ser un número de tarjeta de crédito válido',
            minCount             : '{name} debe tener al menos {ruleValue} opciones',
            exactCount           : '{name} debe tener exactamente {ruleValue} opciones',
            maxCount             : '{name} debe tener {ruleValue} o menos opciones',
            addErrors            : '{name}: {error}'
        }
    });

    data.form.on('keydown', 'input', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Evita el envío del formulario
            
        }
    });

    return form;

}

function modalRegistro(objeto){

    let dimmerBody = $("#ContenedorPrincipalVentas").dimmer({
        dimmerName: 'dimmerBody',
        displayLoader: true,
        loaderVariation: 'slow orange medium elastic',
        loaderText: 'cargando...'
    }).dimmer('show');

    if(!objeto.data?.identificador){

        dimmerBody.dimmer('hide');

        return modalRegistroObjeto(objeto.modal);

    }

    $.ajax({
        method: 'post',
        url: objeto.data.ajax?.url,
        data: objeto.data.ajax?.data
    }).done(function(jsn){

        if(jsn.status == 1){

            (objeto.data.ajax?.fail) ? objeto.data.ajax?.fail(jsn) : '';

            dimmerBody.dimmer('hide');
            return false;

        }

        (objeto.data.ajax?.success) ? objeto.data.ajax?.success(jsn) : '';

        dimmerBody.dimmer('hide');

        let modal = modalRegistroObjeto(objeto.modal, jsn.datos);

        (objeto.data.ajax?.load) ? objeto.data.ajax?.load(jsn) : '';

        return modal;

    });

}

function modalRegistroObjeto(modal, datos){

    let modalRegistro = $.modal({
        title: '<h4 class="ui header"><i class="'+ ((modal.title?.icon) || 'settings') +' icon"></i><div class="content">'+ ((modal.title?.content) || 'Registro')+'<div class="sub header">Detalles de registro</div></div></h4>',
        classTitle: modal.classTitle ?? '',
        closable: modal.closable ?? false,
        closeIcon: modal.closeIcon ?? false,
        autofocus: modal.autofocus ?? false,
        blurring: modal.blurring ?? false,
        allowMultiple: modal.allowMultiple ?? false,
        class: modal.class ?? '',
        classContent: modal.classContent ?? '',
        classActions: modal.classActions ?? '',
        content: (modal.content) ? crearContenidoModal(modal.content) : '',
        onShow: modal.onShow,
        onVisible: modal.onVisible,
        onHide: modal.onHide,
        onHidden: modal.onHidden,
        actions: modal.actions,
    }).modal('show');

    modalRegistro.attr('id', (modal.id ?? 'ModalRegistro'));
    modalRegistro.css('max-height', '100%');
    modalRegistro.find('.content').css('max-height', 'calc(90vh - 10rem)');
    modalRegistro.find('.content').css('max-width', 'unset');

    (modal.styles) ? modal.styles(modalRegistro) : '' ;

    validarComponenteModal(modalRegistro, modal.content, datos);

    return [modalRegistro, datos];

}

function validarComponenteModal(modalRegistro, content, datos, form){

    const items = Array.isArray(content) ? content : [content];

    $.each(items, function(index, component) {
        if (!component || !component.type) {
            console.warn('Elemento sin tipo:', component);
            return;
        }
        
        const type = component.type.toLowerCase();

        switch (type) {
            case 'segments':
            case 'segment':
            case 'expansion':
                crearComponenteModal(modalRegistro, component, datos);
                validarComponenteModal(modalRegistro, component.content, datos);
                break;
            case 'form':

                let frm = crearComponenteModal(modalRegistro, component, datos);
                validarComponenteModal(modalRegistro, component.fields, datos, frm);

                break;
            case 'fields':
                crearComponenteModal(modalRegistro, component, datos);
                validarComponenteModal(modalRegistro, component.fields, datos, form);
                break;
            default:
                crearComponenteModal(modalRegistro, component, datos, form);
                break;
        }
    });

    return modalRegistro.dimmer('hide');
}

function crearComponenteModal(modal, component, datos, form = ''){

    let ComponentKendo = '';

    switch(component.type.toLowerCase()){
        case 'select':

            let select = kendoDropDownListNuevo({ 
                input: modal.find("#"+ ((component.id) || component.name)), 
                select: component.select,
            });

            if(form != '' && component.validation){
                
                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return select;
            }
            
            if(!select.dataSource.get(datos[component.name])){

                let vals = {};

                vals[component.select.dataSource.schema.model.id] = datos[component.name];

                $.each(component.select.dataSource.schema.model.fields, function(index, element){

                    vals[index] = datos[index];

                });

                select.dataSource.add(vals);
                select.value(datos[component.name]);

            }

            break;
        case 'date':

            let date = kendoDatePickerNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                date: component.date
            });

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return date;
            }

            date.value(datos[component.name]);

            break;
        case 'radiogroup':

            let radiogroup = kendoRadioGroupNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                radiogroup: component.radiogroup
            });

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return radiogroup;
            }

            radiogroup.value(datos[component.name]);

            break;
        case 'checkboxgroup':

            let checkboxgroup = kendoCheckBoxGroupNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                checkboxgroup: component.checkboxgroup
            });

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }


            if(!datos || !datos[component.name]){
                return checkboxgroup;
            }

            checkboxgroup.value(datos[component.name]);

            break;
        case 'form':

            let frm = FormValidation({ 
                form:  modal.find('#'+ ((component.id) || component.name)),
                modal: modal,
                closeModal: (component.formValidation?.closeModal) || false,
                clearFields: (component.formValidation?.clearFields) || false,
                ajax: {
                    url: component.formValidation?.ajax?.url,
                    data: component.formValidation?.ajax?.data,
                    success: component.formValidation?.ajax?.success,
                    fail: component.formValidation?.ajax?.fail,
                },
                onValid: component.formValidation?.onValid
            });

            return frm;

            break;
        case 'pdfviewer':
        
            let pdfviewer = kendoPdfViewerNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                pdfviewer: component.pdfviewer
            });

            if(!datos || !datos[component.name]){
                return pdfviewer;
            }

            break;
        case 'textbox':
            let textbox = kendoTextBoxNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                textbox: component.textbox
            });				

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return textbox;
            }

            textbox.value(datos[component.name]);

            break;
        case 'numerictextbox':
            let numerictextbox = kendoNumericTextBox({
                    input: modal.find('#'+ ((component.id) || component.name)),
                    numerictextbox: component.numerictextbox
                });				

                if(form != ''){

                    form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

                }

                if(!datos || !datos[component.name]){
                    return numerictextbox;
                }

                numerictextbox.value(datos[component.name]);
            break;
        case 'textarea':

            let textarea = kendoTextAreaNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                textarea: component.textarea
            });

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return textarea;
            }

            textarea.value(datos[component.name]);

            break;
        case 'editor':

            let editor = KendoEditorNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                editor: component.editor
            });

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return editor;
            }

            editor.value(datos[component.name]);

            break;
        case 'text':
        case 'hidden':

            if(form != ''){

                form.form('add fields', {  [component.name] : { identifier: component.name, ...component.validation } });

            }

            if(!datos || !datos[component.name]){
                return;
            }

            form.form('set value', component.name, datos[component.name]);

            //modal.find('#'+ ((component.id) || component.name)).val(datos[component.name]);

            break;
        case 'grid':

            kendoGridNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                grid: component.grid
            });

            break;
        case 'listview':
            kendoListViewNuevo({
                variable: ((component.id) || component.name),
                input: modal.find('#'+ ((component.id) || component.name)),
                listview: component.listview
            });

            break;
        case 'expansion':

            kendoExpansionPanelNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                expansion: component.expansion
            });

            break;
        case 'spreadsheet':

            KendoSpreadsheet({
                input: modal.find('#'+ ((component.id) || component.name)),
            });

            break;
        case 'upload':

            kendoUploadNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                upload: component.upload
            });

            break;
        case 'button': 
            let button = modal.find('#'+ ((component.id) || component.name));

            if(component.button.onclick){

                button.off('click').on('click', function(e){
                    e.preventDefault();
                    
                    component.button.onclick();
                    
                });

            }
            break;
        
        case 'splitter':

            kendoSplitterNuevo({
                input: modal.find('#'+ ((component.id) || component.name)),
                splitter: component.splitter
            });

            break;
        
        

    }

    //return ComponentKendo;
}

function crearContenidoModal(content){

    if (!Array.isArray(content)) {

        console.log('Necesita recibir un array de objetos');

        return false;

    }

    if(content.length == 0){

        console.log('No se recibieron datos para crear el contenido');

        return false;

    }

    let contenido = '';

    $.each(content, function(index, value){

        switch(value.type.toLowerCase()){
            case 'form':

                contenido += '<form id="'+ value.id +'" class="ui form '+ ((value.class) || '') +'">';

                $.each(value.fields, function(index, field){

                    switch(field.type.toLowerCase()){
                        case 'fields':

                            contenido += '<div class="fields '+field.count+'">';

                            $.each(field.fields, function(index, _field){

                                contenido += creatHtmlContenido(_field);

                            });

                            contenido += '</div>';

                            break;
                        default:
                            contenido += creatHtmlContenido(field);
                            break;
                    }

                });

                contenido += (value.submit === false) ? '' : '<div class="field"><button type="submit" class="ui fluid teal button icon"><i class="caret square down outline icon"></i> Enviar Datos</button></div>';

                contenido += '</form>';

                break;
            case 'expansion':

                contenido += creatHtmlContenido(value);

                contenido += crearContenidoModal(value.content);

                contenido += '</div>';

                break;
            case 'segments':
            case 'segment':

                contenido += creatHtmlContenido(value);

                contenido += crearContenidoModal(value.content);

                contenido += '</div>';

                break;
            case 'pan':
                contenido += creatHtmlContenido(value);

                contenido += crearContenidoModal(value.content);

                contenido += '</div>';
                break;
            default:
                contenido += creatHtmlContenido(value);
                break;
        }

    });

    return contenido;
}

function creatHtmlContenido(field){

    let html = '';

    switch(field.type.toLowerCase()){
        case 'hidden':
            html += '<input type="hidden" name="'+ field.name +'" placeholder="'+ field.placeholder +'" value="'+ ((field.value) || '') +'">';
            break;
        case 'text':
            let icon = (field.icon) ? '<i class="'+field.icon+' icon"></i>' : '';
            
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui icon input '+ ((field.class) || '')  +'"><input type="text" class="'+ ((field.classInput) || '')  +'" name="'+ field.name +'" value="'+ ((field.value) || '') +'" placeholder="'+ ((field.placeholder) || field.label) +'" '+ ((field.readonly) ? 'readonly' : '')+' >'+ icon +'</div></div>';
            break;
        case 'textbox':
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'"/></div>';
            break;
        case 'numerictextbox':
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'"/></div>';
            break;
        case 'select':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><select id="'+ ((field.id) || field.name) +'" class="ui vertically fitted segment" name="'+field.name+'"></select></div>';

            break;
        case 'calendar':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui calendar" id="'+ ((field.id) || field.name) +'"><div class="ui fluid input left icon"><i class="calendar icon"></i><input type="text" name="'+field.name+'" placeholder="'+ ((field.placeholder) || field.label) +'" readonly></div></div></div>';

            break;
        case 'date':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" name="'+ field.name+'" placeholder="'+ ((field.label) || '')+'" /></div>';

            break;
        case 'grid':
        
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'"></div></div>';

            break;
        case 'listview':
        
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'"></div></div>';

            break;
        case 'expansion':
                html += '<div id="'+ ((field.id) || field.name) +'">';
            break;
        case 'spreadsheet':
        
            html += '<div id="'+ ((field.id) || field.name) +'" class="'+field.class+'"></div>';

            break;
        case 'divider':
        
            html += '<div class="ui '+ ((field.class) || '') +' divider">'+ ((field.icon) ? '<i class="'+field.icon+' icon"></i> ' : '' ) + ((field.title) || '') +'</div>';

            break;
        case 'upload':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div class="ui fluid labeled"><label for="'+((field.id) || field.name)+'" class="ui fluid '+((field.class) || '') +' icon button"><i class="'+((field.icon) || '')+' icon"></i> '+ ((field.title) || '')+'</label></div><input type="file" id="'+ ((field.id) || field.name) +'" name="'+ field.name +'"></div>';

            break;
        case 'button':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"> '+ ((field.label) ? '<label>'+ ( field.label.content ??  '&nbsp;') +'</label>' : '') +'<a id="'+ ((field.id) || field.name) +'" class="ui fluid '+ ((field.class) || '') +' button icon"><i class="'+ ((field.icon) || 'sync') +' icon"></i> '+ ((field.title) || '')+'</a></div>';

            break;
        case 'textarea':

            //html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div class="ui icon input"><textarea name="'+ field.name +'" placeholder="'+ ((field.placeholder) || field.label) +'"></textarea></div></div>';
            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><textarea id="'+ ((field.id) || field.name) +'" name="'+ field.name +'"></textarea></div>';

            break;
        case 'hr':
        
            html += '<hr class="'+ ((field.class) || '') +'">';
            break;
        case 'editor':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><textarea id="'+ ((field.id) || field.name) +'" name="'+ field.name +'" placeholder="'+ ((field.placeholder) || field.label) +'"></textarea></div>';

            break;
        case 'pdfviewer':

            html += '<div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div>';

            break;
        case 'segments':

            html += '<div id="'+ ((field.id) || '') +'" class="ui segments '+ ((field.class) || '') +'" style="'+ ((field.style) || '') +'" >';

            break;
        case 'segment':

            html += '<div id="'+ ((field.id) || '') +'" class="ui segment '+ ((field.class) || '') +'" style="'+ ((field.style) || '') +'">';

            break;
        case 'splitter':
            html += '<div id="'+ ((field.id) || '') +'">';
            break;
        case 'pan':

            html += '<div id="'+ ((field.labelId) || '') +'">';

            break;
        case 'radiogroup':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><label>'+ ((field.label) || '&nbsp;') +'</label><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

            break;
        case 'checkboxgroup':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><div id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div></div>';

        break;
        case 'checkbox':

            html += '<div class="field '+ ((field.field?.wide) ? field.field.wide + ' wide' : '') +'"><input id="'+ ((field.id) || field.name) +'" class="'+ ((field.class) || '') +'"></div>';

            break;

        default:
            html += '';
            break;
        
    }

    return html;

}

function modalActualizarEstado(objeto){

    let modalEstado = $.modal({
        autofocus: false,
        closable: true,
        blurring: true,
        inverted: true,
        allowMultiple: true,
        title: '<h1 class="ui icon huge header"><i class="yellow exclamation triangle icon"></i><div class="content">Actualizar Estado<div class="sub header"><cite>Esta modificación quedará registrada como hecha por tu usuario, Continuar la actualización a estado: <span class="ui text">'+ 'Estado' +'</span> </cite></div></div</h1>',
        class: 'basic',
        classTitle: 'center aligned',
        classActions: 'center aligned',
        actions: [{
            text: 'Continuar',
            class: 'green',
            icon: 'check',
            click: function(){

                let dimmerEstado = modalEstado.dimmer({
                    dimmerName: 'dimmerEstado',
                    displayLoader: true,
                    loaderVariation: 'slow orange medium elastic',
                    loaderText: 'cargando...',
                    variation: 'inverted'
                }).dimmer('show');


                $.ajax({
                    method: 'post',
                    url: '/ventas/wsg/procesos-venta/actualizar-estado',
                    data: objeto.data,
                    success: function(response, textStatus, xhr) {
                        
                        //console.log('Éxito:', response);
                        dimmerEstado.dimmer('hide');
                        $.toast({ class: 'success', message: response.success, position: 'bottom right', showIcon: true });
                        modalEstado.modal('hide');

                        objeto.kendogrid?.dataSource.read();

                        (objeto.success) ? objeto.success(response) : '';
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        
                        dimmerEstado.dimmer('hide');
                        $.toast({ class: 'error', message: xhr.responseJSON.error, position: 'bottom right', showIcon: true });

                        (objeto.error) ? objeto.error(xhr) : '';

                    }
                });

                return false;
            }
        },
        {
            text: 'Cancelar',
            class: 'inverted red',
            icon: 'times'
        }],
        onHidden: function(){

            modalEstado.remove();

        }
        
    }).modal('show');

}

//--------------------------------------------//

function kendoDatePickerNuevo(objeto){

    if (objeto.input.data("kendoDatePicker")) {
        console.log('Ya existe el kendoDatePicker '+ objeto.input.attr('id'));
        return false;
    }

    let date = objeto.input.kendoDatePicker({
        adaptiveMode: objeto.date.adaptiveMode ?? 'none', // Modo adaptable del selector de fecha
        adaptiveTitle: objeto.date.adaptiveTitle, // Título adaptable
        adaptiveSubtitle: objeto.date.adaptiveSubtitle, // Subtítulo adaptable
        animation:{
            close: {
                effects: objeto.date.animation?.close?.effects, // Efectos de la animación de cierre
                duration: objeto.date.animation?.close?.duration ?? 100 // Duración de la animación de cierre
            },
            open: {
                effects: objeto.date.animation?.open?.effects, // Efectos de la animación de apertura
                duration: objeto.date.animation?.open?.duration ?? 200 // Duración de la animación de apertura
            }
        },
        autoAdjust: objeto.date.autoAdjust ?? true, // Ajuste automático de la fecha
        autoCorrectParts: objeto.date.autoCorrectParts ?? true, // Corrección automática de partes de la fecha
        autoFill: objeto.date.autoFill ?? false, // Relleno automático
        componentType: objeto.date.componentType ?? 'classic', // Tipo de componente
        culture: objeto.date.culture ?? 'es-ES', // Configuración regional
        dateInput: objeto.date.dateInput ?? false, // Entrada de fecha habilitada
        dates: objeto.date.dates, // Fechas específicas
        depth: objeto.date.depth, // Profundidad de navegación
        disableDates: objeto.date.disableDates ?? 'null', // Fechas deshabilitadas
        footer: objeto.date.footer, // Pie de página del selector
        fillMode: objeto.date.fillMode ?? 'solid', // Modo de relleno
        format: objeto.date.format ?? 'M/d/yyyy', // Formato de fecha
        inputMode: objeto.date.inputMode ?? 'text', // Modo de entrada
        label: {
            content: objeto.date.label?.content ?? '', // Contenido de la etiqueta
            floating: objeto.date.label?.floating ?? false // Etiqueta flotante
        },
        max: objeto.date.max, // Fecha máxima permitida
        messages: {
            weekColumnHeader: objeto.date.messages?.weekColumnHeader ?? 'Do', // Encabezado de columna de semana
            today: objeto.date.messages?.today ?? 'hoy', // Texto para "hoy"
            dateInput:{
                year: objeto.date.messages?.dateInput?.year ?? 'año', // Texto para "año"
                month: objeto.date.messages?.dateInput?.month ?? 'mes', // Texto para "mes"
                day: objeto.date.messages?.dateInput?.day ?? 'día', // Texto para "día"
                weekday: objeto.date.messages?.dateInput?.weekday ?? 'día de la semana', // Texto para "día de la semana"
                hour: objeto.date.messages?.dateInput?.hour ?? 'horas', // Texto para "horas"
                minute: objeto.date.messages?.dateInput?.minute ?? 'minutos', // Texto para "minutos"
                second: objeto.date.messages?.dateInput?.second ?? 'segundos', // Texto para "segundos"
                dayperiod: objeto.date.messages?.dateInput?.dayperiod ?? 'AM/PM' // Texto para "AM/PM"
            }
        },
        min: objeto.date.min, // Fecha mínima permitida
        month: objeto.date.month, // Configuración del mes
        popup: {
            appendTo: objeto.date.popup?.appendTo, // Elemento al que se adjunta el popup
            origin: objeto.date.popup?.origin, // Origen del popup
            position: objeto.date.popup?.position // Posición del popup
        },
        weekNumber: objeto.date.weekNumber ?? false, // Mostrar número de semana
        parseFormats: objeto.date.parseFormats, // Formatos de análisis
        rounded: objeto.date.rounded ?? 'medium', // Bordes redondeados
        size: objeto.date.size ?? 'small', // Tamaño del componente
        start: objeto.date.start ?? 'month', // Vista inicial del selector
        value: objeto.date.value ?? null, // Valor inicial
        change: objeto.date.change, // Evento de cambio
        close: objeto.date.close, // Evento de cierre
        open: objeto.date.open // Evento de apertura
    }).data("kendoDatePicker");;

    return date;
} // Kendo Ui - Jquery

function kendoGridNuevo(objeto){

    if (objeto.input.data("kendoGrid")) {
        console.log('Ya existe el kendoGrid '+ objeto.input.attr('id'));
        return false;
    }
    
    let grid = objeto.input.kendoGrid({
        adaptiveMode: objeto.grid.adaptiveMode ?? 'auto', // Modo adaptable del grid
        allowCopy: objeto.grid.allowCopy ?? false, // Permitir copiar contenido
        allowPaste: objeto.grid.allowPaste ?? false, // Permitir pegar contenido
        altRowTemplate: objeto.grid.altRowTemplate, // Plantilla para filas alternas
        autoBind: objeto.grid.autoBind ?? true, // Activar carga automática
        columnResizeHandleWidth: objeto.grid.columnResizeHandleWidth ?? 3, // Ancho del manejador de redimensionamiento de columnas
        columns: objeto.grid.columns ?? [], // Configuración de columnas
        columnMenu: {
            adaptiveMode: objeto.grid.columnMenu?.adaptiveMode ?? 'none', // Modo adaptable del menú de columnas
            autoSize: objeto.grid.columnMenu?.autoSize ?? false, // Ajustar automáticamente el tamaño de las columnas
            columns: {
                sort: objeto.grid.columnMenu?.columns?.sort ?? null, // Ordenamiento de columnas
                groups: objeto.grid.columnMenu?.columns?.groups ?? [] // Grupos de columnas
            },
            filterable: objeto.grid.columnMenu?.filterable ?? false, // Activar filtros en el menú de columnas
            componentType: objeto.grid.columnMenu?.componentType ?? 'clasic', // Tipo de componente del menú de columnas
            clearAllFilters: objeto.grid.columnMenu?.clearAllFilters ?? false, // Limpiar todos los filtros
            sortable: objeto.grid.columnMenu?.sortable ?? true, // Activar ordenamiento en el menú de columnas
            messages: {
                apply: objeto.grid.columnMenu?.messages?.apply ?? 'Aplicar', // Mensaje para aplicar cambios
                autoSizeColumn: objeto.grid.columnMenu?.messages?.autoSizeColumn ?? 'Ajustar automaticamente esta Columna', // Mensaje para ajustar automáticamente una columna
                autoSizeAllColumns: objeto.grid.columnMenu?.messages?.autoSizeAllColumns ?? 'Ajustar automaticamente todas las columnas', // Mensaje para ajustar automáticamente todas las columnas
                buttonTitle: objeto.grid.columnMenu?.messages?.buttonTitle ?? '{0} Editar la configuración de la columna', // Título del botón para editar configuración
                clear: objeto.grid.columnMenu?.messages?.clear ?? 'Limpiar', // Mensaje para limpiar configuración
                clearAllFilters: objeto.grid.columnMenu?.messages?.clearAllFilters ?? 'Borrar todos los filtros', // Mensaje para borrar todos los filtros
                column: objeto.grid.columnMenu?.messages?.column ?? 'Columna', // Mensaje para columna
                columns: objeto.grid.columnMenu?.messages?.columns ?? 'Columnas', // Mensaje para columnas
                columnVisibility: objeto.grid.columnMenu?.messages?.columnVisibility ?? 'Visibilidad de columna', // Mensaje para visibilidad de columna
                filter: objeto.grid.columnMenu?.messages?.filter ?? 'Filtro', // Mensaje para filtro
                lock: objeto.grid.columnMenu?.messages?.lock ?? 'Bloquear Columna', // Mensaje para bloquear columna
                moveNext: objeto.grid.columnMenu?.messages?.moveNext ?? 'Sigue adelante', // Mensaje para mover siguiente
                movePrev: objeto.grid.columnMenu?.messages?.movePrev ?? 'Mover anterior', // Mensaje para mover anterior
                groupColumn: objeto.grid.columnMenu?.messages?.groupColumn ?? 'Agrupar Columna', // Mensaje para agrupar columna
                ungroupColumn: objeto.grid.columnMenu?.messages?.ungroupColumn ?? 'Desagrupar columna', // Mensaje para desagrupar columna
                reset: objeto.grid.columnMenu?.messages?.reset ?? 'Limpiar', // Mensaje para restablecer configuración
                sortAscending: objeto.grid.columnMenu?.messages?.sortAscending ?? 'Ordenar de forma ascendente', // Mensaje para ordenar ascendente
                sortDescending: objeto.grid.columnMenu?.messages?.sortDescending ?? 'Ordenar de forma descendente', // Mensaje para ordenar descendente
                setColumnPosition: objeto.grid.columnMenu?.messages?.setColumnPosition ?? 'Establecer posición de columna', // Mensaje para establecer posición de columna
                settings: objeto.grid.columnMenu?.messages?.settings ?? 'Configuración de columna', // Mensaje para configuración de columna
                stick: objeto.grid.columnMenu?.messages?.stick ?? 'Pegar Columna', // Mensaje para pegar columna
                unstick: objeto.grid.columnMenu?.messages?.unstick ?? 'Despegar columna', // Mensaje para despegar columna
                unlock: objeto.grid.columnMenu?.messages?.unlock ?? 'Desbloquear columna', // Mensaje para desbloquear columna
            }
        },
        contextMenu: objeto.grid.contextMenu, // Menú contextual del grid
        dataSource: new kendo.data.DataSource({
            transport: {
                read: {
                    url: objeto.grid.dataSource?.transport?.read.url ?? '', // URL para leer los datos
                    dataType: objeto.grid.dataSource?.transport?.read.dataType ?? "jsonp", // Tipo de datos de respuesta
                    type: objeto.grid.dataSource?.transport?.read.type ?? 'post' // Método HTTP para la solicitud
                },
                parameterMap: objeto.grid.dataSource?.transport?.parameterMap, // Mapeo de parámetros para la solicitud
                requestEnd: objeto.grid.dataSource?.transport?.requestEnd //  Evento que se dispara al finalizar una solicitud en el dataSource del grid.
            },
            pageSize: objeto.grid.dataSource?.pageSize ?? 50, // Tamaño de página
            serverPaging: objeto.grid.dataSource?.serverPaging ?? true, // Paginación del servidor
            serverFiltering: objeto.grid.dataSource?.serverFiltering ?? true, // Filtrado del servidor
            serverSorting: objeto.grid.dataSource?.serverSorting ?? true, // Ordenamiento del servidor
            sort: objeto.grid.dataSource?.sort,
            filter: objeto.grid.dataSource?.filter,
            schema: {
                data: objeto.grid.dataSource?.schema?.data ?? 'data', // Datos del grid
                total: objeto.grid.dataSource?.schema?.total ?? 'count', // Total de registros
                model: objeto.grid.dataSource?.schema?.model
            },
        }),
        detailTemplate: objeto.grid.detailTemplate, // Plantilla de detalle
        editable: objeto.grid.editable ?? false, // Habilitar edición
        encodeTitles: objeto.grid.encodeTitle ?? false, // Codificar títulos
        excel: {
            allPages: objeto.grid.excel?.allPages ?? false, // Exportar todas las páginas
            fileName: objeto.grid.excel?.fileName ?? 'Export.xlsx', // Nombre del archivo exportado
            filterable: objeto.grid.excel?.filterable ?? false, // Habilitar filtros en exportación
            collapsible: objeto.grid.excel?.collapsible ?? false, // Habilitar colapsado en exportación
            forceProxy: objeto.grid.excel?.forceProxy ?? false, // Forzar uso de proxy
            proxyURL: objeto.grid.excel?.proxyURL ?? null // URL del proxy
        },
        filterable: {
            extra: objeto.grid.filterable?.extra ?? true, // Mostrar filtros adicionales
            messages: {
                and: objeto.grid.filterable?.messages?.and ?? 'y', // Mensaje para "y"
                buttonTitle: objeto.grid.filterable?.messages?.buttonTitle ?? '{0} Configuración de la columna de filtro', // Título del botón de filtro
                clear: objeto.grid.filterable?.messages?.clear ?? 'Limpiar', // Mensaje para limpiar filtro
                filter: objeto.grid.filterable?.messages?.filter ?? 'Filtro', // Mensaje para aplicar filtro
                info: objeto.grid.filterable?.messages?.info ?? 'Mostrar elementos con valor que:', // Información del filtro
                title: objeto.grid.filterable?.messages?.title ?? 'Mostrar elementos con valor que:', // Título del filtro
                isFalse: objeto.grid.filterable?.messages?.isFalse ?? 'Es falso', // Mensaje para falso
                isTrue: objeto.grid.filterable?.messages?.isTrue ?? 'Es verdadero', // Mensaje para verdadero
                or: objeto.grid.filterable?.messages?.or ?? 'o', // Mensaje para "o"
                search: objeto.grid.filterable?.messages?.search ?? 'Buscar', // Mensaje para buscar
                selectValue: objeto.grid.filterable?.messages?.selectValue ?? '-Seleccionar Valor-', // Mensaje para seleccionar valor
                selectedItemsFormat: objeto.grid.filterable?.messages?.selectedItemsFormat ?? '{0} Items Seleccionados', // Formato de elementos seleccionados
                operator: objeto.grid.filterable?.messages?.operator ?? 'Operador', // Mensaje para operador
                additionalOperator: objeto.grid.filterable?.messages?.additionalOperator ?? 'Operador adicional', // Mensaje para operador adicional
                value: objeto.grid.filterable?.messages?.value ?? 'Valor', // Mensaje para valor
                additionalValue: objeto.grid.filterable?.messages?.additionalValue ?? 'Valor Adicional', // Mensaje para valor adicional
                logic: objeto.grid.filterable?.messages?.logic ?? 'Lógico', // Mensaje para lógica
                checkAll: objeto.grid.filterable?.messages?.checkAll ?? 'Seleccionar Todo' // Mensaje para seleccionar todo
            },
            mode: objeto.grid.filterable?.mode ?? 'menu', // Modo de filtro
            operators: {
                string: {
                    eq: objeto.grid.filterable?.operators?.string?.eq ?? 'Es igual a', // Operador "igual a" para cadenas
                    neq: objeto.grid.filterable?.operators?.string?.neq ?? 'No es igual a', // Operador "no igual a" para cadenas
                    isnull: objeto.grid.filterable?.operators?.string?.isnull ?? 'Es null', // Operador "es null" para cadenas
                    isnotnull: objeto.grid.filterable?.operators?.string?.isnotnull ?? 'No es null', // Operador "no es null" para cadenas
                    isempty: objeto.grid.filterable?.operators?.string?.isempty ?? 'Está vacío', // Operador "está vacío" para cadenas
                    isnotempty: objeto.grid.filterable?.operators?.string?.isnotempty ?? 'No está vacío', // Operador "no está vacío" para cadenas
                    isnullorempty: objeto.grid.filterable?.operators?.string?.isnullorempty ?? 'No tiene valor', // Operador "no tiene valor" para cadenas
                    isnotnullorempty: objeto.grid.filterable?.operators?.string?.isnotnullorempty ?? 'Tiene valor', // Operador "tiene valor" para cadenas
                    startswith: objeto.grid.filterable?.operators?.string?.startswith ?? 'Comienza con', // Operador "comienza con" para cadenas
                    doesnotstartwith: objeto.grid.filterable?.operators?.string?.doesnotstartwith ?? 'No empieza con', // Operador "no empieza con" para cadenas
                    contains: objeto.grid.filterable?.operators?.string?.contains ?? 'Contiene', // Operador "contiene" para cadenas
                    doesnotcontain: objeto.grid.filterable?.operators?.string?.doesnotcontain ?? 'No contiene', // Operador "no contiene" para cadenas
                    endswith: objeto.grid.filterable?.operators?.string?.endswith ?? 'Termina con', // Operador "termina con" para cadenas
                    doesnotendwith: objeto.grid.filterable?.operators?.string?.doesnotendwith ?? 'No termina con' // Operador "no termina con" para cadenas
                },
                number: {
                    eq: objeto.grid.filterable?.operators?.number?.eq ?? 'Es igual a', // Operador "igual a" para números
                    neq: objeto.grid.filterable?.operators?.number?.neq ?? 'No es igual a', // Operador "no igual a" para números
                    isnull: objeto.grid.filterable?.operators?.number?.isnull ?? 'Es null', // Operador "es null" para números
                    isnotnull: objeto.grid.filterable?.operators?.number?.isnotnull ?? 'No es null', // Operador "no es null" para números
                    gte: objeto.grid.filterable?.operators?.number?.gte ?? 'Es mayor o igual a', // Operador "mayor o igual a" para números
                    gt: objeto.grid.filterable?.operators?.number?.gt ?? 'Es mayor que', // Operador "mayor que" para números
                    lte: objeto.grid.filterable?.operators?.number?.lte ?? 'Es menor o igual a', // Operador "menor o igual a" para números
                    lt: objeto.grid.filterable?.operators?.number?.lt ?? 'Es menor que' // Operador "menor que" para números
                },
                date: {
                    eq: objeto.grid.filterable?.operators?.date?.eq ?? 'Es igual a', // Operador "igual a" para fechas
                    neq: objeto.grid.filterable?.operators?.date?.neq ?? 'No es igual a', // Operador "no igual a" para fechas
                    isnull: objeto.grid.filterable?.operators?.date?.isnull ?? 'Es null', // Operador "es null" para fechas
                    isnotnull: objeto.grid.filterable?.operators?.date?.isnotnull ?? 'No es null', // Operador "no es null" para fechas
                    gte: objeto.grid.filterable?.operators?.date?.gte ?? 'Es posterior o igual a', // Operador "posterior o igual a" para fechas
                    gt: objeto.grid.filterable?.operators?.date?.gt ?? 'Es después', // Operador "después" para fechas
                    lte: objeto.grid.filterable?.operators?.date?.lte ?? 'Es anterior o igual a', // Operador "anterior o igual a" para fechas
                    lt: objeto.grid.filterable?.operators?.date?.lt ?? 'Es antes' // Operador "antes" para fechas
                },
                enums: {
                    eq: objeto.grid.filterable?.operators?.enums?.eq ?? 'Es igual a', // Operador "igual a" para enumeraciones
                    neq: objeto.grid.filterable?.operators?.enums?.neq ?? 'No es igual a', // Operador "no igual a" para enumeraciones
                    isnull: objeto.grid.filterable?.operators?.enums?.isnull ?? 'Es null', // Operador "es null" para enumeraciones
                    isnotnull: objeto.grid.filterable?.operators?.enums?.isnotnull ?? 'No es null' // Operador "no es null" para enumeraciones
                }
            }
        },
        groupable: (objeto.grid.groupable) ? { 
            enabled: objeto.grid.groupable?.enabled ?? true, // Habilitar agrupación
            showFooter: objeto.grid.groupable?.showFooter ?? false, // Mostrar pie de grupo
            sort: {
                compare: objeto.grid.groupable?.sort?.compare, // Comparador de ordenamiento
                dir: objeto.grid.groupable?.sort?.dir ?? 'asc' // Dirección de ordenamiento
            },
            messages: { 
                empty: objeto.grid.groupable?.messages?.empty ?? 'Arrastre el encabezado de una columna y suéltelo aquí para agruparlo por esa columna' // Mensaje para agrupación vacía
            } 
        } : false,
        height: objeto.grid.height, // Altura del grid
        loaderType: objeto.grid.loaderType ?? 'loadingPanel', // Tipo de cargador
        messages: {
            commands: {
                cancel: objeto.grid.messages?.commands?.cancel ?? 'Cancelar', // Comando para cancelar
                canceledit: objeto.grid.messages?.commands?.canceledit ?? 'Cancelar Edición', // Comando para cancelar edición
                create: objeto.grid.messages?.commands?.create ?? 'Crear', // Comando para crear
                destroy: objeto.grid.messages?.commands?.destroy ?? 'Destruir', // Comando para destruir
                edit: objeto.grid.messages?.commands?.edit ?? 'Editar', // Comando para editar
                excel: objeto.grid.messages?.commands?.excel ?? 'Excel', // Comando para exportar a Excel
                save: objeto.grid.messages?.commands?.save ?? 'Guardar', // Comando para guardar
                search: objeto.grid.messages?.commands?.search ?? 'Buscar', // Comando para buscar
                update: objeto.grid.messages?.commands?.update ?? 'Actualizar' // Comando para actualizar
            },
            noRecords: objeto.grid.messages?.noRecords ?? 'Sin Registros', // Mensaje cuando no hay registros
            expandCollapseColumnHeader: objeto.grid.messages?.expandCollapseColumnHeader ?? '', // Encabezado para expandir/colapsar columna
            filterCellTitle: objeto.grid.messages?.filterCellTitle ?? 'Celda de filtro', // Título de celda de filtro
            groupingHeaderLabel: objeto.grid.messages?.groupingHeaderLabel ?? 'Encabezado de agrupación de cuadrícula', // Etiqueta de encabezado de agrupación
            toolbarLabel: objeto.grid.messages?.toolbarLabel ?? 'barra de herramientas de cuadrícula' // Etiqueta de barra de herramientas
        },
        mobile: objeto.grid.mobile ?? false, // Configuración para dispositivos móviles
        navigatable: objeto.grid.navigatable ?? false, // Habilitar navegación
        noRecords: objeto.grid.noRecords ?? false, // Mostrar mensaje cuando no hay registros
        pageable: (objeto.grid.pageable) ? {
            alwaysVisible: objeto.grid.pageable?.alwaysVisible ?? true, // Siempre visible
            adaptiveMode: objeto.grid.pageable?.adaptiveMode ?? 'none', // Modo adaptable
            buttonCount: objeto.grid.pageable?.buttonCount ?? 10, // Número de botones
            info: objeto.grid.pageable?.info ?? true, // Mostrar información
            input: objeto.grid.pageable?.input ?? false, // Habilitar entrada de página
            messages: {
                display: objeto.grid.pageable?.messages?.display ?? '{0} - {1} de {2} items', // Mensaje de visualización
                empty: objeto.grid.pageable?.messages?.empty ?? 'No hay elementos para mostrar', // Mensaje cuando no hay elementos
                page: objeto.grid.pageable?.messages?.page ?? 'Página', // Mensaje de página
                of: objeto.grid.pageable?.messages?.of ?? 'de {0}', // Mensaje de "de"
                itemsPerPage: objeto.grid.pageable?.messages?.itemsPerPage ?? 'Items por página', // Mensaje de elementos por página
                first: objeto.grid.pageable?.messsages?.first ?? 'Ir a la primera página', // Mensaje para ir a la primera página
                last: objeto.grid.pageable?.messages?.last ?? 'Ir a la última página', // Mensaje para ir a la última página
                next: objeto.grid.pageable?.messages?.next ?? 'Ir a la página siguiente', // Mensaje para ir a la página siguiente
                previous: objeto.grid.pageable?.messages?.previous ?? 'Ir a la página anterior', // Mensaje para ir a la página anterior
                refresh: objeto.grid.pageable?.messages?.refresh ?? 'Refrescar', // Mensaje para refrescar
                morePages: objeto.grid.pageable?.messages?.morePages ?? 'Más Páginas' // Mensaje para más páginas
            },
            numeric: objeto.grid.pageable?.numeric ?? true, // Habilitar paginación numérica
            pageSize: objeto.grid.pageable?.pageSize, // Tamaño de página
            pageSizes: objeto.grid.pageable?.pageSizes ?? false, // Mostrar opciones de tamaño de página
            position: objeto.grid.pageable?.pageSize ?? 'bottom', // Posición de paginación
            previousNext: objeto.grid.pageable?.previousNext ?? true, // Mostrar botones anterior/siguiente
            refresh: objeto.grid.pageable?.refresh ?? false, // Habilitar botón de refrescar
            responsive: objeto.grid.pageable?.responsive ?? true // Habilitar diseño responsivo
        } : false,
        persistSelection: objeto.grid.persistSelection ?? false, // Mantener selección persistente
        reorderable: (objeto.grid.reorderable) ? {
            rows: (objeto.grid.reorderable?.rows) ? {
                clickMoveClick: objeto.grid.reorderable?.rows?.clickMoveClick ?? true // Habilitar reordenamiento de filas
            } : false
        } : false,
        resizable: (objeto.grid.resizable) ? {
            columns: objeto.grid.resizable?.columns ?? false, // Habilitar redimensionamiento de columnas
            rows: objeto.grid.resizable?.rows ?? false // Habilitar redimensionamiento de filas
        } : false,
        rowTemplate: objeto.grid.rowTemplate, // Plantilla para filas
        scrollable: (objeto.grid.scrollable) ? {
            virtual: objeto.grid.scrollable?.virtual ?? false, // Habilitar desplazamiento virtual
            endless: objeto.grid.scrollable?.endless ?? false // Habilitar desplazamiento infinito
        } : false,
        search: objeto.grid.search, // Configuración de búsqueda
        selectable: (objeto.grid.selectable) ? {
            cellAggregates: objeto.grid.selectable?.cellAggregates, // Agregados de celda
            checkboxSelection: objeto.grid.selectable?.checkboxSelection ?? false, // Selección con casillas
            dragToSelect: objeto.grid.selectable?.dragToSelect ?? true, // Selección arrastrando
            mode: objeto.grid.selectable?.mode, // Modo de selección
            ignoreOverlapped: objeto.grid.selectable?.ignoreOverlapped // Ignorar elementos superpuestos
        } : false,
        size: objeto.grid.size ?? 'medium', // Tamaño del grid
        sortable: (objeto.grid.sortable) ? {
            allowUnsort: objeto.grid.sortable?.allowUnsort ?? true, // Permitir desordenar
            showIndexes: objeto.grid.sortable?.showIndexes ?? true, // Mostrar índices
            initialDirection: objeto.grid.sortable?.initialDirection ?? 'asc', // Dirección inicial de ordenamiento
            mode: objeto.grid.sortable?.mode ?? 'single' // Modo de ordenamiento
        } : false, // Configuración de ordenamiento
        statusBarTemplate: objeto.grid.statusBarTemplate, // Plantilla de barra de estado
        toolbar: objeto.grid.toolbar, // Barra de herramientas
        width: objeto.grid.width, // Ancho del grid
        beforeEdit: objeto.grid.beforeEdit, // Antes de editar
        cancel: objeto.grid.cancel, // Cancelar edición
        cellClose: objeto.grid.cellClose, // Cerrar celda
        change: objeto.grid.change, // Cambio de datos
        changing: objeto.grid.changing, // Cambiando datos
        columnHide: objeto.grid.columnHide, // Ocultar columna
        columnLock: objeto.grid.columnLock, // Bloquear columna
        columnMenuInit: objeto.grid.columnMenuInit, // Inicializar menú de columna
        columnMenuOpen: objeto.grid.columnMenuOpen, // Abrir menú de columna
        columnReorder: objeto.grid.columnReorder, // Reordenar columna
        columnResize: objeto.grid.columnResize, // Redimensionar columna
        columnShow: objeto.grid.columnShow, // Mostrar columna
        columnStick: objeto.grid.columnStick, // Fijar columna
        columnUnlock: objeto.grid.columnUnlock, // Desbloquear columna
        columnUnstick: objeto.grid.columnUnstick, // Desfijar columna
        dataBinding: objeto.grid.dataBinding, // Enlace de datos
        dataBound: objeto.grid.dataBound, // Datos enlazados
        detailCollapse: objeto.grid.detailCollapse, // Colapsar detalle
        detailExpand: objeto.grid.detailExpand, // Expandir detalle
        detailInit: objeto.grid.detailInit, // Inicializar detalle
        edit: objeto.grid.edit, // Editar datos
        excelExport: objeto.grid.excelExport, // Exportar a Excel
        filter: objeto.grid.filter, // Filtrar datos
        filterMenuInit: objeto.grid.filterMenuInit, // Inicializar menú de filtro
        filterMenuOpen: objeto.grid.filterMenuOpen, // Abrir menú de filtro
        group: objeto.grid.group, // Agrupar datos
        groupCollapse: objeto.grid.groupCollapse, // Colapsar grupo
        groupExpand: objeto.grid.groupExpand, // Expandir grupo
        navigate: objeto.grid.navigate, // Navegar en el grid
        page: objeto.grid.page, // Cambiar página
        paste: objeto.grid.paste, // Pegar datos
        pdfExport: objeto.grid.pdfExport, // Exportar a PDF
        remove: objeto.grid.remove, // Eliminar datos
        rowReorder: objeto.grid.rowReorder, // Reordenar filas
        rowResize: objeto.grid.rowResize, // Redimensionar filas
        save: objeto.grid.save, // Guardar datos
        saveChanges: objeto.grid.saveChanges, // Guardar cambios
        sort: objeto.grid.sort // Ordenar datos			
    }).data("kendoGrid");
    
    objeto.input.find('table').css('min-width', '100%');
    objeto.input.find('.k-toolbar-item').css('width', '100%');
    
} // Kendo Ui - Jquery

</script>