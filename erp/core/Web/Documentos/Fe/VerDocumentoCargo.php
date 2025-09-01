<?php

class Documentos_Fe_VerDocumentoCargo
{
	public function render()
  {
  	$idCargo = bmgPrm(2);

  	$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

  	$verCargo = $tblDcnDocumentoCargo->verificarVerCargo($idCargo); 

  	$volt= new Volt();
    $volt->test_the_if = true;

    $volt->verCargo = $verCargo;

    if($verCargo)
    {
    	$tblPersona = new Personas_Ds_Persona();
    	$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

    	$rsDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargo]);
    	$rsPersonaRemitente = $tblPersona->getPersonaOrganizacionAreaCargo($rsDocumentoCargo['dcc_prs_id_creador']);
    	$rsPersonaDestinatario = $tblPersona->getPersonaOrganizacionAreaCargo($rsDocumentoCargo['dcc_prs_id_para']);

    	$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->listaDocumentos($idCargo, $params);

    	if($rsDocumentoCargo !== FALSE)
    	{
    		$fechaRegistro = new dateTime($rsDocumentoCargo['dcc_fecha_registro'] . ' '. $rsDocumentoCargo['dcc_hora_registro']);

    		$rsDocumentoCargo['dcc_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
    		$rsDocumentoCargo['dcc_hora_registro_format'] = $fechaRegistro->format('H:i:s');

    		switch ($rsDocumentoCargo['dcc_estado'])
    		{
    			case 0:
    				$estadoFormat = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
    				break;
    			case 1:
    				$estadoFormat = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_ENVIADO;
    				break;
    			case 2:
    				$estadoFormat = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO;
    				break;
    			case 3:
    				$estadoFormat = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECHAZADO;
    				break;
    			default:
    				$estadoFormat = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
    				break;
    		}

    		$rsDocumentoCargo['dcc_estado_format'] = $estadoFormat;
    	}

    	$volt->rsDocumentoCargo = $rsDocumentoCargo;
    	$volt->rsPersonaRemitente = $rsPersonaRemitente;
    	$volt->rsPersonaDestinatario = $rsPersonaDestinatario;
    	$volt->rsDcnDocumentosCargoDetalle = $rsDcnDocumentosCargoDetalle['rs'];
    	
    	
    	$volt->SessionSubModulo = 'Ver Documento Cargo';
		$volt->SessionModulo = 'Documentos';
    }

    sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'ver_documento_cargo.tpl'));
  }
}