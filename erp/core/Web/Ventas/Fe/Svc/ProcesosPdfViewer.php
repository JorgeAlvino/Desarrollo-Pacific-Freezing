<?php

class Ventas_Fe_Svc_ProcesosPdfViewer
{
	
	public function Point(){

		$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'contrato_español.pdf';

		if($_GET['type'] == 'Ingles'){

			$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'contrato_ingles.pdf';

		}

		if($_GET['cod']){

			$file_path = DATA_DIR . DS . 'ventas'. DS . $_GET['cod'];
		}

		if(file_exists($file_path))
		{
			header('Content-Type: application/pdf');
			header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
			header('Content-Length: ' . filesize($file_path));
			
			readfile($file_path);
			exit();
			
		}else{
			 http_response_code(404);
    		echo "Archivo no encontrado.";
		}
			
	}
	
	public function GenerarPdfContrato(){
		
        header('Content-Type: application/json');
        
        //$result = (new Ventas_Fe_Wgt_PdfPlantillaContratoEspañol())->render();

		$result = (new Ventas_Fe_Wgt_PdfPlantillaContratoIngles())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();
        
	}

	
	public function GenerarPdfProforma(){
		
        header('Content-Type: application/json');

		$result = (new Ventas_Fe_Wgt_PdfPlantillaProformaEspañol())->render();

		//$result = (new Ventas_Fe_Wgt_PdfPlantillaProformaIngles())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();
        
	}

	public function PointProforma(){

		$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'proforma_español.pdf';

		if($_GET['type'] == 'Ingles'){

			$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'proforma_ingles.pdf';

		}

		if($_GET['cod']){

			$file_path = DATA_DIR . DS . 'ventas'. DS . $_GET['cod'];
		}

		if(file_exists($file_path))
		{
			header('Content-Type: application/pdf');
			header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
			header('Content-Length: ' . filesize($file_path));
			
			readfile($file_path);
			exit();
			
		}else{
			 http_response_code(404);
    		echo "Archivo no encontrado.";
		}
			
	}

	public function GenerarPdfOrdenProduccion(){

		header('Content-Type: application/json');

		$result = (new Ventas_Fe_Wgt_PdfPlantillaOrdenProduccionEspañol())->render();

		//$result = (new Ventas_Fe_Wgt_PdfPlantillaOrdenProduccionIngles())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();

	}

	public function PointOrdenProduccion(){

		$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'orden_produccion_español.pdf';

		if($_GET['type'] == 'Ingles'){

			$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'orden_produccion_ingles.pdf';

		}

		if($_GET['cod']){

			$file_path = DATA_DIR . DS . 'ventas'. DS . $_GET['cod'];

		}

		if(file_exists($file_path))
		{
			header('Content-Type: application/pdf');
			header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
			header('Content-Length: ' . filesize($file_path));
			
			readfile($file_path);
			exit();
			
		}else{
			 http_response_code(404);
    		echo "Archivo no encontrado.";
		}
			
	}

	public function GenerarPdfHarina(){
		
        header('Content-Type: application/json');

		$result = (new Ventas_Fe_Wgt_PdfPlantillaHarinaEspañol())->render();

		//$result = (new Ventas_Fe_Wgt_PdfPlantillaHarinaIngles())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();
        
	}

	public function PointHarina(){

		$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'harina_español.pdf';

		if($_GET['type'] == 'Ingles'){

			$file_path = DATA_DIR . DS . 'ventas'. DS . 'default' . DS . 'harina_ingles.pdf';

		}

		if($_GET['cod']){

			$file_path = DATA_DIR . DS . 'ventas'. DS . $_GET['cod'];
		}

		if(file_exists($file_path))
		{
			header('Content-Type: application/pdf');
			header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
			header('Content-Length: ' . filesize($file_path));
			
			readfile($file_path);
			exit();
			
		}else{
			 http_response_code(404);
    		echo "Archivo no encontrado.";
		}
			
	}
}