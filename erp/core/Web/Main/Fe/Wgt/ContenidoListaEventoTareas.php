<?php

class Main_Fe_Wgt_ContenidoListaEventoTareas
{
	public function render()
	{
		$idEvento = $_POST['idEvento'];

		if($idEvento != '')
		{
			$tblPersonaAgendaTarea = new Personas_Ds_PersonaAgendaTarea();

			$rsTareas = $tblPersonaAgendaTarea->getAll(['pgt_pgn_id' => $idEvento]);			
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsTareas = $rsTareas;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_lista_evento_tareas.tpl');
	}
}