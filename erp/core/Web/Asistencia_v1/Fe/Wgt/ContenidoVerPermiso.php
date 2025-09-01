<?php

class Asistencia_Fe_Wgt_ContenidoVerPermiso
{
	public function render()
	{
		$tblPersona = new Personas_Ds_Persona();
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		$tblTipoPermiso = new Main_Ds_TipoPermiso();

		if ($_POST['idPermiso'] != '') {
			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['idPermiso']]);

			if ($rsPersonaPermiso !== FALSE) {
				$rsTipoPermiso = $tblTipoPermiso->getRow(['tpe_id' => $rsPersonaPermiso['pep_tpe_id']]);

				$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_inicio'] . ' ' . $rsPersonaPermiso['pep_hora_inicio']);
				
				if($fechaInicio){
					$rsPersonaPermiso['fecha_inicio_format'] = $fechaInicio->format('d/m/Y H:i');	
				}else{
					$rsPersonaPermiso['fecha_inicio_format'] = '';
				}
				

				$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_fin'] . ' ' . $rsPersonaPermiso['pep_hora_fin']);
				
				if($fechaFin){
					$rsPersonaPermiso['fecha_fin_format'] = $fechaFin->format('d/m/Y H:i');	
				}else{
					$rsPersonaPermiso['fecha_fin_format'] = '';
				}
				

				$fechaRegistro = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_registro'] . ' ' . $rsPersonaPermiso['pep_hora_registro']);
				$rsPersonaPermiso['fecha_registro_format'] = $fechaRegistro->format('d/m/Y H:i');

				if ($rsPersonaPermiso['pep_fecha_accion'] != '' && $rsPersonaPermiso['pep_hora_accion'] != '') {
					$fechaAccion = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_accion'] . ' ' . $rsPersonaPermiso['pep_hora_accion']);
					$rsPersonaPermiso['fecha_accion_format'] = $fechaAccion->format('d/m/Y H:i');
				}

				if ($rsPersonaPermiso['pep_estado'] == 1) { //ingresado
					$estado = 'Ingresado';
					$hito = HITO_ASISTENCIA_PERMISO_INGRESADO;
				} elseif ($rsPersonaPermiso['pep_estado'] == 2) { //Aprobado
					$estado = 'Aprobado';
					$hito = HITO_ASISTENCIA_PERMISO_APROBADO;
				} elseif ($rsPersonaPermiso['pep_estado'] == 3) { //Denegado
					$estado = 'Denegado';
					$hito = HITO_ASISTENCIA_PERMISO_RECHAZADO;
				} elseif ($rsPersonaPermiso['pep_estado'] == 4) { //Anulado
					$estado = 'Anulado';
					$hito = HITO_ASISTENCIA_PERMISO_ANULADO;
				}

				$rsPersonaPermiso['estado'] = $estado;

				if ($rsPersonaPermiso['pep_ubg_id_origen'] != '' && $rsPersonaPermiso['pep_ubg_id_destino'] != '') {
					$tblUbigeo = new Main_Ds_Ubigeo();

					$rsUbigeoOrigen = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_origen']]);

					if ($rsUbigeoOrigen !== FALSE) {
						$rsPersonaPermiso['pep_ubg_id_origen_format'] = $rsUbigeoOrigen['ubg_nombre'];
					}

					$rsUbigeoDestino = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_destino']]);

					if ($rsUbigeoDestino !== FALSE) {
						$rsPersonaPermiso['pep_ubg_id_destino_format'] = $rsUbigeoDestino['ubg_nombre'];
					}
				}

				//Persona quien registró el permiso
				$rsPersonaRegistro = $tblPersona->getPersonaById($rsPersonaPermiso['pep_prs_id']);
				$rsPersonaRegistro = $rsPersonaRegistro['prs_nombres'] . " " . $rsPersonaRegistro['prs_apellido_paterno'] . " " . $rsPersonaRegistro['prs_apellido_materno'];

				//Perona quien realizó la acción sobre el permiso
				//La persona que realiza la acción no se guarda en el mismo registro del permiso, pero sí se guarda en los sucesos
				//Entonces se buscará ahí a la persona que realizó la acción. Para no estar agregando más código en los otros lados.
				$tblSuceso = new Fw_Ds_Suceso();
				$rsSuceso = $tblSuceso->getRow([
					'suc_proceso_clave' => PROC_ASISTENCIA_PERMISO,
					'suc_hito' => $hito,
					'suc_proceso_valor' => $rsPersonaPermiso['pep_id'],
				]);
				$rsPersonaAccion = $tblPersona->getPersonaById($rsSuceso['suc_prs_id']);
				$rsPersonaAccion = $rsPersonaAccion['prs_nombres'] . " " . $rsPersonaAccion['prs_apellido_paterno'] . " " . $rsPersonaAccion['prs_apellido_materno'];
			}
		}

		$volt = new Volt();

		$volt->rsTipoPermiso = $rsTipoPermiso;
		$volt->rsPersonaRegistro = $rsPersonaRegistro;
		$volt->rsPersonaAccion = $rsPersonaAccion;
		$volt->rsPersonaPermiso = $rsPersonaPermiso;

		return $volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_permiso.tpl');
	}
}
