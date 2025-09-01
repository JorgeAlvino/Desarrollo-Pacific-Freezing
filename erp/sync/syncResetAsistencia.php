#! /bin/php -c /etc/php.ini 
<?php

exit();

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

regCronLog('Inició', 'syncResetAsistencia');

$tblPersona = new Personas_Ds_Persona();
$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();

$rsPersonas = $tblPersona->getAll(['prs_ingreso' => 1]);

if(count($rsPersonas) > 0)
{
	foreach ($rsPersonas as $item)
	{
		$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $item['prs_doi_numero']]);

		if($rsPersonaTarjetaAsistencia)
		{
			//var_dump($item);
			$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);

			$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_id = ?', 'bind' => [$item['prs_id']]]);
		}
	}
}

regCronLog('Finalizó', 'syncResetAsistencia');