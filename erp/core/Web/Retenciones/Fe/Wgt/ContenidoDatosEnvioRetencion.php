<?php

class Retenciones_Fe_Wgt_ContenidoDatosEnvioRetencion
{
	public function render()
	{
		$idRetencionEnvio = $_POST['RR_iptIdItem'];

    $volt= new Volt();

    $volt->test_the_if = true;

    if($idRetencionEnvio != '')
    {
      $tblFctRetenecionEnvio = new Retenciones_Ds_FctComprobanteRetencionEnvio();
			$rsFctRetencionEnvio = $tblFctRetenecionEnvio->getRow(['crn_id' => $idRetencionEnvio]);

			if($rsFctRetencionEnvio !== FALSE)
			{
				$tblEmpresa = new Empresas_Ds_Empresa();
				$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctRetencionEnvio['crn_emp_id']]);

				$fechaEmision = DateTime::createFromFormat('Y-m-d', $rsFctRetencionEnvio['crn_fecha_envio']);
				$rsFctRetencionEnvio['crn_fecha_envio_format'] = $fechaEmision->format('d/m/Y');

		    $volt->rsFctRetencionEnvio = $rsFctRetencionEnvio;
		    $volt->rsEmpresa = $rsEmpresa;
			}
		}

    return $volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio_retencion.tpl');
	}
}