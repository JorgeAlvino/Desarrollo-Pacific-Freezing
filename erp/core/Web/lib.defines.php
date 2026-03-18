<?php

define('FE_USER_SESSION', 'app');
define('APP_ENCRYPT_KEY', 'e$i86e$f');
define('APP_ENCRYPT_KEY_TOKEN', 'g13e$w5f');
define('APP_KEY_ROOT', '6qjl7l5fzbgbt32ib7b94wml29');

define('STATUS_OK', 2);
define('STATUS_FAIL', 1);

/* ------------------ Bitacora (en prueba)---------------- */

define('TBL_BITACORA', 'ws_bitacora');

define('IMPACTO_ALTO', 'alto');
define('IMPACTO_MEDIO', 'medio');
define('IMPACTO_BAJO', 'bajo');

/* ------------------ Acciones Global (en prueba)---------------- */

define('TBL_ACCION', 'ws_accion');
define('TBL_FLUJO_ACCION', 'ws_flujo_accion');

define('ACCION_CREAR', 1);
define('ACCION_EDITAR', 2);
define('ACCION_ELIMINAR', 3);
define('ACCION_REVISAR', 4);
define('ACCION_APROBAR', 5);
define('ACCION_RECHAZAR', 6);
define('ACCION_ANULAR', 7);
define('ACCION_INGRESAR', 8);
define('ACCION_ARCHIVAR', 9);
define('ACCION_RESTAURAR', 10);
define('ACCION_FINALIZAR', 11);
define('ACCION_DESCARGAR', 12);
define('ACCION_VER', 13);
define('ACCION_REEMPLAZAR', 14);

/* ------------------ Estados Global (en prueba)---------------- */

define('TBL_ESTADO', 'ws_estado');
define('TBL_ESTADO_MODULO', 'ws_estado_ws_modulo');

define('ESTADO_REGISTRADO', 1);
define('ESTADO_INGRESADO', 2);
define('ESTADO_APROBADO', 3);
define('ESTADO_DESAPROBADO', 4);
define('ESTADO_ANULADO', 5);
define('ESTADO_FINALIZADO', 6);
define('ESTADO_ELIMINADO', 7);
define('ESTADO_REVISADO', 8);
define('ESTADO_ACTUALIZADO', 9);
define('ESTADO_REEMPLAZADO', 10);

/* --------------------- Ventas --------------------- */

//tablas del modulo ventas

define('TBL_VENTA_ARCHIVO', 'ws_ventas__archivo');
define('TBL_VENTA_ARCHIVO_PRODUCTO', 'ws_ventas__archivo_producto');
define('TBL_VENTA_ARCHIVO_DOCUMENTO', 'ws_ventas__archivo_documento');
define('TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL', 'ws_ventas__archivo_condicion_adicional');
define('TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL', 'ws_ventas__archivo_condicion_especial');
define('TBL_VENTA_ARCHIVO_VERSION', 'ws_ventas__archivo_version');
define('TBL_VENTA_ARCHIVO_ACCION', 'ws_ventas__archivo_accion');

define('TBL_VENTA_EMPRESA', 'ws_ventas__empresa');
define('TBL_VENTA_EMPRESA_FIRMA_IMAGEN', 'ws_ventas__empresa_firma_imagen');
define('TBL_VENTA_EMPRESA_SELLO_IMAGEN', 'ws_ventas__empresa_sello_imagen');
define('TBL_VENTA_PRODUCTO', 'ws_ventas__producto');
define('TBL_VENTA_PUERTO', 'ws_ventas__puerto');
define('TBL_VENTA_CUENTA', 'ws_ventas__cuenta');
define('TBL_VENTA_INCOTERMINO', 'ws_ventas__incotermino');
define('TBL_VENTA_CONDICION_ADICIONAL', 'ws_ventas__condicion_adicional');
define('TBL_VENTA_CONDICION_ESPECIAL', 'ws_ventas__condicion_especial');
define('TBL_VENTA_DOCUMENTO', 'ws_ventas__documento');
define('TBL_VENTA_RESPONSABLE', 'ws_ventas__responsable');
define('TBL_VENTA_DETALLE', 'ws_ventas__detalle');
define('TBL_VENTA_UNIDAD', 'ws_ventas__unidad');
define('TBL_VENTA_INDICACION', 'ws_ventas__indicacion');
define('TBL_VENTA_COMENTARIO', 'ws_ventas__comentario');
define('TBL_VENTA_IDENTIFICACION', 'ws_ventas__identificacion');
define('TBL_VENTA_DIRECCION', 'ws_ventas__direccion');
define('TBL_VENTA_EMPAQUE', 'ws_ventas__empaque');

define('TBL_VENTA_ORDEN_PRODUCCION', 'ws_ventas__orden_produccion');
define('TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO','ws_ventas__orden_produccion_producto');
define('TBL_VENTA_ORDEN_PRODUCCION_INDICACION','ws_ventas__orden_produccion_indicacion');
define('TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO','ws_ventas__orden_produccion_comentario');
define('TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE', 'ws_ventas__orden_produccion_responsable');
define('TBL_VENTA_ORDEN_PRODUCCION_VERSION', 'ws_ventas__orden_produccion_version');

define('TBL_VENTA_PROGRAMACION', 'ws_ventas__programacion');
define('TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION', 'ws_ventas__programacion_orden_produccion');
define('TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO', 'ws_ventas__programacion_orden_produccion_producto');
define('TBL_VENTA_PROGRAMACION_VERSION', 'ws_ventas__programacion_version');
define('TBL_VENTA_PROGRAMACION_ACCION', 'ws_ventas__programacion_accion');
define('TBL_VENTA_PROGRAMACION_PRODUCTO', 'ws_ventas__programacion_producto');

/* ------------------------------------------------------------------ */

/* -------------------------- Exportaciones ------------------------- */

define('TBL_EXPORTACIONES_NAVE', 'ws_exportaciones__nave');
define('TBL_EXPORTACIONES_AGENTE', 'ws_exportaciones__agente');
define('TBL_EXPORTACIONES_ST', 'ws_exportaciones__st');
define('TBL_EXPORTACIONES_CNTR', 'ws_exportaciones__cntr');
define('TBL_EXPORTACIONES_PAQUETE', 'ws_exportaciones__paquete');
define('TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_VERSION', 'ws_exportaciones__programacion_orden_produccion_version');
define('TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_ACCION', 'ws_exportaciones__programacion_orden_produccion_accion');
define('TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN', 'ws_exportaciones__programacion_orden_produccion_main');
define('TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN_VERSION', 'ws_exportaciones__programacion_orden_produccion_main_version');
define('TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN_PRODUCTO', 'ws_exportaciones__programacion_orden_produccion_main_producto');

/* ------------------------------------------------------------------ */

/* -------------------------- Producción ------------------------- */

define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_VERSION', 'ws_produccion__programacion_orden_produccion_version');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA', 'ws_produccion__programacion_orden_produccion_guia');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO', 'ws_produccion__programacion_orden_produccion_guia_archivo');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO', 'ws_produccion__programacion_orden_produccion_guia_producto');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ACCION', 'ws_produccion__programacion_orden_produccion_guia_accion');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO', 'ws_produccion__programacion_orden_produccion_guia_pre');
define('TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO', 'ws_produccion__programacion_orden_produccion_guia_pre_arc');

/* ------------------------------------------------------------------ */

/* -------------------------- Producción ------------------------- */

define('TBL_DIRECTORIO', 'ws_directorio');

/* ------------------------------------------------------------------ */

/* -------------------------- Planilla ------------------------- */

define('TBL_PLANILLA_REPORTE', 'ws_planillas__reporte');

/* ------------------------------------------------------------------ */

//Comedor
define('TBL_PERSONA_RESERVA_COMEDOR', 'ws_persona_reserva_comedor');
define('TBL_PERSONA_RESERVA_COMEDOR_REPORTES','ws_persona_reserva_comedor_reportes');
define('TBL_PERSONA_RESERVA_COMEDOR_HISTORIAL', 'ws_persona_reserva_comedor_historial');

//Cuentas
define('TBL_CUENTA','ws_cuenta');

//Padron Sunat
define('TBL_PADRON_SUNAT_CONTRIBUYENTE', 'ws_padron_sunat__contribuyente');
define('TBL_PADRON_SUNAT_RETENEDOR', 'ws_padron_sunat__retenedor');
define('TBL_PADRON_SUNAT_PERCEPCION_VENTA_INTERNA', 'ws_padron_sunat__percepcion_venta_interna');
define('TBL_PADRON_SUNAT_PERCEPCION', 'ws_padron_sunat__percepcion');
define('TBL_PADRON_SUNAT_FILE', 'ws_padron_sunat__file');
define('TBL_PADRON_SUNAT_SSCO_RESOLUCIONES', 'ws_padron_sunat__ssco_resoluciones');


//Transportes
define('TBL_TRANSPORTE_CONDUCTOR', 'ws_transporte_conductor');
define('TBL_TRANSPORTE_CONDUCTOR_FILE_ADJUNTO', 'ws_transporte_conductor_file_adjunto');
define('TBL_TRANSPORTE_ACTIVIDAD', 'ws_transporte_actividad');
define('TBL_TRANSPORTE_MARCA', 'ws_transporte_marca');
define('TBL_TRANSPORTE_RUTA', 'ws_transporte_ruta');
define('TBL_TRANSPORTE_TIPO','ws_transporte_tipo');
define('TBL_TRANSPORTE_UNIDAD','ws_transporte_unidad');
define('TBL_TRANSPORTE_UNIDAD_FILE_ADJUNTO','ws_transporte_unidad_file_adjunto');
define('TBL_TRANSPORTE_GESTION','ws_transporte_gestion');
define('TBL_TRANSPORTE_GESTION_HISTORIAL','ws_transporte_gestion_historial');
define('TBL_TRANSPORTE_ASISTENCIA','ws_transporte_asistencia');
define('TBL_TRANSPORTE_ABASTECIMIENTO','ws_transporte_abastecimiento');
define('TBL_TRANSPORTE_GRUPO_RUTA','ws_transporte_grupo_ruta');
define('TBL_TARJETA_TRANSPORTE','ws_tarjeta_transporte');
define('TBL_TRANSPORTE_MAP_IMAGE','ws_transporte_map_image');
define('TBL_TRANSPORTE_MAP_AREA','ws_transporte_map_area');
define('TBL_TRANSPORTE_SEGUIMIENTO_LOCALIZACION','ws_transporte_seguiento_localizacion');
define('TBL_TRANSPORTE_REQUERIMIENTO','ws_transporte_requerimiento');

//componentes
define('TBL_COMPONENTE','ws_componente');
define('TBL_COMPONENTE_ACTIVO', 'ws_componente_activo');
define('TBL_COMPONENTE_ACTIVO_FILE_ADJUNTO', 'ws_componente_activo_file_adjunto');
define('TBL_COMPONENTE_ACTIVO_IMAGE_ADJUNTO', 'ws_componente_activo_image_adjunto');
define('TBL_COMPONENTE_ACTIVO_HISTORIAL', 'ws_componente_activo_historial');
define('TBL_COMPONENTE_ACTIVO_HISTORIAL_FILE_ADJUNTO', 'ws_componente_activo_historial_file_adjunto');
define('TBL_COMPONENTE_ACTIVO_HISTORIAL_IMAGE_ADJUNTO', 'ws_componente_activo_historial_image_adjunto');

// Lista de entidades
define('TBL_ARTICULO', 'ws_articulo');
define('TBL_ARTICULO_CATEGORIA', 'ws_articulo_categoria');
define('TBL_ARTICULO_CATEGORIA_EMPRESA', 'ws_articulo_categoria_ws_empresa');
define('TBL_ARTICULO_FAMILIA', 'ws_articulo_familia');
define('TBL_ARTICULO_FAMILIA_EMPRESA', 'ws_articulo_familia_ws_empresa');
define('TBL_ARTICULO_GRUPO', 'ws_articulo_grupo');
define('TBL_ARTICULO_GRUPO_EMPRESA', 'ws_articulo_grupo_ws_empresa');
define('TBL_ARTICULO_LINEA', 'ws_articulo_linea');
define('TBL_ARTICULO_LINEA_EMPRESA', 'ws_articulo_linea_ws_empresa');
define('TBL_ARTICULO_STOCK', 'ws_articulo_stock');
define('TBL_ARTICULO_STOCK_RESERVA', 'ws_articulo_stock_reserva');
define('TBL_ARTICULO_TIPO', 'ws_articulo_tipo');
define('TBL_ARTICULO_TIPO_EMPRESA', 'ws_articulo_tipo_ws_empresa');
define('TBL_ARTICULO_EMPRESA', 'ws_articulo_ws_empresa');
define('TBL_ARTICULO_PROVEEDOR', 'ws_articulo_ws_proveedor');
define('TBL_ARTICULO_CAMBIO_PRECIO', 'ws_articulo_cambio_precio');
define('TBL_EMPRESA', 'ws_empresa');
define('TBL_EMPRESA_AREA', 'ws_empresa_area');
define('TBL_EMPRESA_CARGO', 'ws_empresa_cargo');
define('TBL_EMPRESA_TIPO_TRABAJADOR', 'ws_empresa_tipo_trabajador');
define('TBL_EMPRESA_ORGANIZACION', 'ws_empresa_organizacion');
define('TBL_EMPRESA_CENTRO_COSTO', 'ws_empresa_centro_costo');
define('TBL_MODULO', 'ws_modulo');
define('TBL_MONEDA', 'ws_moneda');
define('TBL_PERIODO', 'ws_periodo');
define('TBL_PERIODO_SEMANA', 'ws_periodo_semana');
define('TBL_PERIODO_SEMANA_ISO', 'ws_periodo_semana_iso');
define('TBL_PEDIDO', 'ws_pedido');
define('TBL_PEDIDO_DETALLE', 'ws_pedido_detalle');
define('TBL_PEDIDO_DETALLE_ADICIONAL', 'ws_pedido_detalle_adicional');
define('TBL_PEDIDO_DETALLE_PERSONA_DESCUENTO', 'ws_pedido_detalle_persona_descuento');
define('TBL_PEDIDO_ATENCION', 'ws_pedido_atencion');
define('TBL_PEDIDO_ATENCION_DETALLE', 'ws_pedido_atencion_detalle');
define('TBL_PEDIDO_APROBACION', 'ws_pedido_aprobacion');
define('TBL_PEDIDO_SOLICITUD', 'ws_pedido_solicitud');
define('TBL_PEDIDO_SOLICITUD_DETALLE', 'ws_pedido_solicitud_detalle');
define('TBL_PERFIL', 'ws_perfil');
define('TBL_PERFIL_MODULO', 'ws_perfil_ws_modulo');
define('TBL_PERSONA', 'ws_persona');
define('TBL_PERSONA_PERSONA', 'ws_persona_ws_persona');
define('TBL_PERSONA_PERSONA_MODULO', 'ws_persona_ws_persona_ws_modulo');
define('TBL_PERSONA_ESTADO_CIVIL', 'ws_persona_estado_civil');
define('TBL_PERSONA_GENERO', 'ws_persona_genero');
define('TBL_PERSONA_EMPRESA', 'ws_persona_ws_empresa');
define('TBL_PERSONA_EMPRESA_ORGANIZACION', 'ws_persona_ws_empresa_organizacion');
define('TBL_PERSONA_LOCALIDAD', 'ws_persona_ws_localidad');
define('TBL_PERSONA_ASISTENCIA', 'ws_persona_asistencia');
define('TBL_PERSONA_ASISTENCIA_COMISION', 'ws_persona_asistencia_comision');
define('TBL_PERSONA_TARJETA_ASISTENCIA', 'ws_persona_ws_tarjeta_asistencia');
define('TBL_PERSONA_PERMISO', 'ws_persona_permiso');
define('TBL_PERSONA_AGENDA', 'ws_persona_agenda');
define('TBL_PERSONA_AGENDA_INVITADO', 'ws_persona_agenda_invitado');
define('TBL_PERSONA_AGENDA_TAREA', 'ws_persona_agenda_tarea');
define('TBL_PERSONA_ACTIVIDAD', 'ws_persona_actividad');
define('TBL_PERSONA_ACTIVIDAD_ASIGNADO', 'ws_persona_actividad_asignado');
define('TBL_PERSONA_CONCESIONARIO','ws_persona_concesionario');
define('TBL_TARJETA_ASISTENCIA', 'ws_tarjeta_asistencia');
define('TBL_PROVEEDOR', 'ws_proveedor');
define('TBL_PROVEEDOR_EMPRESA', 'ws_proveedor_empresa');
define('TBL_REGISTRY', 'ws_registry');
define('TBL_REQUERIMIENTO', 'ws_requerimiento');
define('TBL_REQUERIMIENTO_DETALLE', 'ws_requerimiento_detalle');
define('TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE', 'ws_requerimiento_detalle_ws_pedido_detalle');
define('TBL_TIPO_DOCUMENTO_COMERCIAL', 'ws_tipo_documento_comercial');
define('TBL_TIPO_DOCUMENTO_IDENTIDAD', 'ws_tipo_documento_identidad');
define('TBL_UNIDAD_MEDIDA', 'ws_unidad_medida');
define('TBL_UNIDAD_MEDIDA_EMPRESA', 'ws_unidad_medida_ws_empresa');
define('TBL_USUARIO', 'ws_usuario');
define('TBL_USUARIO_PERFIL', 'ws_usuario_ws_perfil');
define('TBL_USUARIO_MODULO', 'ws_usuario_ws_modulo');
define('TBL_USUARIO_REGISTRY', 'ws_usuario_ws_registry');
define('TBL_USUARIO_WS_CONEXION', 'ws_usuario_ws_conexion');
define('TBL_USUARIO_TIPO', 'ws_usuario_tipo');
define('TBL_USUARIO_CLAVE_HISTORIAL', 'ws_usuario_clave_historial');
define('TBL_SUCESO', 'ws_suceso');
define('TBL_LOCALIDAD', 'ws_localidad');
define('TBL_CLIENTE', 'ws_cliente');
define('TBL_PLAN_CUENTA_NACIONAL', 'ws_plan_cuenta_nacional');
define('TBL_TIPO_PERMISO', 'ws_tipo_permiso');
define('TBL_TEMA_APP', 'ws_tema_app');
define('TBL_HELPDESK_CATEGORIA', 'ws_helpdesk_categoria');
define('TBL_HELPDESK_INCIDENCIA', 'ws_helpdesk_incidencia');
define('TBL_HELPDESK_INCIDENCIA_ADJUNTO', 'ws_helpdesk_incidencia_adjunto');
define('TBL_HELPDESK_TIPO_ATENCION', 'ws_helpdesk_tipo_atencion');
define('TBL_HELPDESK_ESTADO', 'ws_helpdesk_estado');
define('TBL_HELPDESK_INCIDENCIA_ACCION', 'ws_helpdesk_incidencia_accion');
define('TBL_SERVICIO', 'ws_servicio');
define('TBL_SERVICIO_DETALLE', 'ws_servicio_detalle');
define('TBL_SERVICIO_DETALLE_ADICIONAL', 'ws_servicio_detalle_adicional');
define('TBL_SERVICIO_ACCION', 'ws_servicio_accion');
define('TBL_SERVICIO_CALIFICACION', 'ws_servicio_calificacion');
define('TBL_SERVICIO_TIPO', 'ws_servicio_tipo');
define('TBL_ENTIDAD_FINANCIERA', 'ws_entidad_financiera');
define('TBL_TIPO_CUENTA', 'ws_tipo_cuenta');

// Facturación
define('TBL_FCT_CODIGO_TIPO_OPERACION', 'ws_fct_codigo_tipo_operacion');
define('TBL_FCT_TIPO_DOCUMENTO_IDENTIDAD', 'ws_fct_tipo_documento_identidad');
define('TBL_FCT_TIPO_AFECTACION_IGV', 'ws_fct_tipo_afectacion_igv');
define('TBL_FCT_TIPO_PRECIO_VENTA_UNITARIO', 'ws_fct_tipo_precio_venta_unitario');
define('TBL_FCT_TIPO_TRIBUTO', 'ws_fct_tipo_tributo');
define('TBL_FCT_TIPO_MONEDA', 'ws_fct_tipo_moneda');
define('TBL_FCT_TIPO_MONEDA_CAMBIO', 'ws_fct_tipo_moneda_cambio');
define('TBL_FCT_TIPO_UNIDAD_MEDIDA_COMERCIAL', 'ws_fct_tipo_unidad_medida_comercial');
define('TBL_FCT_CODIGO_PRODUCTO_SUNAT', 'ws_fct_codigo_producto_sunat');
define('TBL_FCT_SERIE', 'ws_fct_serie');
define('TBL_FCT_DOCUMENTO', 'ws_fct_documento');
define('TBL_FCT_DOCUMENTO_SERIE', 'ws_fct_documento_ws_fct_serie');
define('TBL_FCT_DOCUMENTO_DETALLE', 'ws_fct_documento_detalle');
define('TBL_FCT_DOCUMENTO_GUIA', 'ws_fct_documento_guia');
define('TBL_FCT_DOCUMENTO_CERTIFICACION', 'ws_fct_documento_certificacion');
define('TBL_FCT_DOCUMENTO_SUNAT', 'ws_fct_documento_sunat');
define('TBL_FCT_DOCUMENTO_APROBACION', 'ws_fct_documento_aprobacion');
define('TBL_FCT_TIPO_DOCUMENTO', 'ws_fct_tipo_documento');
define('TBL_FCT_TIPO_NOTA_CREDITO', 'ws_fct_tipo_nota_credito_electronica');
define('TBL_FCT_TIPO_NOTA_DEBITO', 'ws_fct_tipo_nota_debito_electronica');
define('TBL_FCT_COMPROBANTE_RETENCION', 'ws_fct_comprobante_retencion');
define('TBL_FCT_COMPROBANTE_RETENCION_DETALLE', 'ws_fct_comprobante_retencion_detalle');
define('TBL_FCT_COMPROBANTE_RETENCION_ENVIO', 'ws_fct_comprobante_retencion_envio');
define('TBL_FCT_COMPROBANTE_RETENCION_ENVIO_DETALLE', 'ws_fct_comprobante_retencion_envio_detalle');
define('TBL_FCT_CODIGO_BIEN_SERVICIO_DETRACCION', 'ws_fct_codigo_bien_servicio_detraccion');
define('TBL_FCT_DOCUMENTO_ANTICIPO', 'ws_fct_documento_anticipo');
define('TBL_FCT_COMUNICACION_BAJA_SUNAT', 'ws_fct_comunicacion_baja_sunat');

// Documentacion
define('TBL_DCN_CLASE_DOCUMENTO', 'ws_dcn_clase_documento');
define('TBL_DCN_TIPO_DOCUMENTO', 'ws_dcn_tipo_documento');
define('TBL_DCN_TIPO_MOTIVO', 'ws_dcn_tipo_motivo');
define('TBL_DCN_TIPO_REMITENTE', 'ws_dcn_tipo_remitente');
define('TBL_DCN_DOCUMENTO', 'ws_dcn_documento');
define('TBL_DCN_DOCUMENTO_TEMPORAL', 'ws_dcn_documento_temporal');
define('TBL_DCN_DOCUMENTO_DETALLE', 'ws_dcn_documento_detalle');
define('TBL_DCN_DOCUMENTO_DETALLE_TEMPORAL', 'ws_dcn_documento_detalle_temporal');
define('TBL_DCN_DOCUMENTO_CARGO', 'ws_dcn_documento_cargo');
define('TBL_DCN_DOCUMENTO_CARGO_DETALLE', 'ws_dcn_documento_cargo_detalle');
define('TBL_DCN_COMPLEMENTO', 'ws_dcn_complemento');
define('TBL_DCN_DOCUMENTO_DCN_COMPLEMENTO', 'ws_dcn_documento_ws_dcn_complemento');
define('TBL_DCN_DOCUMENTO_ACTIVIDAD', 'ws_dcn_documento_actividad');
define('TBL_DCN_DOCUMENTO_REGIMEN', 'ws_dcn_documento_regimen');
define('TBL_DCN_REMITENTE_CUENTA', 'ws_dcn_remitente_cuenta');
define('TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA', 'ws_dcn_documento_ws_dcn_remitente_cuenta');
define('TBL_DCN_DOCUMENTO_SUNAT', 'ws_dcn_documento_sunat');
define('TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL', 'ws_dcn_documento_sunat_temporal');
define('TBL_DCN_TIPO_PAGO', 'ws_dcn_tipo_pago');
define('TBL_DCN_FORMA_PAGO', 'ws_dcn_forma_pago');
define('TBL_DCN_DOCUMENTO_ACCION', 'ws_dcn_documento_accion');
define('TBL_DCN_DOCUMENTO_PAGO', 'ws_dcn_documento_pago');
define('TBL_DCN_DESTINATARIO_CUENTA', 'ws_dcn_destinatario_cuenta');
define('TBL_DCN_DOCUMENTO_CUOTA', 'ws_dcn_documento_cuota');
define('TBL_DCN_DOCUMENTO_CUOTA_ACCION', 'ws_dcn_documento_cuota_accion');
define('TBL_DCN_TIPO_ARCHIVO', 'ws_dcn_tipo_archivo');
define('TBL_DCN_DOCUMENTO_ARCHIVO', 'ws_dcn_documento_archivo');
define('TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL', 'ws_dcn_documento_archivo_temporal');
//agregado nueva tabla
define('TBL_DCN_DOCUMENTO_ORDEN_PAGO', 'ws_orden_pago');
define('TBL_DCN_DOCUMENTO_ORDEN_PAGO_ACCION', 'ws_orden_pago_accion');
define('TBL_DCN_DOCUMENTO_ORDEN_PAGO_TEMPORAL', 'ws_orden_pago_temporal');

define('TBL_DCN_DOCUMENTO_PDF_ARCHIVO', 'ws_dcn_documento_pdf_archivo');
define('TBL_DCN_DOCUMENTO_STARSOFT', 'ws_dcn_documento_starsoft');

define('TBL_DCN_DOCUMENTO_ITEM', 'ws_dcn_documento_item');



// Pagos
define('TBL_PRP_PROGRAMACION', 'ws_prp_programacion');
define('TBL_PRP_PROGRAMACION_DETALLE', 'ws_prp_programacion_detalle');
define('TBL_PRP_PROGRAMACION_DETALLE_PEDIDO', 'ws_prp_programacion_detalle_ws_pedido');
define('TBL_PRP_TIPO_PAGO', 'ws_prp_tipo_pago');
define('TBL_PRP_FORMA_PAGO', 'ws_prp_forma_pago');
define('TBL_PRP_REMITENTE_CUENTA', 'ws_prp_remitente_cuenta');
define('TBL_PRP_PROGRAMACION_DETALLE_PRP_REMITENTE_CUENTA', 'ws_prp_programacion_detalle_ws_prp_remitente_cuenta');
define('TBL_PRP_PROGRAMACION_DETALLE_REGIMEN', 'ws_prp_programacion_detalle_regimen');
define('TBL_PRP_ORDEN_PAGO', 'ws_prp_orden_pago');
define('TBL_PRP_ORDEN_PAGO_DETALLE', 'ws_prp_orden_pago_detalle');
define('TBL_PRP_ORDEN_PAGO_ACCION', 'ws_prp_orden_pago_accion');
define('TBL_PRP_ORDEN_PAGO_ARCHIVO', 'ws_prp_orden_pago_archivo');
define('TBL_PRP_TIPO_PROCESO', 'ws_prp_tipo_proceso');
define('TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO', 'ws_prp_orden_pago_detalle_archivo');

// Fondos
define('TBL_PRIORIDAD', 'ws_prioridad');
define('TBL_FONDO_TIPO', 'ws_fondo_tipo');
define('TBL_FONDO', 'ws_fondo');
define('TBL_FONDO_ARCHIVO', 'ws_fondo_archivo');
define('TBL_FONDO_TEMPORAL', 'ws_fondo_temporal');
define('TBL_FONDO_DETALLE', 'ws_fondo_detalle');
define('TBL_FONDO_ACCION', 'ws_fondo_accion');
define('TBL_FONDO_DETALLE_ACCION', 'ws_fondo_detalle_accion');
define('TBL_FONDO_RENDICION', 'ws_fondo_rendicion');
define('TBL_FONDO_RENDICION_DETALLE', 'ws_fondo_rendicion_detalle');
define('TBL_FONDO_RENDICION_ARCHIVO', 'ws_fondo_rendicion_archivo');

// Encuesta
define('TBL_ENCUESTA', 'ws_encuesta');
define('ENCUESTA_RESPUESTA_ID_SI', 2);
define('ENCUESTA_RESPUESTA_ID_NO', 1);
define('ENCUESTA_RESPUESTA_FORMAT_SI', 'SI');
define('ENCUESTA_RESPUESTA_FORMAT_NO', 'NO');
define('ENCUESTA_ESTADO_ID_NORMAL', 0);
define('ENCUESTA_ESTADO_ID_RIESGO', 1);
define('ENCUESTA_ESTADO_FORMAT_NORMAL', 'NORMAL');
define('ENCUESTA_ESTADO_FORMAT_RIESGO', 'RIESGO');

//Tareas
define('TBL_TAREA', 'ws_tarea');
define('TBL_TAREA_TAG', 'ws_tarea_tag');
define('TBL_TAREA_TIEMPO', 'ws_tarea_tiempo');
define('TBL_TAREA_ARCHIVO_ADJUNTO', 'ws_tarea_archivo_adjunto');

define('TBL_UELMP', 'ws_usuario_empresa_localidad_modulo_permiso');

//Noticias
define('TBL_NOTICIA_DETALLE_USUARIO_LEIDO', 'ws_noticia_detalle_usuario_leido');
define('TBL_NOTICIA_DETALLE_ADJUNTO', 'ws_noticia_detalle_adjunto');
define('TBL_NOTICIA_DETALLE', 'ws_noticia_detalle');
define('TBL_NOTICIA', 'ws_noticia');

//Vistas
define('VIEW_USUARIO_EMPRESA', 'view_usuario_empresa');

// Datos de carga
define('PEDIDO_ITEM_NUEVO_NRO_IMAGENES', 6);
define('PEDIDO_ITEM_NUEVO_NRO_ARCHIVOS', 3);
define('PEDIDO_ITEM_NUEVO_IMAGEN_X_MAX', 1200);

// Definición de estados de pedidos (productos)
define('PEDIDO_ESTADO_REGISTRADO', 'Registrado'); // 0
define('PEDIDO_ESTADO_INGRESADO', 'Ingresado'); // 1
define('PEDIDO_ESTADO_APROBADO', 'Aprobado'); // 2  
define('PEDIDO_ESTADO_ATENCION_PARCIAL', 'Atención parcial'); // 3
define('PEDIDO_ESTADO_ATENDIDO', 'Atendido');  //4

// Definición de estados de pedidos (servicios)
define('SERVICIO_ESTADO_REGISTRADO', 0);
define('SERVICIO_ESTADO_INGRESADO', 1);
define('SERVICIO_ESTADO_APROBADO', 2);
define('SERVICIO_ESTADO_EN_PROCESO', 3);
define('SERVICIO_ESTADO_CONFORME', 4);
define('SERVICIO_ESTADO_DESAPROBADO', 5);
define('SERVICIO_ESTADO_INCONFORME', 6);
//define('SERVICIO_ESTADO_ATENDIDO', 'Atendido'); // 7

// Definición de estados de FONDOS
define('FONDO_ESTADO_ID_FORMATEADO', -1);
define('FONDO_ESTADO_ID_REGISTRADA', 0);
define('FONDO_ESTADO_ID_INGRESADO', 1);
define('FONDO_ESTADO_ID_APROBADO', 2);
define('FONDO_ESTADO_ID_DESAPROBADO', 3);
define('FONDO_ESTADO_ID_EN_PROCESO', 4);
define('FONDO_ESTADO_ID_COMPLETADO', 5);
define('FONDO_ESTADO_ID_CANCELADO', 6);
define('FONDO_ESTADO_ID_SUSTENTADO', 7);

define('FONDO_ESTADO_FORMAT_FORMATEADO', 'FORMATEADO');
define('FONDO_ESTADO_FORMAT_REGISTRADO', 'REGISTRADO');
define('FONDO_ESTADO_FORMAT_INGRESADO', 'INGRESADO');
define('FONDO_ESTADO_FORMAT_APROBADO', 'APROBADO');
define('FONDO_ESTADO_FORMAT_DESAPROBADO', 'DESAPROBADO');
define('FONDO_ESTADO_FORMAT_EN_PROCESO', 'EN PROCESO');
define('FONDO_ESTADO_FORMAT_COMPLETADO', 'COMPLETADO');
define('FONDO_ESTADO_FORMAT_CANCELADO', 'CANCELADO');

// Definición de estados de FONDO DETALLE
define('FONDO_DETALLE_ESTADO_ID_REGISTRADA', 0);
define('FONDO_DETALLE_ESTADO_ID_INGRESADO', 1);
define('FONDO_DETALLE_ESTADO_ID_APROBADO', 2);
define('FONDO_DETALLE_ESTADO_ID_DESAPROBADO', 3);
define('FONDO_DETALLE_ESTADO_ID_EN_PROCESO', 4);
define('FONDO_DETALLE_ESTADO_ID_COMPLETADO', 5);
define('FONDO_DETALLE_ESTADO_ID_CANCELADO', 6);

define('FONDO_DETALLE_ESTADO_FORMAT_REGISTRADA', 'REGISTRADO');
define('FONDO_DETALLE_ESTADO_FORMAT_INGRESADO', 'INGRESADO');
define('FONDO_DETALLE_ESTADO_FORMAT_APROBADO', 'APROBADO');
define('FONDO_DETALLE_ESTADO_FORMAT_DESAPROBADO', 'DESAPROBADO');
define('FONDO_DETALLE_ESTADO_FORMAT_EN_PROCESO', 'EN PROCESO');
define('FONDO_DETALLE_ESTADO_FORMAT_COMPLETADO', 'COMPLETADO');
define('FONDO_DETALLE_ESTADO_FORMAT_CANCELADO', 'CANCELADO');

// Definición de estados de FONDO RENDICION
define('FONDO_RENDICION_ESTADO_ID_REGISTRADO', 0);
define('FONDO_RENDICION_ESTADO_ID_ENTREGADO', 1);
define('FONDO_RENDICION_ESTADO_ID_EN_PROCESO', 2);
define('FONDO_RENDICION_ESTADO_ID_COMPLETADO', 3);
define('FONDO_RENDICION_ESTADO_ID_CANCELADO', 4);

define('FONDO_RENDICION_ESTADO_FORMAT_REGISTRADO', 'REGISTRADO');
define('FONDO_RENDICION_ESTADO_FORMAT_ENTREGADO', 'ENTREGADO');
define('FONDO_RENDICION_ESTADO_FORMAT_EN_PROCESO', 'EN PROCESO');
define('FONDO_RENDICION_ESTADO_FORMAT_COMPLETADO', 'COMPLETADO');
define('FONDO_RENDICION_ESTADO_FORMAT_CANCELADO', 'CANCELADO');

// Definición de estados de FONDO RENDICION_DETALLE
define('FONDO_RENDICION_DETALLE_ESTADO_ID_REGISTRADO', 0);
define('FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO', 1);
define('FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO', 2);
define('FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO', 3);
define('FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO', 4);

define('FONDO_RENDICION_DETALLE_ESTADO_FORMAT_REGISTRADO', 'REGISTRADO');
define('FONDO_RENDICION_DETALLE_ESTADO_FORMAT_ENTREGADO', 'ENTREGADO');
define('FONDO_RENDICION_DETALLE_ESTADO_FORMAT_EN_PROCESO', 'EN PROCESO');
define('FONDO_RENDICION_DETALLE_ESTADO_FORMAT_COMPLETADO', 'COMPLETADO');
define('FONDO_RENDICION_DETALLE_ESTADO_FORMAT_CANCELADO', 'CANCELADO');

// Definicion de estados de DOCUMENTOS
define('DCN_DOCUMENTO_ESTADO_ID_FORMATEADO', -1);
define('DCN_DOCUMENTO_ESTADO_ID_REGISTRADO', 0);
define('DCN_DOCUMENTO_ESTADO_ID_INGRESADO', 1);
define('DCN_DOCUMENTO_ESTADO_ID_APROBADO', 2);
define('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO', 3);
define('DCN_DOCUMENTO_ESTADO_ID_VERIFICADO', 4);
define('DCN_DOCUMENTO_ESTADO_ID_ANULADO', 5);
define('DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO', 6);
define('DCN_DOCUMENTO_ESTADO_ID_CANCELADO', 7);
define('DCN_DOCUMENTO_ESTADO_ID_EJECUTADO', 8);
define('DCN_DOCUMENTO_ESTADO_ID_PAGADO', 9);
define('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS', 10);
define('DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO', 11);
define('DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM', 12);
define('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM', 13);
define('DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO', 14);
define('DCN_DOCUMENTO_ESTADO_ID_APLICADO', 15);
define('DCN_DOCUMENTO_ESTADO_ID_BLOQUEO', 16);
define('DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO', 17);
define('DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO', 18);
define('DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL', 19);

define('DCN_DOCUMENTO_ESTADO_FORMAT_FORMATEADO', 'FORMATEADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO', 'REGISTRADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO', 'INGRESADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO', 'APROBADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO', 'DESAPROBADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO', 'VERIFICADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO', 'ANULADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO', 'PROGRAMADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO', 'CANCELADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO', 'EJECUTADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO', 'PAGADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS', 'EN CUOTAS');
define('DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO', 'REPROGRAMADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM', 'APROBADO-ADM');
define('DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM', 'DESAPROBADO-ADM');
define('DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO', 'ANULADO NC');
define('DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO', 'APLICADO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_BLOQUEO', 'BLOQUEO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_DESBLOQUEO', 'DESBLOQUEO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_COMPLETO', 'APL. COMPLETO');
define('DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_PARCIAL', 'APL. PARCIAL');

// Definicion de estados de ORDENES
define('DCN_ORDEN_ESTADO_ID_REGISTRADO', 0);
define('DCN_ORDEN_ESTADO_ID_INGRESADO', 1);
define('DCN_ORDEN_ESTADO_ID_APROBADO', 2);
define('DCN_ORDEN_ESTADO_ID_DESAPROBADO', 3);
define('DCN_ORDEN_ESTADO_ID_VERIFICADO', 4);
define('DCN_ORDEN_ESTADO_ID_ANULADO', 5);
define('DCN_ORDEN_ESTADO_ID_PROGRAMADO', 6);
define('DCN_ORDEN_ESTADO_ID_CANCELADO', 7);
define('DCN_ORDEN_ESTADO_ID_EJECUTADO', 8);
define('DCN_ORDEN_ESTADO_ID_PAGADO', 9);
define('DCN_ORDEN_ESTADO_ID_EN_CUOTAS', 10);
define('DCN_ORDEN_ESTADO_ID_REPROGRAMADO', 11);
define('DCN_ORDEN_ESTADO_ID_APROBADO_ADM', 12);
define('DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM', 13);
define('DCN_ORDEN_ESTADO_ID_ANULADO_NOTA_CREDITO', 14);
define('DCN_ORDEN_ESTADO_ID_APLICADO', 15);
define('DCN_ORDEN_ESTADO_ID_APLICADO_COMPLETO', 18);
define('DCN_ORDEN_ESTADO_ID_APLICADO_PARCIAL', 19);


define('DCN_ORDEN_ESTADO_FORMAT_REGISTRADO', 'O.REGISTRADO');
define('DCN_ORDEN_ESTADO_FORMAT_INGRESADO', 'O.INGRESADO');
define('DCN_ORDEN_ESTADO_FORMAT_APROBADO', 'O.APROBADO');
define('DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO', 'O.DESAPROBADO');
define('DCN_ORDEN_ESTADO_FORMAT_VERIFICADO', 'O.VERIFICADO');
define('DCN_ORDEN_ESTADO_FORMAT_ANULADO', 'O.ANULADO');
define('DCN_ORDEN_ESTADO_FORMAT_PROGRAMADO', 'O.PROGRAMADO');
define('DCN_ORDEN_ESTADO_FORMAT_CANCELADO', 'O.CANCELADO');
define('DCN_ORDEN_ESTADO_FORMAT_EJECUTADO', 'O.EJECUTADO');
define('DCN_ORDEN_ESTADO_FORMAT_PAGADO', 'O.PAGADO');
define('DCN_ORDEN_ESTADO_FORMAT_EN_CUOTAS', 'O.EN CUOTAS');
define('DCN_ORDEN_ESTADO_FORMAT_REPROGRAMADO', 'O.REPROGRAMADO');
define('DCN_ORDEN_ESTADO_FORMAT_APROBADO_ADM', 'O.APROBADO-ADM');
define('DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO_ADM', 'O.DESAPROBADO-ADM');
define('DCN_ORDEN_ESTADO_FORMAT_ANULADO_NOTA_CREDITO', 'O.ANULADO NC');
define('DCN_ORDEN_ESTADO_FORMAT_APLICADO', 'O.APLICADO');
define('DCN_ORDEN_ESTADO_FORMAT_APLICADO_COMPLETO', 'O.APL.COMPLETO');
define('DCN_ORDEN_ESTADO_FORMAT_APLICADO_PARCIAL', 'O.APL.PARCIAL');


// Definición de situaciones de DOCUMENTOS
define('DCN_DOCUMENTO_SITUACION_TENENCIA', 1);
define('DCN_DOCUMENTO_SITUACION_DERIVADO', 2);

// Definición de estados para CUOTAS DE DOCUMENTOS
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO', 0);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO', 1);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO', 2);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO', 3);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO', 4);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO', 5);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO', 6);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO', 7);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_EJECUTADO', 8);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO', 9);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO', 11);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM', 12);
define('DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM', 13);

define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REGISTRADO', 'C. REGISTRADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_INGRESADO', 'C. INGRESADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO', 'C. APROBADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO', 'C. DESAPROBADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_VERIFICADO', 'C. VERIFICADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_ANULADO', 'C. ANULADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO', 'C. PROGRAMADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_CANCELADO', 'C. CANCELADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_EJECUTADO', 'C. EJECUTADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PAGADO', 'C. PAGADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REPROGRAMADO', 'C. REPROGRAMADA');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO_ADM', 'C. APROBADA_ADM');
define('DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO_ADM', 'C. DESAPROBADA_ADM');

// Definición de estados de la sunat para DOCUMENTOS
define('DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE', 0); // NO EXISTE: Cuando el documento no ha sido informado
define('DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO', 1); // ACEPTADO: Cuando el documento está aceptado
define('DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO', 2); // ANULADO: Cuando el documento tiene una comunicación de baja
define('DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO', 3); // AUTORIZADO: Cuando el documento tiene autorización de imprenta
define('DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO', 4);  // NO AUTORIZADO: Cuando el documento no tiene autorización de imprenta

define('DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE', 'NO EXISTE');
define('DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO', 'ACEPTADO');
define('DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO', 'ANULADO');
define('DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO', 'AUTORIZADO');
define('DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO', 'NO AUTORIZADO');

// Definición de estados para CARGO DE DOCUMENTOS
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_REGISTRADO', 0);
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO', 1);
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO', 2);
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_RECHAZADO', 3);
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_CANCELADO', 4);
define('DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO_PARCIAL', 5);

define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO', 'Registrado');
define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_ENVIADO', 'Enviado');
define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO', 'Recepcionado');
define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECHAZADO', 'Rechazado');
define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_CANCELADO', 'Cancelado');
define('DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO_PARCIAL', 'Recepcionado parcial');

// Definición de estados para DETALLE DE CARGO DE DOCUMENTOS
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_REGISTRADO', 0);
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_ENVIADO', 1);
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_RECEPCIONADO', 2);
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_RECHAZADO', 3);
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_CANCELADO', 4);

define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_REGISTRADO', 'Registrado');
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_ENVIADO', 'Enviado');
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_RECEPCIONADO', 'Recepcionado');
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_RECHAZADO', 'Rechazado');
define('DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_CANCELADO', 'Cancelado');

// Definición de estados para PROGRAMACIÓN
define('DCN_DOCUMENTO_PROGRAMACION_ID_REGISTRADO', 1);
define('DCN_DOCUMENTO_PROGRAMACION_ID_EN_PROCESO', 2);
define('DCN_DOCUMENTO_PROGRAMACION_ID_COMPLETADO', 3);

define('DCN_DOCUMENTO_PROGRAMACION_FORMAT_REGISTRADO', 'REGISTRADO');
define('DCN_DOCUMENTO_PROGRAMACION_FORMAT_EN_PROCESO', 'EN PROCESO');
define('DCN_DOCUMENTO_PROGRAMACION_FORMAT_COMPLETADO', 'COMPLETADO');

// Definición de estados para PROGRAMACIÓN DETALLE
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE', 0);
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_EN_PROCESO', 1);
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO', 2);
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO', 3);

define('DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PENDIENTE', 'Pendiente');
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_EN_PROCESO', 'En proceso');
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PAGADO', 'Pagado');
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_REPROGRAMADO', 'Reprogramado');

define('DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_FUERA_ORDEN_PAGO', 1);
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_PROCESO_ORDEN_PAGO', 2);
define('DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_DENTRO_ORDEN_PAGO', 3);


// Definición de estados para ORDEN DE PAGO
define('PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO', 0);
define('PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO', 1);
define('PRP_ORDEN_PAGO_ESTADO_ID_APROBADO', 2);
define('PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO', 3);
define('PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO', 4);
define('PRP_ORDEN_PAGO_ESTADO_ID_PAGADO', 5);

define('PRP_ORDEN_PAGO_ESTADO_FORMAT_REGISTRADO', 'REGISTRADO');
define('PRP_ORDEN_PAGO_ESTADO_FORMAT_INGRESADO', 'INGRESADO');
define('PRP_ORDEN_PAGO_ESTADO_FORMAT_APROBADO', 'APROBADO');
define('PRP_ORDEN_PAGO_ESTADO_FORMAT_DESAPROBADO', 'DESAPROBADO');
define('PRP_ORDEN_PAGO_ESTADO_FORMAT_EJECUTADO', 'EJECUTADO');
define('PRP_ORDEN_PAGO_ESTADO_FORMAT_PAGADO', 'PAGADO');

// Definición de estados para ORDEN DE PAGO DETALLE
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_REGISTRADO', 0);
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_INGRESADO', 1);
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_APROBADO', 2);
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_DESAPROBADO', 3);
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_EJECUTADO', 4);
define('PRP_ORDEN_PAGO_ITEM_ESTADO_ID_PAGADO', 5);

define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_REGISTRADO', 'IT. REGISTRADO');
define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_INGRESADO', 'IT. INGRESADO');
define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_APROBADO', 'IT. APROBADO');
define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_DESAPROBADO', 'IT. DESAPROBADO');
define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_EJECUTADO', 'IT. EJECUTADO');
define('PRP_ORDEN_PAGO_ITEM_ESTADO_FORMAT_PAGADO', 'IT. PAGADO');

//Definición de estados para TAREAS
define('TAREA_ESTADO_ID_REGISTRADO', 0);
define('TAREA_ESTADO_ID_COMPLETADO', 1);

define('TAREA_ESTADO_FORMAT_REGISTRADO', 'PENDIENTE');
define('TAREA_ESTADO_FORMAT_COMPLETADO', 'COMPLETADO');

// Definición de el id de viajes por comisión
define('ID_VIAJE_COMISION', 6);

// Definición de el id de tipo moneda por defecto
define('ID_TIPO_MONEDA_POR_DEFECTO', 1); // 1:PEN:SOLES:S/

// Namespaces SUNAT
define('CBC', '{urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2}');
define('CAC', '{urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2}');
define('nDS', '{http://www.w3.org/2000/09/xmldsig#}');
define('EXT', '{urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2}');
define('SAC', '{urn:sunat:names:specification:ubl:peru:schema:xsd:SunatAggregateComponents-1}');
define('CCTS', '{urn:un:unece:uncefact:documentation:2}');
define('QDT', '{urn:oasis:names:specification:ubl:schema:xsd:QualifiedDatatypes-2}');
define('UDT', '{urn:un:unece:uncefact:data:specification:UnqualifiedDataTypesSchemaModule:2}');
define('XSI', '{http://www.w3.org/2001/XMLSchema-instance}');

// Defición de estados de documentos de facturacion
define('FCT_DOCUMENTO_ESTADO_REGISTRADO', 'Registrado'); // 0
define('FCT_DOCUMENTO_ESTADO_INGRESADO', 'Ingresado'); // 1
define('FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL', 'Aprobacion Parcial'); // 2
define('FCT_DOCUMENTO_ESTADO_APROBADO', 'Aprobado'); // 3
define('FCT_DOCUMENTO_ESTADO_ENVIADO', 'Enviado');  // 4
define('FCT_DOCUMENTO_ESTADO_RECHAZADO', 'Rechazado');  // 5
define('FCT_DOCUMENTO_ESTADO_ANULADO', 'Anulado'); // 6

// Defición de ids de documentos adicionales en facturación
define('FCT_ID_GUIA_REMITENTE', 1);
define('FCT_ID_GUIA_TRANSPORTISTA', 2);
define('FCT_ID_OTRO_DOCUMENTO', 3);

// Definición principal de empresas que emitirán comprobantes de pagos electrónicos
define('EMPRESAS_CPE', [19, 20, 31]);
define('EMPRESAS_COMUNES', [19, 20, 31, 11]);




/********** PACIFIC FARMS S.A.C (11) **********/
define('RUC_EMP_11', '20535626988');
// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_11', DATA_DIR . DS . 'documentos' . DS . '11' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_11', DATA_DIR . DS . 'documentos' . DS . '11' . DS . 'files');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_11', DATA_DIR . DS . 'pagos' . DS . '11' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_11', DATA_DIR . DS . 'pagos' . DS . '11' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_11', DATA_DIR . DS . 'pagos' . DS . '11' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_11', DATA_DIR . DS . 'rendiciones' . DS . '11' . DS . 'adjunto');



/********** MAI SHI GROUP S.A.C (19) **********/

// Definición de datos para la certificación
define('RUC_EMP_19', '20509468606');
define('CERT_PRIVATE_PFX_EMP_19', DOC_ROOT . DS . 'cert' . DS . 'Certificado_Sunat_PFX_Mai_Shi_Group_sac.p12');
define('CERT_PRIVATE_PFX_EMP_X_19', DOC_ROOT . DS . 'cert' . DS . 'Certificado_Sunat_PFX_Mai_Shi_Group_sac.pem'); // Certificado sin clave
define('CERT_PRIVATE_PSS_EMP_19', 'sQ24TSPsk4n9PbRF'); // passowrd 2019-2020: qdASqZyrNezwQzUw // Password certificado 2018 : tg8ux35W2ATzuxfJ
define('CERT_HAS_PASS_EMP_19', TRUE);

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos
define('DIR_FACTURACION_EMP_SEND_19', DATA_DIR . DS . 'facturacion' . DS . '19' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_19', DATA_DIR . DS . 'facturacion' . DS . '19' . DS . 'resp');

// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_19', DATA_DIR . DS . 'documentos' . DS . '19' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_19', DATA_DIR . DS . 'documentos' . DS . '19' . DS . 'files');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_19', DATA_DIR . DS . 'pagos' . DS . '19' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_19', DATA_DIR . DS . 'pagos' . DS . '19' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_19', DATA_DIR . DS . 'pagos' . DS . '19' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_19', DATA_DIR . DS . 'rendiciones' . DS . '19' . DS . 'adjunto');

// Credenciales
//define('SUNAT_USER_EMP_19', 'MODDATOS'); // FACT3LEC - USGENER1
//define('SUNAT_PASS_EMP_19', 'moddatos'); // L8HNYwU2
//define('EFACT_PASS_EMP_PRUEBA_19', 'ioYVFKXvgf'); // Cuando se hacen envíos al ambiente de pruebas
//define('EFACT_PASS_EMP_PRODUCCION_19', 'EjuZjv56fl'); // Cuando se hacen envíos al ambiente de producción
//define('SUNAT_URL_CONSULTA_19', 'http://cde.maishigroup.com:8888');
//define('SUNAT_AUTORIZACION_RESOLUCION_19', '5465465465/SUNAT');



/********** PACIFIC FREEZING COMPANY S.A.C (20) **********/

// Defición de datos para certificación
define('RUC_EMP_20', '20305673669');
define('CERT_PRIVATE_PFX_EMP_20', DOC_ROOT . DS . 'cert' . DS . 'Certificado_Sunat_P12_Pacific_Freezing_sac.p12');
define('CERT_PRIVATE_PFX_EMP_X_20', DOC_ROOT . DS . 'cert' . DS . 'Certificado_Sunat_P12_Pacific_Freezing_sac.pem'); // Certificado sin clave
define('CERT_PRIVATE_PSS_EMP_20', 'vtdpT8zjExZaBumM'); // Password certificado 2017 : IUY7654RFGV - Password certificado 2018 : zVi3LbHursU2Lbuy
define('CERT_HAS_PASS_EMP_20', TRUE);

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos en el módulo de facturación
define('DIR_FACTURACION_EMP_SEND_20', DATA_DIR . DS . 'facturacion' . DS . '20' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_20', DATA_DIR . DS . 'facturacion' . DS . '20' . DS . 'resp');

// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_20', DATA_DIR . DS . 'documentos' . DS . '20' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_20', DATA_DIR . DS . 'documentos' . DS . '20' . DS . 'files');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_20', DATA_DIR . DS . 'pagos' . DS . '20' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_20', DATA_DIR . DS . 'pagos' . DS . '20' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_20', DATA_DIR . DS . 'pagos' . DS . '20' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_20', DATA_DIR . DS . 'rendiciones' . DS . '20' . DS . 'adjunto');

// Ruta de almacenamiento de archivos temporales
define('DIR_DOCUMENTOS_FILES_TMP', DATA_DIR . DS . 'documentos' . DS . 'tmp');
//define('DIR_FONDOS_FILES_TMP', DATA_DIR . DS . 'fondos' . DS . 'tmp');
define('DIR_FONDOS_FILES_TMP', '/home/www/erp/data/tmp');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_TMP', DATA_DIR . DS . 'pagos' . DS . 'tmp' . DS . 'comprobantes');
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP', DATA_DIR . DS . 'pagos' . DS . 'tmp' . DS . 'vouchers');
define('DIR_RENDICIONES_FILES_TMP', DATA_DIR . DS . 'rendiciones' . DS . 'tmp');

// Credenciales
//define('SUNAT_USER_EMP_20', 'MODDATOS'); // CESAR000
//define('SUNAT_PASS_EMP_20', 'moddatos'); // factel3c
//define('EFACT_PASS_EMP_PRUEBA_20', 'cyqyRJrNSM'); // Cuando se hacen envíos al ambiente de pruebas
//define('EFACT_PASS_EMP_PRODUCCION_20', '9AR2tJgv27'); // Cuando se hacen envíos al ambiente de producción
//define('SUNAT_URL_CONSULTA_20', 'http://cde.pacificfreezing.pe:8888');
//define('SUNAT_AUTORIZACION_RESOLUCION_20', '8989789789/SUNAT');

/********** GLOBAL OCEAN SAC (38) **********/

define('RUC_EMP_38', '20524087848');

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos en el módulo de facturación
define('DIR_FACTURACION_EMP_SEND_38', DATA_DIR . DS . 'facturacion' . DS . '38' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_38', DATA_DIR . DS . 'facturacion' . DS . '38' . DS . 'resp');

// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_38', DATA_DIR . DS . 'documentos' . DS . '38' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_38', DATA_DIR . DS . 'documentos' . DS . '38' . DS . 'files');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_38', DATA_DIR . DS . 'pagos' . DS . '38' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_38', DATA_DIR . DS . 'pagos' . DS . '38' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_38', DATA_DIR . DS . 'pagos' . DS . '38' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_38', DATA_DIR . DS . 'rendiciones' . DS . '38' . DS . 'adjunto');


/********** MARCAMPO S.A.C (39) **********/

//Definicion de la ruta para los pdf generados de los documentos //
define('DIR_DOCUMENTOS_EMP_PDF_11', DATA_DIR . DS . 'documentos' . DS . '11' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_19', DATA_DIR . DS . 'documentos' . DS . '19' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_20', DATA_DIR . DS . 'documentos' . DS . '20' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_31', DATA_DIR . DS . 'documentos' . DS . '31' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_38', DATA_DIR . DS . 'documentos' . DS . '38' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_39', DATA_DIR . DS . 'documentos' . DS . '39' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_42', DATA_DIR . DS . 'documentos' . DS . '42' . DS . 'pdf');
define('DIR_DOCUMENTOS_EMP_PDF_43', DATA_DIR . DS . 'documentos' . DS . '43' . DS . 'pdf');


// Defición de datos para certificación
define('RUC_EMP_39', '20607097209');

// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_39', DATA_DIR . DS . 'documentos' . DS . '39' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_39', DATA_DIR . DS . 'documentos' . DS . '39' . DS . 'files');

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos en el módulo de facturación
define('DIR_FACTURACION_EMP_SEND_39', DATA_DIR . DS . 'facturacion' . DS . '39' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_39', DATA_DIR . DS . 'facturacion' . DS . '39' . DS . 'resp');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_39', DATA_DIR . DS . 'pagos' . DS . '39' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_39', DATA_DIR . DS . 'pagos' . DS . '39' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_39', DATA_DIR . DS . 'pagos' . DS . '39' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_39', DATA_DIR . DS . 'rendiciones' . DS . '39' . DS . 'adjunto');




/********** PROVEEDORA DE SERVICIOS WAKA S.A.C (31) **********/

// Defición de datos para certificación
define('RUC_EMP_31', '20600866932');
//define('CERT_PRIVATE_PFX_EMP_31', DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_P12_Proveedora_Servicios_Waka_sac.p12');
//define('CERT_PRIVATE_PFX_EMP_X_31', DOC_ROOT.DS.'cert'.DS.'Certificado_Sunat_P12_Proveedora_Servicios_Waka_sac.pem'); // Certificado sin clave
//define('CERT_PRIVATE_PSS_EMP_31', '3ukWC4RVu2ebPhyU');
define('CERT_PRIVATE_PFX_EMP_31', DOC_ROOT . DS . 'cert' . DS . 'Certificado_Sunat_P12_Proveedora_Servicios_Waka_sac_16-11-2020.p12'); // Certificado actualizado 20/11/2020
define('CERT_PRIVATE_PSS_EMP_31', 'tpHwYZ2UVbhm7ebg'); // Certificado actualizado 20/11/2020
define('CERT_HAS_PASS_EMP_31', TRUE);

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos
define('DIR_FACTURACION_EMP_SEND_31', DATA_DIR . DS . 'facturacion' . DS . '31' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_31', DATA_DIR . DS . 'facturacion' . DS . '31' . DS . 'resp');

// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_31', DATA_DIR . DS . 'documentos' . DS . '31' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_31', DATA_DIR . DS . 'documentos' . DS . '31' . DS . 'files');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_31', DATA_DIR . DS . 'pagos' . DS . '31' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_31', DATA_DIR . DS . 'pagos' . DS . '31' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_31', DATA_DIR . DS . 'pagos' . DS . '31' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_31', DATA_DIR . DS . 'rendiciones' . DS . '31' . DS . 'adjunto');

// Credenciales
//define('SUNAT_USER_EMP_31', 'MODDATOS'); // FACTURA1
//define('SUNAT_PASS_EMP_31', 'moddatos'); // 89provWAKA
//define('EFACT_PASS_EMP_PRUEBA_31', 'XAqL3YXjiK'); // Cuando se hacen envíos al ambiente de pruebas
//define('EFACT_PASS_EMP_PRODUCCION_31', 'Hv1MIpC21N'); // Cuando se hacen envíos al ambiente de producción
//define('SUNAT_URL_CONSULTA_31', 'http://cde.pswaka.com:8888');
//define('SUNAT_AUTORIZACION_RESOLUCION_31', '155-2017/SUNAT');


/********** MARCAMPO S.A.C 2022 (42) **********/
// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_42', DATA_DIR . DS . 'documentos' . DS . '42' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_42', DATA_DIR . DS . 'documentos' . DS . '42' . DS . 'files');

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos en el módulo de facturación
define('DIR_FACTURACION_EMP_SEND_42', DATA_DIR . DS . 'facturacion' . DS . '42' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_42', DATA_DIR . DS . 'facturacion' . DS . '42' . DS . 'resp');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_42', DATA_DIR . DS . 'pagos' . DS . '42' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_42', DATA_DIR . DS . 'pagos' . DS . '42' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_42', DATA_DIR . DS . 'pagos' . DS . '42' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_42', DATA_DIR . DS . 'rendiciones' . DS . '42' . DS . 'adjunto');

/********** PACIFIC FARMS S.A.C 2022 (43) **********/
// Rutas de almacenamiento de XML y CDR en el módulo de documentos
define('DIR_DOCUMENTOS_EMP_ADJUNTO_43', DATA_DIR . DS . 'documentos' . DS . '43' . DS . 'adjunto');
define('DIR_DOCUMENTOS_EMP_FILES_43', DATA_DIR . DS . 'documentos' . DS . '43' . DS . 'files');

// Rutas de almacenamiento de envío y respuesta de documentos electrónicos en el módulo de facturación
define('DIR_FACTURACION_EMP_SEND_43', DATA_DIR . DS . 'facturacion' . DS . '43' . DS . 'send');
define('DIR_FACTURACION_EMP_RESP_43', DATA_DIR . DS . 'facturacion' . DS . '43' . DS . 'resp');

// Ruta de almacenamiento de archivos .txt y comprobantes de pago masivo de proveedores
define('DIR_PAGOS_ORDENES_PAGO_TXT_43', DATA_DIR . DS . 'pagos' . DS . '43' . DS . 'txt');
define('DIR_PAGOS_ORDENES_PAGO_COMPROBANTES_43', DATA_DIR . DS . 'pagos' . DS . '43' . DS . 'comprobantes');

// Ruta de almacenamiento de vouchers de pago
define('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_43', DATA_DIR . DS . 'pagos' . DS . '43' . DS . 'vouchers');

// Ruta de almacenamiento de rendiciones
define('DIR_RENDICIONES_EMP_ADJUNTO_43', DATA_DIR . DS . 'rendiciones' . DS . '43' . DS . 'adjunto');


// Definición de códigos de documento para sunat
define('SUNAT_COD_FACTURA', '01');
define('SUNAT_COD_BOLETA', '03');
define('SUNAT_COD_NOTA_CREDITO', '07');
define('SUNAT_COD_NOTA_DEBITO', '08');
define('SUNAT_COD_RECIBO_X_HONORARIO', 'R1');

define('SUNAT_SEND_PRODUCCION_MODE', true); //false: cuando esta en prueba

// Rutas de envío a EFACT
//define('EFACT_URL_WEBSERVICES_PRUEBA', 'https://ose-gw1.efact.pe/ol-ti-itcpe/billService?wsdl'); // Cuando se hacen envíos al ambiente de pruebas
//define('EFACT_URL_WEBSERVICES_PRODUCCION', 'https://ose.efact.pe/ol-ti-itcpe/billService'); // Cuando se hacen envíos al ambiente de producción

// Rutas de envio a sunat
//define('APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID', 'c2a3d133-2dfc-413b-a8a1-1431967c59a4'); // viejo
define('APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID', '1c8bfc3f-6683-4aa3-8fb3-5dda119eb9a1'); // nuevo
//define('APP_CONSULTA_VALIDEZ_CPE_CLIENT_SECRET', '6SmuinhUAR0AKxrwEPRR4A=='); // viejo
define('APP_CONSULTA_VALIDEZ_CPE_CLIENT_SECRET', 'DNLyhDrpufdCCRlScGbetg=='); // nuevo
define('APP_CONSULTA_VALIDEZ_CPE_TOKEN', '');
define('SUNAT_URL_API_GENERAR_TOKEN', 'https://api-seguridad.sunat.gob.pe/v1/clientesextranet/');
//define('SUNAT_URL_WEBSERVICES', 'https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService?wsdl'); //cuando es prueba
//define('SUNAT_URL_WEBSERVICES_POST', 'https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService'); //cuando es prueba
//define('SUNAT_URL_WEBSERVICES', 'https://www.sunat.gob.pe/ol-ti-itcpgem-sqa/billService?wsdl'); //cuando es homologación

define('SUNAT_URL_WEBSERVICES', 'https://e-factura.sunat.gob.pe/ol-ti-itcpfegem/billService?wsdl'); //cuando es produccion
define('SUNAT_URL_WEBSERVICES_POST', 'https://e-factura.sunat.gob.pe/ol-ti-itcpfegem/billService'); //cuando es produccion
define('SUNAT_URL_WEBSERVICES_CONSULT', 'https://e-factura.sunat.gob.pe/ol-it-wsconscpegem/billConsultService?wsdl'); //cuando es prueba
define('SUNAT_URL_WEBSERVICES_CONSULT_POST', 'https://e-factura.sunat.gob.pe/ol-it-wsconscpegem/billConsultService'); //cuando es prueba

define('SUNAT_METHOD_SENDBILL', 'sendBill'); // Cuando son facturas, boletas, notas de credito, debito...
define('SUNAT_METHOD_SUMMARY', 'sendSummary'); // Cuando son resumenes
define('SUNAT_METHOD_STATUS', 'getStatus'); // Cuando se quiere saber el estado

define('SUNAT_PATH_CDR', [
    'CDR'    => [
        'respuesta-ref-id' => 'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:ReferenceID',
        'respuesta-codigo' => 'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:ResponseCode',
        'respuesta-descripcion' => 'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:Description'
    ]
]);

define('EFACT_PATH_CDR', [
    'CDR'    => [
        'respuesta-refid' => 'ApplicationResponse/ns3:DocumentResponse/ns3:Response/ReferenceID',
        'respuesta-codigo' => 'ApplicationResponse/ns3:DocumentResponse/ns3:Response/ResponseCode',
        'respuesta-descripcion' => 'ApplicationResponse/ns3:DocumentResponse/ns3:Response/Description'
    ]
]);

define('SUNAT_DOCUMENTO_ESTADOS', ['0' => 'No enviado', '1' => 'Con excepciones', '2' => 'Con errores', '3' => 'Con observaciones', '4' => 'Enviado', '5' => 'De baja']);

define('SUNAT_TIPOS_GUIA_OTROS', [
    ['id' => '1', 'tipo' => 'Guía remitente', 'codigo' => '09'],
    ['id' => '2', 'tipo' => 'Guía transportista', 'codigo' => '31'],
    ['id' => '3', 'tipo' => 'Otros documentos', 'codigo' => '99']
]);

/*$PATHS = ['CDR'=> ['respuesta-ref-id'=>'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:ReferenceID',
										 'respuesta-codigo'=>'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:ResponseCode',
										 'respuesta-descripcion'=>'ApplicationResponse/cac:DocumentResponse/cac:Response/cbc:Description']
					 ];*/

//rutas para retenciones
define('DIR_FACTURACION_RETENCIONES', DATA_DIR . DS . 'facturacion' . DS . 'retenciones');

// Definición de tipos de usuario
define('ID_USUARIO_BASICO', '0');
define('ID_USUARIO_RECEPCIONISTA', '1');
define('ID_USUARIO_OPERADOR', '2');
define('ID_USUARIO_CONTADOR', '3');
define('ID_USUARIO_GERENCIAL', '4');
define('ID_USUARIO_FINANCIERO', '5');
define('ID_USUARIO_ALMACENERO', '6');
define('ID_USUARIO_ADMINISTRADOR_PLANTA', '7');
define('ID_USUARIO_ADMINISTRADOR', '8');


define('ID_USUARIO_BASICO_FORMAT', 'BASICO');
define('ID_USUARIO_RECEPCIONISTA_FORMAT', 'RECEPCIONISTA');
define('ID_USUARIO_OPERADOR_FORMAT', 'OPERADOR');
define('ID_USUARIO_CONTADOR_FORMAT', 'CONTADOR');
define('ID_USUARIO_GERENCIAL_FORMAT', 'GERENCIAL');
define('ID_USUARIO_FINANCIERO_FORMAT', 'FINANCIERO');
define('ID_USUARIO_ALMACENERO_FORMAT', 'ALMACENERO');
define('ID_USUARIO_ADMINISTRADOR_PLANTA_FORMAT', 'ADMINISTRADOR DE PLANTA');
define('ID_USUARIO_ADMINISTRADOR_FORMAT', 'ADMINISTRADOR');
define('ID_USUARIO_ENCARGADO_FORMAT', 'ENCARGADO');
define('ID_USUARIO_SUPERVISOR_FORMAT', 'SUPERVISOR');
define('ID_USUARIO_SUPERVISOR_ADMINISTRADOR_FORMAT', 'SUPERVISOR ADMINISTRADOR');

// Definición de empresas
define('ID_EMPRESA_PACIFIC_FARMS', '11');
define('ID_EMPRESA_MAI_SHI_GROUP', '19');
define('ID_EMPRESA_PACIFIC_FREEZING_COMPANY', '20');
define('ID_EMPRESA_PROVEEDORA_SERVICIO_WAKA', '31');
define('ID_EMPRESA_MARCAMPO', '39');
define('ID_EMPRESA_MARCAMPO_2022', '42');
define('ID_EMPRESA_PACIFIC_FARMS_2022', '43');

// Definición de localidades
define('ID_LOCALIDAD_LIMA', '1');
define('ID_LOCALIDAD_PAITA', '2');
define('ID_LOCALIDAD_SULLANA', '3');
define('ID_LOCALIDAD_CHALACALA', '4');

// Definición de clasificaciones de documentos
define('ID_CLASIFICACION_FINANCIERO', '1');
define('ID_CLASIFICACION_INTERNO', '2');
define('ID_CLASIFICACION_SERVICIOS_PUBLICOS', '3');
define('ID_CLASIFICACION_OTROS', '4');
define('ID_CLASIFICACION_NOTAS', '5');

// Definición de tipos de documentos
define('ID_TIPO_DOC_FACTURA_ELECTRONICA', '1');
define('ID_TIPO_DOC_FACTURA_MANUAL', '2');
define('ID_TIPO_DOC_FACTURA_POR_REGULARIZAR', '3');
define('ID_TIPO_DOC_PLANILLA_MOVILIDAD', '4');
define('ID_TIPO_DOC_RECIBO_INTERNET', '5');
define('ID_TIPO_DOC_RECIBO_LUZ', '6');
define('ID_TIPO_DOC_RECIBO_AGUA', '7');
define('ID_TIPO_DOC_RECIBO_GAS', '8');
define('ID_TIPO_DOC_RECIBO_TELEFONIA', '9');
define('ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO', '10');
define('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO', '11');
define('ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL', '12');
define('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA', '13');
define('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA_POR_REGULARIZAR', '22');
define('ID_TIPO_DOC_OTRO_DOCUMENTO', '14');
define('ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA', '15');
define('ID_TIPO_DOC_NOTA_CREDITO_MANUAL', '16');
define('ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA', '17');
define('ID_TIPO_DOC_NOTA_DEBITO_MANUAL', '18');
define('ID_TIPO_DOC_PLANILLA', '19');
define('ID_TIPO_DOC_TRIBUTO', '20');
define('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO', '21');

// Definición de tipos de archivos en documentos
define('ID_TIPO_ARCHIVO_FACTURA', '1');
define('ID_TIPO_ARCHIVO_BOLETA', '2');
define('ID_TIPO_ARCHIVO_MOVILIDAD', '3');
define('ID_TIPO_ARCHIVO_RECIBO_INTERNET', '4');
define('ID_TIPO_ARCHIVO_RECIBO_LUZ', '5');
define('ID_TIPO_ARCHIVO_RECIBO_AGUA', '6');
define('ID_TIPO_ARCHIVO_RECIBO_GAS', '7');
define('ID_TIPO_ARCHIVO_RECIBO_TELEFONIA', '8');
define('ID_TIPO_ARCHIVO_RECIBO_POR_HONORARIO', '9');
define('ID_TIPO_ARCHIVO_FACTURA_NO_DOMICILIADA', '10');
define('ID_TIPO_ARCHIVO_NOTA_DE_CREDITO', '11');
define('ID_TIPO_ARCHIVO_NOTA_DE_DEBITO', '12');
define('ID_TIPO_ARCHIVO_PLANILLAS', '13');
define('ID_TIPO_ARCHIVO_TRIBUTOS', '14');
define('ID_TIPO_ARCHIVO_COMPROBANTE_PAGO_BANCARIO', '15');
define('ID_TIPO_ARCHIVO_ORDEN_DE_COMPRA', '16');
define('ID_TIPO_ARCHIVO_ORDEN_DE_INGRESO', '17');
define('ID_TIPO_ARCHIVO_ORDEN_DE_SERVICIO', '18');
define('ID_TIPO_ARCHIVO_GUIA_DE_REMISION', '19');
define('ID_TIPO_ARCHIVO_GUIA_DE_REMISION_TRANSPORTISTA', '20');
define('ID_TIPO_ARCHIVO_GUIA_DE_REMISION_REMITENTE', '21');
define('ID_TIPO_ARCHIVO_NOTA_DE_INGRESO_COMPRA', '22');
define('ID_TIPO_ARCHIVO_NOTA_DE_INGRESO_SERVICIO', '23');
define('ID_TIPO_ARCHIVO_LETRA', '24');
define('ID_TIPO_ARCHIVO_CONFORMIDAD_DE_SERVICIO', '25');
define('ID_TIPO_ARCHIVO_CONTRATO', '26');
define('ID_TIPO_ARCHIVO_CHEQUE_DIFERIDO', '27');
define('ID_TIPO_ARCHIVO_BILL_OF_LADING', '28');
define('ID_TIPO_ARCHIVO_VOUCHER', '29');
define('ID_TIPO_ARCHIVO_COTIZACION', '30');
define('ID_TIPO_ARCHIVO_OTROS', '31');

// Definición de entidades bancarias
define('ID_BANCO_DE_LA_NACION', '1');
define('ID_BCP', '2');
define('ID_BANBIF', '3');
define('ID_BANCO_FINANCIERO', '4');
define('ID_BBVA_CONTINENTAL', '5');
define('ID_CITIBANK_PERU', '6');
define('ID_INTERBANK', '7');
define('ID_MI_BANCO', '8');
define('ID_SCOTIABANK_PERU', '9');
define('ID_BANCO_GNB_PERU', '10');
define('ID_BANCO_FALABELLA', '11');
define('ID_BANCO_RIPLEY', '12');
define('ID_BANCO_SANTANDER_PERU', '13');
define('ID_BANCO_AZTECA', '14');
define('ID_BANCO_CENCOSUD', '15');
define('ID_ICBC_PERU_BANK', '16');
define('ID_BANCO_DEL_COMERCIO', '17');

// Definición de formas de pago
define('ID_FORMA_PAGO_EFECTIVO', '1');
define('ID_FORMA_PAGO_TRANSFERENCIA', '2');
define('ID_FORMA_PAGO_CHEQUE', '3');

// Definición de tipos de régimen tributarios
define('ID_REGIMEN_DETRACCION', '2');
define('ID_REGIMEN_RETENCION', '3');
define('ID_REGIMEN_PERCEPCION', '4');

//Definición del estado de usuario
define('ID_USUARIO_ESTADO_REGISTRADO', 0);
define('ID_USUARIO_ESTADO_ACTIVO', 1);
define('ID_USUARIO_ESTADO_BLOQUEADO', 2);

//Definición del estado de usuario
define('ID_PERSONA_ESTADO_REGISTRADO', 0);
define('ID_PERSONA_ESTADO_ACTIVO', 1);
define('ID_PERSONA_ESTADO_BLOQUEADO', 2);
define('ID_PERSONA_ESTADO_DE_BAJA', 3);
define('FORMAT_PERSONA_ESTADO_REGISTRADO', 'Registrado');
define('FORMAT_PERSONA_ESTADO_ACTIVO', 'Activo');
define('FORMAT_PERSONA_ESTADO_BLOQUEADO', 'Bloqueado');
define('FORMAT_PERSONA_ESTADO_DE_BAJA', 'De baja');

//Definiión del estado de noticia detalle
define('ID_NOTICIA_DETALLE_ESTADO_REGISTRADO', 0);
define('ID_NOTICIA_DETALLE_ESTADO_ACTIVADO', 1);
define('ID_NOTICIA_DETALLE_ESTADO_TERMINADO', 2);
define('FORMAT_NOTICIA_DETALLE_ESTADO_REGISTRADO', 'Registrado');
define('FORMAT_NOTICIA_DETALLE_ESTADO_ACTIVADO', 'En curso');
define('FORMAT_NOTICIA_DETALLE_ESTADO_TERMINADO', 'Terminado');

//Fecha desde la cual se empieza la validación para cambio de contraseña
define('FECHA_INICIAL', '2022-05-01');
define('DIAS_CAMBIO_CLAVE', 10);

//-----
define('PHALCON_DB_FETCH_ASSOC', 2);
define('PHALCON_DB_FETCH_NUM', 3);
define('PHALCON_DB_FETCH_OBJ', 5);
