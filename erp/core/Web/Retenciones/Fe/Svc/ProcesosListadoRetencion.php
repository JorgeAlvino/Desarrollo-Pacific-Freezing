	<?php

	class Retenciones_Fe_Svc_ProcesosListadoRetencion
	{
		public function listadoRetencion()
		{
			$callback = $_GET['callback'];

			if ($_POST['params'] != '') {
				$_SESSION['mod_retenciones']['listado_retencion']['filters'] = $_POST['params'];

				$params = json_decode($_POST['params']);
			}

			$idsTipoDocumento = [1, 3, 4, 6];

			$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
			$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
			$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

			if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
				$rsFctRetencion = $tblFctRetencion->getRetencionesAdministrador($params);
			} else {
				$rsFctRetencion = $tblFctRetencion->getRetencionesOrigen($params);
			}

			$rsFctTipoDocumento = $tblFctTipoDocumento->getAll();
			$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

			$listaRenteciones = array();

			if (count($rsFctRetencion['rs']) > 0) {
				foreach ($rsFctRetencion['rs'] as $item) {
					$estado = '';

					$tool = '<a id="tool' . $item['cre_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['cre_id'] . '">';
					$tool .= '<li class="mdl-menu__item"><a class="LP_lnkVerRentecion" data-idretencion="' . $item['cre_id'] . '" href="#retenciones/ver-retencion/' . $item['cre_id'] . '"><i class="material-icons">assignment</i> <span>Ver Retencion</span></a></li>';
					$tool .= '<li class="mdl-menu__item"><a class="" data-idretencion="' . $item['cre_id'] . '" href="#retenciones/modificar-retencion/' . $item['cre_id'] . '"><i class="material-icons">edit</i> <span>Modificar Retencion</span></a></li>';

					if ($item['cre_estado'] == 0) //registrado
					{
						$estado = 'Registrado';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LR_lnkIngresarRetencion" data-idretencion="' . $item['cre_id'] . '" href="/retenciones/wsg/procesos-listado-retencion/ingresar-retencion"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
					} else {
						$estado = 'Ingresado';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
					}

					$tool .= '<li class="mdl-menu__item"><a class="LR_lnkEliminarRetencion" data-idretencion="' . $item['cre_id'] . '" href="/retenciones/wsg/procesos-listado-retencion/eliminar-retencion"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

					$tool .= '</ul>';

					$tipoMoneda = '';

					foreach ($rsFctTipoMoneda as $itemMoneda) {
						if ($item['cre_tim_id_cambio'] == $itemMoneda['tim_id']) {
							$tipoMoneda = $itemMoneda['tim_codigo'];
						}
					}

					$listaRenteciones[] = [
						'retencion_id' => $item['cre_id'],
						'tool' => $tool,
						'serie' => $item['cre_serie'],
						'numero' => $item['cre_codigo'],
						'fecha_emision' => $item['cre_fecha_emision'],
						'ruc' => $item['cre_cli_nro_documento'],
						'razon_social' => $item['cre_cli_nombre'],
						'tasa_retencion' => $item['cre_tasa_retencion'],
						'regimen' => $item['cre_regimen'],
						'importe_total_retenido' => $item['cre_importe_total_retenido'],
						'importe_total_pagado' => $item['cre_importe_total_pagado'],
						'tipo_moneda' => $tipoMoneda,
						'retencion_estado' => $estado,
						//'retencion_estado' => $item['cre_estado'],
						'fecha_registro' => $item['cre_fecha_registro'],
						'hora_registro' => $item['cre_hora_registro']
					];
				}
			}

			$response = ['data' => $listaRenteciones, 'count' => $rsFctRetencion['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function ingresarRetencion()
		{
			if ($_POST['idRetencion'] != '') {
				$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();

				$tblFctRetencion->actualizarEstado($_POST['idRetencion'], 1);
			}
		}

		public function eliminarRetencion()
		{
			header('Content-Type: application/json');

			if ($_POST['idRetencion'] != '') {
				$tblFctComprobanteRetencion = new Retenciones_Ds_FctComprobanteRetencion();

				$tblFctComprobanteRetencion->update(['cre_eliminado' => 1], ['conditions' => 'cre_id = ?', 'bind' => [$_POST['idRetencion']]]);

				$tblFctComprobanteRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

				$tblFctComprobanteRetencionDetalle->update(['crd_eliminado' => 1], ['conditions' => 'crd_cre_id = ?', 'bind' => [$_POST['idRetencion']]]);

				$tblFctComprobanteRetencionEnvioDetalle = new Retenciones_Ds_FctComprobanteRetencionEnvioDetalle();

				$tblFctComprobanteRetencionEnvioDetalle->update(['cnd_eliminado' => 1], ['conditions' => 'cnd_cre_id = ?', 'bind' => [$_POST['idRetencion']]]);
			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}
	}
