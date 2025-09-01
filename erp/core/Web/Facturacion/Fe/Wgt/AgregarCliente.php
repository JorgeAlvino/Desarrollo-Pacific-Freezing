<?php

class Facturacion_Fe_Wgt_AgregarCliente
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];
		$idCliente = $_POST['idCliente'];

		if($idDocumento != '')
		{
			if($idCliente != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsClienteDB = $tblFctDocumento->getCliente($idDocumento);

				if($rsClienteDB !== FALSE)
				{
					$rsCliente = ['documento' => $idDocumento,
												'id' => $rsClienteDB['doc_cli_id'],											
												'cliente' => $rsClienteDB['doc_cli_nombre'],
												'tipo_documento_identidad' => $rsClienteDB['doc_cli_tdc_id'],
												'nro_documento_identidad' => $rsClienteDB['doc_cli_nro_documento'],
												'email' => $rsClienteDB['doc_cli_email'],
												'direccion' => $rsClienteDB['doc_cli_direccion'],
												'tipo' => 1];
				}
			}
			else
			{
				$rsCliente = ['documento' => $idDocumento];
			}
		}
		else
		{
			if($idCliente != '')
			{
				$tblCliente = new Main_Ds_Cliente();

				$rsCliente = $tblCliente->getRow(['cli_id' => $idCliente]);

				if($rsCliente !== FALSE)
				{
					if($_SESSION['_prepareDocumento']['cliente']['tipo'] == '') // cuando no se guarda la información en la Db
					{					
						$rsCliente = ['id' => $rsCliente['cli_id'],
													'cliente' => $rsCliente['cli_razon_social'],
												  'tipo_documento_identidad' => $rsCliente['cli_tdi_id'],
												  'nro_documento_identidad' => $rsCliente['cli_tdi_numero'],
												  'email' => $rsCliente['cli_email'],
												  'direccion' => $rsCliente['cli_direccion'],
												  'tipo' => $_SESSION['_prepareDocumento']['cliente']['tipo']];
					}
					else
					{
						$rsCliente = $_SESSION['_prepareDocumento']['cliente'];					
					}
				}
			}
			else
			{
				$rsCliente = $_SESSION['_prepareDocumento']['cliente'];
			}
		}

		$volt= new Volt();

		$tblFctTipoDocumentoIdentidad = new Facturacion_Ds_FctTipoDocumentoIdentidad();

		$rsFctTipoDocumentoIdentidad = $tblFctTipoDocumentoIdentidad->getAll();

    $volt->test_the_if = true;

    $volt->rsCliente = $rsCliente;
    $volt->rsFctTipoDocumentoIdentidad = $rsFctTipoDocumentoIdentidad;

    echo $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_agregar_cliente.tpl');
	}
}