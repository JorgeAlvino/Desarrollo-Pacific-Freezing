<?php
class Documentos_Fe_Svc_Ws
{
	public function verificarEmpresa()
	{
		header('Content-Type: application/json');

		$status = 1;
		$rsEmpresa = '';
		$error = '';

		if($_POST['ruc'] == '')
		{
			$error = 'Ingrese el RUC';
		}

		$tblRuc = new Fw_Ds_Ruc();

		$rsEmpresa = $tblRuc->getEmpresaRuc($_POST['ruc']);

		if($rsEmpresa !== FALSE)
		{
			$status = 2;
		}
		else
		{
			$error = 'RUC no encontrado';
		}

		echo json_encode(['status' => $status, 'data' => $rsEmpresa, 'error' => $error]);
	}

	public function listaColaboradores()
	{
		Documentos_Fe_Wgt_ListadoColaboradores::render();
	}
}
