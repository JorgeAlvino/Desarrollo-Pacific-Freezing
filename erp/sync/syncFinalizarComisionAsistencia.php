#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

regCronLog('Inició', 'syncFinalizarComisionAsistencia');

$tblPersona = new Personas_Ds_Persona();
$tblPersonaAsistencia = new Asistencia_Ds_PersonaAsistencia();
$tblPersonaAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();
$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();

$fechaHoy = new DateTime();

$rsPersonaAsistenciaComisiones =  $tblPersonaAsistenciaComision->getAll(['pac_retorno' => 2, 'pac_fecha_registro' => $fechaHoy->format('Y-m-d')]);

foreach($rsPersonaAsistenciaComisiones as $itemComision)
{
	$datosFinalizadoComision = ['pac_estado' => 2, 'pac_hora_fin' => $fechaHoy->format('H:i:s')];

  $tblPersonaAsistenciaComision->update($datosFinalizadoComision, ['conditions' => 'pac_id = ?', 'bind' => [$itemComision['pac_id']]]);

  $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $itemComision['pac_pra_id']]);

  if($rsPersonaAsistencia !== FALSE)
  {
  	$datosAsistencia = ['pra_prs_id' => $rsPersonaAsistencia['pra_prs_id'],
												'pra_prs_doi_numero' => $rsPersonaAsistencia['pra_prs_doi_numero'],
												'pra_prs_codigo_unico' => $rsPersonaAsistencia['pra_prs_codigo_unico'],
												'pra_fecha_registro' => $fechaHoy->format('Y-m-d'),
												'pra_hora_registro' => $fechaHoy->format('H:i:s'),
												'pra_tipo' => 2,
												'pra_loc_id' => $rsPersonaAsistencia['pra_loc_id'],
												'pra_etr_id' => $rsPersonaAsistencia['pra_etr_id'],
												'pra_pra_id' => $rsPersonaAsistencia['pra_id']];

		$idPersonaAsistencia = $tblPersonaAsistencia->insert($datosAsistencia);

		if($idPersonaAsistencia !== FALSE)
		{
			//se marca el dato de salida en la tabal persona
			$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersonaAsistencia['pra_prs_id']]]);

			//borramos el registro de cruce temporal de datos
			$tblPersonaTarjetaAsistencia->delete('pta_pra_id = ' . $rsPersonaAsistencia['pra_id']);
		}
  }
}

regCronLog('Finalizó', 'syncFinalizarComisionAsistencia');