<?php

include LIB_ROOT.'/facturial/vendor/autoload.php';

	class Retenciones_Fe_Svc_Ws
	{
		public function listaClientesIdentificador()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$campo = $_GET['campo'];
			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{

				$tblCliente = new Main_Ds_Proveedor();

				$rsClientes = $tblCliente->getClientesCodigo($valor);

				echo $callback . '(' .json_encode($rsClientes) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function impresionRetencion()
		{
			header('Content-Type: application/json');
			
			$idRetencion = $_POST['idRetencion'];
			//$idRentencion = 14;

			$status = 1;

			if($idRetencion != '')
			{

				$nombrePdf = Retenciones_Fe_Wgt_PdfDocumentoRetencion::render($idRetencion);

				if($nombrePdf !== FALSE)
				{
					$status = 2;

					$datos['file'] = $nombrePdf;
				}					
			}

			$response = array('status' => $status, 'error' => $error, 'datos' => $datos);
			echo json_encode($response);
			exit();
		}

		public function getRetencionTxt()
		{
			$nombreTxt = $_POST['nombre_txt'];

			if($nombreTxt != '')
			{
				if(file_exists(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreTxt . '.txt"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'asdasd';
				}
			}
		}

		public function getRetencionZip()
		{
			$nombreZip = $_POST['nombre_zip'];

			if($nombreZip != '')
			{
				if(file_exists(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreZip . '.zip"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'asdasd';
				}
			}
		}
	}