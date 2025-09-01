#! /bin/php -c /etc/php.ini 

<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//$token = $argv[1];

$tipo = $argv[1];
$accion = $argv[2];
$token = $argv[3];

if($tipo != '' && $accion != '' && $token != '')
{
}

swoole_timer_tick(30000, function(){

	$process = new swoole_process('procesarRecordatorioNotificaciones', false, false);
  $process->start();

});

function procesarRecordatorioNotificaciones(swoole_process $worker)
{
	global $db;
		
	try {
		
		$db->connect();
		
		$tblPersonaAgendaRecordatorio = new Personas_Ds_PersonaAgendaRecordatorio();

		$rsRegistros = $tblPersonaAgendaRecordatorio->getTimerRegistros();

		if($rsRegistros !== FALSE)
		{
			foreach($rsRegistros as $item)
			{
				$tblPersonaAgendaRecordatorio->setTimerRegistroEnUso($item['pgr_id']);
			}

			foreach($rsRegistros as $item)
			{
				//enviar las notificaciones necesarias

				/*registrar suceso*/
	      global $scs;
	 			$idSuceso = $scs->registrarSucesoRoot(PROC_AGENDA, $item['pgr_pgn_id'], HITO_AGENDA_RECORDATORIO, 0, 0);

	 			var_dump($idSuceso);
					
				global $ntf;
				//registar notificaciones
	      $ntf->notificarAgendaEventoRecordatorio($idSuceso, $item['pgr_pgn_id']);

	      //enviar correos a los invitados
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailEventoRecordatorio.php ".$item['pgr_pgn_id']." >/dev/null 2>&1 &");

				$tblPersonaAgendaRecordatorio->setTimerRegistroUsado($item['pgr_id']);
			}
		}
	
	}
	catch (Exception $e)
	{
    echo 'Excepción capturada: ' . $e->getMessage() . "\n";    
  }

  $worker->exit();

}