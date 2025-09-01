<?php

class Documentos_Fe_Wgt_ContenidoDetalleCuota
{
	public function render()
	{
		$idCuota = $_POST['idCuota'];

		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblDcnDocumentoCuotaAccion = new Documentos_Ds_DcnDocumentoCuotaAccion();

		$rsDcnDocumentoCuotaAcciones = $tblDcnDocumentoCuotaAccion->getAll(['duc_dcc_id' => $idCuota]);

		$listaPersonaAcciones = [];
	
		if(count($rsDcnDocumentoCuotaAcciones) > 0)
		{
			foreach($rsDcnDocumentoCuotaAcciones as $itemAccion)
			{
				$rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['duc_usu_id']);
	
				$rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
				$rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
				$rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
				$rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

				$fechaAccion = new DateTime($itemAccion['duc_fecha_registro'] . ' ' . $itemAccion['duc_hora_registro']);
	          
				$rsPersona['duc_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
				$rsPersona['duc_hora_registro_format'] = $fechaAccion->format('H:i:s');
	
				if($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REGISTRADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_INGRESADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_VERIFICADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_ANULADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_CANCELADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_EJECUTADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_EJECUTADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PAGADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REPROGRAMADO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO_ADM;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO_ADM;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO_NOTA_CREDITO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
				}
				elseif($itemAccion['duc_tipo'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APLICADO)
				{
					$rsPersona['duc_tipo_format'] = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APLICADO;
				}

				if($itemAccion['duc_comentario'] != '')
				{
					$rsPersona['duc_comentario'] = $itemAccion['duc_comentario'];
				}

				$listaPersonaAcciones[] = $rsPersona;
			}
		}

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idCuota = $idCuota;
		$volt->listaPersonaAcciones = $listaPersonaAcciones;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_detalle_cuota.tpl');
	}
}