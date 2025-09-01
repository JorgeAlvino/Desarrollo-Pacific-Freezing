<?php

class Documentos_Fe_ModificarCargoDocumento
{
	public function render()
	{
		$idCargo = bmgPrm(2);

		$volt = new Volt();

		$volt->test_the_if = true;

		$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo;
		
		if($idCargo != '')
		{
			$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargo]);

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

			$rsColaborador = $tblPersonaEmpresa->getPersonaEmpresaAreaCargo($rsDcnDocumentoCargo['dcc_prs_id_para']);

			$volt->rsDcnDocumentoCargo = $rsDcnDocumentoCargo;
			$volt->rsColaborador = $rsColaborador;
			
			$volt->SessionSubModulo = 'Modificar Cargo Documento';
			$volt->SessionModulo = 'Documentos';
		}

		sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'modificar_cargo_documento.tpl'));
	}
}