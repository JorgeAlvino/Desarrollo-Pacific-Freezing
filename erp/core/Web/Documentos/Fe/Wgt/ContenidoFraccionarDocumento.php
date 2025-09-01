<?php

class Documentos_Fe_Wgt_ContenidoFraccionarDocumento
{
	public function render()
	{
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}

		$idDocumento = $_POST['idDocumento'];
		$strParams = $_SESSION['mod_documentos']['listado_documentos_cuotas']['filters'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

		if($rsDcnDocumento['dcu_usu_id_propietario'] == $_SESSION[FE_USER_SESSION]['usu_id'])
		{
			$esPropietario = 1;
		}
		else
		{
			$esPropietario = 0;
		}

		if($strParams != '')
		{
			$objParams = json_decode($strParams);

			if(is_object($objParams[0]))
			{
				if($objParams[0]->page != '')
				{
					$params['page'] = $objParams[0]->page;          
				}

				if($objParams[0]->sort != '')
				{
					$params['sort'] = json_encode($objParams[0]->sort);
				}

				if($objParams[0]->filter != '')
				{
					$params['filter'] = json_encode($objParams[0]->filter);
				}
			}
		}

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idDocumento = $idDocumento;
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->esPropietario = $esPropietario;
		$volt->params = $params;

		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_fraccionar_documento.tpl');
	}
}