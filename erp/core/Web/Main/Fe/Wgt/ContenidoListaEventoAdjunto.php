<?php

class Main_Fe_Wgt_ContenidoListaEventoAdjunto
{
	public function render()
	{
		$idEvento = $_POST['idEvento'];

		if($idEvento != '')
		{
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$rsEvento = $tblPersonaAgenda->getAgenda($idEvento);

			if($rsEvento !== FALSE)
			{
				if($rsEvento['pgn_adjunto_ext'] != '')
				{
					$listExtImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tif'];

					if(in_array($rsEvento['pgn_adjunto_ext'], $listExtImage))
					{
						$rsEvento['adjunto_es_imagen'] = TRUE;

						$dataBaseArchivo = DATA_DIR.DS.'img'.DS.'agenda'.DS;
					}
					else
					{
						$rsEvento['adjunto_es_imagen'] = FALSE;

						$dataBaseArchivo = DATA_DIR.DS.'file'.DS.'agenda'.DS;
					}

					if(file_exists($dataBaseArchivo.$rsEvento['pgn_id'].'.'.$rsEvento['pgn_adjunto_ext']))
					{
						$rsEvento['adjunto_existe'] = TRUE;
					}
					else
					{
						$rsEvento['adjunto_existe'] = FALSE;
					}
				}
			}
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsEvento = $rsEvento;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_lista_evento_adjunto.tpl');
	}
}