<?php

class Retenciones_Fe_Wgt_ContenidoRetencionEnvio
{
	public function render($idRetencionEnvio = '')
	{

    $volt= new Volt();

    $volt->test_the_if = true;

    if($idRetencionEnvio != '')
    {
      $tblFctRetenecionEnvio = new Retenciones_Ds_FctComprobanteRetencionEnvio();
			$rsFctRetencionEnvio = $tblFctRetenecionEnvio->getRow(['crn_id' => $idRetencionEnvio]);

			if($rsFctRetencionEnvio !== FALSE)
			{
		    $volt->rsFctRetencionEnvio = $rsFctRetencionEnvio;
			}
		}

    return $volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_retencion_envio.tpl');
	}
}