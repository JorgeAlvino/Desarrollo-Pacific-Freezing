<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Ventas_Fe_Svc_ProcesosListadoVenta
{
	
	//---------------------- Funciones Venta Empresa ----------------------//

	public function ListadoVentaEmpresa(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();
			
		$rsVentaEmpresa = $tblVentaEmpresa->ListadoVentaEmpresa($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaEmpresa['rs'], 'count' => $rsVentaEmpresa['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaEmpresa['rs'], 'count' => $rsVentaEmpresa['total'] ]) . ')';
		
	}
	
	public function RegistroVentaEmpresa(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_emp_id != ""){
				
				$tblVentaEmpresa->update((array)$datos, ['conditions' => 'ven_emp_id = ?', 'bind' => [$datos->ven_emp_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
				exit();
				
			}
			
			unset($datos->ven_emp_id);
			
			$tblVentaEmpresa->insert((array)$datos);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}
	
	public function SeleccionarVentaEmpresa(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();
		
		$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'empresa' => $rsVentaEmpresa]);
		exit();
		
	}

	public function EliminarVentaEmpresa(){

		header('Content-Type: application/json');

		$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

		$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_id' => $_POST['id']]);

		if(!$rsVentaEmpresa){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaEmpresa->update(['ven_emp_estado' => 'Eliminado'], ['conditions' => 'ven_emp_id = ?', 'bind' => [$rsVentaEmpresa['ven_emp_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//------------ Funciones Venta Empresa Firma Imagen --------------//

	
	public function ListadoVentaEmpresaFirmaImagen(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();
			
		$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->ListadoVentaEmpresaFirmaImagen($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaEmpresaFirmaImagen['rs'], 'count' => $rsVentaEmpresaFirmaImagen['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaEmpresaFirmaImagen['rs'], 'count' => $rsVentaEmpresaFirmaImagen['total'] ]) . ')';
		
	}

	public function RegistroVentaEmpresaFirmaImagen(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_emp_firm_img_id != ""){
				
				$tblVentaEmpresaFirmaImagen->update((array)$datos, ['conditions' => 'ven_emp_firm_img_id = ?', 'bind' => [$datos->ven_emp_firm_img_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'id' => $datos->ven_emp_firm_img__ven_emp_id]);
				exit();
				
			}
			
			unset($datos->ven_emp_firm_img_id);
			
			$insert = $tblVentaEmpresaFirmaImagen->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al realizar el registro']);
				exit();

			}
			
			//@rename(DATA_DIR . DS . 'tmp' . DS . $explode_image_temp[$key].'.'.$explode_image_ext[$key], DATA_DIR . DS . 'activos' . DS . 'activo_image' . DS . 'cmpt_act_image_' . $rsActivosImageAdjunto . '.' . $explode_image_ext[$key]);
			
			
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'id' => $datos->ven_emp_firm_img__ven_emp_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}
	
	public function SeleccionarVentaEmpresaFirmaImagen(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();
		
		$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRow(['ven_emp_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'empresaFirmaImagen' => $rsVentaEmpresaFirmaImagen]);
		exit();
		
	}
	
	//----------------------------------------------------------------//

	//------------ Funciones Venta Empresa Firma Imagen --------------//

	
	public function ListadoVentaEmpresaSelloImagen(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();
			
		$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->ListadoVentaEmpresaSelloImagen($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaEmpresaSelloImagen['rs'], 'count' => $rsVentaEmpresaSelloImagen['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaEmpresaSelloImagen['rs'], 'count' => $rsVentaEmpresaSelloImagen['total'] ]) . ')';
		
	}

	public function RegistroVentaEmpresaSelloImagen(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_emp_sell_img_id != ""){
				
				$tblVentaEmpresaSelloImagen->update((array)$datos, ['conditions' => 'ven_emp_sell_img_id = ?', 'bind' => [$datos->ven_emp_sell_img_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'id' => $datos->ven_emp_sell_img__ven_emp_id]);
				exit();
				
			}
			
			unset($datos->ven_emp_sell_img_id);
			
			$tblVentaEmpresaSelloImagen->insert((array)$datos);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'id' => $datos->ven_emp_sell_img__ven_emp_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}
	
	public function SeleccionarVentaEmpresaSelloImagen(){
		
		header('Content-Type: application/json');
		
		$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();
		
		$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRow(['ven_emp_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'empresaSelloImagen' => $rsVentaEmpresaSelloImagen]);
		exit();
		
	}
	
	//----------------------------------------------------------------//
	
	//---------------- Funciones Venta Producto ----------------------//
	
	public function ListadoVentaProducto(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaProducto = new Ventas_Ds_VentaProducto();
			
		$rsVentaProducto = $tblVentaProducto->ListadoVentaProducto($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaProducto['rs'], 'count' => $rsVentaProducto['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaProducto['rs'], 'count' => $rsVentaProducto['total'] ]) . ')';
		
	}
	
	public function RegistroVentaProducto(){
		
		header('Content-Type: application/json');
		
		$tblVentaProducto = new Ventas_Ds_VentaProducto();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_prod_id != ""){
				
				$tblVentaProducto->update((array)$datos, ['conditions' => 'ven_prod_id = ?', 'bind' => [$datos->ven_prod_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
				exit();
				
			}
			
			unset($datos->ven_prod_id);
			
			$tblVentaProducto->insert((array)$datos);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}
	
	public function SeleccionarVentaProducto(){
		
		header('Content-Type: application/json');
		
		$tblVentaProducto = new Ventas_Ds_VentaProducto();
		
		$rsVentaProducto = $tblVentaProducto->getRow(['ven_prod_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'producto' => $rsVentaProducto]);
		exit();
		
	}

	public function EliminarVentaProducto(){

		header('Content-Type: application/json');

		$tblVentaProducto = new Ventas_Ds_VentaProducto();

		$rsVentaProducto = $tblVentaProducto->getRow(['ven_prod_id' => $_POST['id']]);

		if(!$rsVentaProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaProducto->update(['ven_prod_estado' => 'Eliminado'], ['conditions' => 'ven_prod_id = ?', 'bind' => [$rsVentaProducto['ven_prod_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}
	
	//----------------------------------------------------------------//

	//-------------------- functiones puerto -----------------------//

	public function ListadoVentaPuerto(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaPuerto = new Ventas_Ds_VentaPuerto();
			
		$rsVentaPuerto = $tblVentaPuerto->ListadoVentaPuerto($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaPuerto['rs'], 'count' => $rsVentaPuerto['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaPuerto['rs'], 'count' => $rsVentaPuerto['total'] ]) . ')';
		
	}
	
	public function RegistroVentaPuerto(){
		
		header('Content-Type: application/json');
		
		$tblVentaPuerto = new Ventas_Ds_VentaPuerto();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_prt_id != ""){
				
				$tblVentaPuerto->update((array)$datos, ['conditions' => 'ven_prt_id = ?', 'bind' => [$datos->ven_prt_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
				exit();
				
			}
			
			unset($datos->ven_prt_id);
			
			$tblVentaPuerto->insert((array)$datos);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}
	
	public function SeleccionarVentaPuerto(){
		
		header('Content-Type: application/json');
		
		$tblVentaPuerto = new Ventas_Ds_VentaPuerto();
		
		$rsVentaPuerto = $tblVentaPuerto->getRow(['ven_prt_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'puerto' => $rsVentaPuerto]);
		exit();
		
	}

	public function EliminarVentaPuerto(){

		header('Content-Type: application/json');

		$tblVentaPuerto = new Ventas_Ds_VentaPuerto();

		$rsVentaPuerto = $tblVentaPuerto->getRow(['ven_prt_id' => $_POST['id']]);

		if(!$rsVentaPuerto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaPuerto->update(['ven_prt_estado' => 'Eliminado'], ['conditions' => 'ven_prt_id = ?', 'bind' => [$rsVentaPuerto['ven_prt_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//-------------------- functiones Cuenta -----------------------//

	public function ListadoVentaCuenta(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaCuenta = new Ventas_Ds_VentaCuenta();
			
		$rsVentaCuenta = $tblVentaCuenta->ListadoVentaCuenta($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaCuenta['rs'], 'count' => $rsVentaCuenta['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaCuenta['rs'], 'count' => $rsVentaCuenta['total'] ]) . ')';
		
	}

	public function RegistroVentaCuenta(){
		
		header('Content-Type: application/json');
		
		$tblVentaCuenta = new Ventas_Ds_VentaCuenta();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_cuent_id != ""){
				
				$tblVentaCuenta->update((array)$datos, ['conditions' => 'ven_cuent_id = ?', 'bind' => [$datos->ven_cuent_id]]);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
				exit();
				
			}
			
			unset($datos->ven_cuent_id);
			
			$tblVentaCuenta->insert((array)$datos);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}
		
	}

	public function SeleccionarVentaCuenta(){
		
		header('Content-Type: application/json');
		
		$tblVentaCuenta = new Ventas_Ds_VentaCuenta();
		
		$rsVentaCuenta = $tblVentaCuenta->getRow(['ven_cuent_id' => $_POST['id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'cuenta' => $rsVentaCuenta]);
		exit();
		
	}

	public function EliminarVentaCuenta(){

		header('Content-Type: application/json');

		$tblVentaCuenta = new Ventas_Ds_VentaCuenta();

		$rsVentaCuenta = $tblVentaCuenta->getRow(['ven_cuent_id' => $_POST['id']]);

		if(!$rsVentaCuenta){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaCuenta->update(['ven_cuent_estado' => 'Eliminado'], ['conditions' => 'ven_cuent_id = ?', 'bind' => [$rsVentaCuenta['ven_cuent_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//-------------------- functiones contrato -----------------------//

	public function RegistroVentaArchivo(){

		header('Content-Type: application/json');
		
		$tblVentaArchivo = new Ventas_Ds_VentaArchivo();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_arc_fecha_contrato = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_arc_fecha_contrato)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
		$datos->ven_arc_fecha_envio = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_arc_fecha_envio)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');

		try {
			
			if($datos->ven_arc_id != ""){
				
				$update = $tblVentaArchivo->update((array)$datos, ['conditions' => 'ven_arc_id = ?', 'bind' => [$datos->ven_arc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				//$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_id);
				
				//echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_id]);
				exit();
				
			}

			unset($datos->ven_arc_id);
			
			$id = $tblVentaArchivo->insert((array)$datos);

			if(!$id){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

			//$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($id);

			//echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}




	public function ListadoVentaContrato(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContrato = new Ventas_Ds_VentaContrato();
			
		$rsVentaContrato = $tblVentaContrato->ListadoVentaContrato($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaContrato['rs'], 'count' => $rsVentaContrato['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaContrato['rs'], 'count' => $rsVentaContrato['total'] ]) . ')';
		
	}

	public function RegistroVentaContrato(){

		header('Content-Type: application/json');
		
		$tblVentaContrato = new Ventas_Ds_VentaContrato();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_cont_fecha_contrato = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_cont_fecha_contrato)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
		$datos->ven_cont_fecha_envio = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_cont_fecha_envio)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');

		try {
			
			if($datos->ven_cont_id != ""){
				
				$update = $tblVentaContrato->update((array)$datos, ['conditions' => 'ven_cont_id = ?', 'bind' => [$datos->ven_cont_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_id]);
				exit();
				
			}
			
			unset($datos->ven_cont_id);
			
			$id = $tblVentaContrato->insert((array)$datos);

			if(!$id){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

			$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaContrato(){
		
		header('Content-Type: application/json');
		
		$tblVentaContrato = new Ventas_Ds_VentaContrato();
		
		$rsVentaContrato = $tblVentaContrato->getRow(['ven_cont_id' => $_POST['id']]);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'contrato' => $rsVentaContrato]);
		exit();
		
	}

	public function EliminarVentaContrato(){

		header('Content-Type: application/json');

		$tblVentaContrato = new Ventas_Ds_VentaContrato();

		$rsVentaContrato = $tblVentaContrato->getRow(['ven_cont_id' => $_POST['id']]);

		if(!$rsVentaContrato){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaContrato->update(['ven_cont_estado' => 'Eliminado'], ['conditions' => 'ven_cont_id = ?', 'bind' => [$rsVentaContrato['ven_cont_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//---------------- functions contrato producto -------------------//

	public function ListadoVentaContratoProducto(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContratoProducto = new Ventas_Ds_VentaContratoProducto();
			
		$rsVentaContratoProducto = $tblVentaContratoProducto->ListadoVentaContratoProducto($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaContratoProducto['rs'], 'count' => $rsVentaContratoProducto['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaContratoProducto['rs'], 'count' => $rsVentaContratoProducto['total'] ]) . ')';
		
	}

	public function RegistroVentaContratoProducto(){

		header('Content-Type: application/json');
		
		$tblVentaContratoProducto = new Ventas_Ds_VentaContratoProducto();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_cont_prod_id != ""){
				
				$update = $tblVentaContratoProducto->update((array)$datos, ['conditions' => 'ven_cont_prod_id = ?', 'bind' => [$datos->ven_cont_prod_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos']);
					exit();
				}

				$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_prod__ven_cont_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_prod__ven_cont_id]);
				exit();
				
			}
			
			unset($datos->ven_cont_prod_id);
			
			$insert = $tblVentaContratoProducto->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_prod__ven_cont_id);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_prod__ven_cont_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaContratoProducto(){
		
		header('Content-Type: application/json');
		
		$tblVentaContratoProducto = new Ventas_Ds_VentaContratoProducto();
		
		$rsVentaContratoProducto = $tblVentaContratoProducto->getRow(['ven_cont_prod_id' => $_POST['id']]);

		if(!$rsVentaContratoProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaContratoProducto['ven_cont_prod_estado']);
		unset($rsVentaContratoProducto['ven_cont_prod_fecha_created_']);
		unset($rsVentaContratoProducto['ven_cont_prod_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'contratoProducto' => $rsVentaContratoProducto]);
		exit();
		
	}

	public function EliminarVentaContratoProducto(){

		header('Content-Type: application/json');

		$tblVentaContratoProducto = new Ventas_Ds_VentaContratoProducto();

		$rsVentaContratoProducto = $tblVentaContratoProducto->getRow(['ven_cont_prod_id' => $_POST['id']]);

		if(!$rsVentaContratoProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaContratoProducto->update(['ven_cont_prod_estado' => 'Eliminado'], ['conditions' => 'ven_cont_prod_id = ?', 'bind' => [$rsVentaContratoProducto['ven_cont_prod_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($rsVentaContratoProducto['ven_cont_prod__ven_cont_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'contrato' => $contrato]);

	}

	//----------------------------------------------------------------//

	//---------------- functions contrato documento -------------------//

	public function ListadoVentaContratoDocumento(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContratoDocumento = new Ventas_Ds_VentaContratoDocumento();
			
		$rsVentaContratoDocumento = $tblVentaContratoDocumento->ListadoVentaContratoDocumento($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaContratoDocumento['rs'], 'count' => $rsVentaContratoDocumento['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaContratoDocumento['rs'], 'count' => $rsVentaContratoDocumento['total'] ]) . ')';
		
	}

	public function RegistroVentaContratoDocumento(){

		header('Content-Type: application/json');
		
		$tblVentaContratoDocumento = new Ventas_Ds_VentaContratoDocumento();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_cont_doc_id != ""){
				
				$update = $tblVentaContratoDocumento->update((array)$datos, ['conditions' => 'ven_cont_doc_id = ?', 'bind' => [$datos->ven_cont_doc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_doc__ven_cont_id);

				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_doc__ven_cont_id]);
				exit();
				
			}
			
			unset($datos->ven_cont_doc_id);
			
			$insert = $tblVentaContratoDocumento->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_doc__ven_cont_id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_doc__ven_cont_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaContratoDocumento(){
		
		header('Content-Type: application/json');
		
		$tblVentaContratoDocumento = new Ventas_Ds_VentaContratoDocumento();
		
		$rsVentaContratoDocumento = $tblVentaContratoDocumento->getRow(['ven_cont_doc_id' => $_POST['id']]);

		if(!$rsVentaContratoDocumento){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaContratoDocumento['ven_cont_doc_estado']);
		unset($rsVentaContratoDocumento['ven_cont_doc_fecha_created_']);
		unset($rsVentaContratoDocumento['ven_cont_doc_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'contratoDocumento' => $rsVentaContratoDocumento]);
		exit();
		
	}

	public function EliminarVentaContratoDocumento(){

		header('Content-Type: application/json');

		$tblVentaContratoDocumento = new Ventas_Ds_VentaContratoDocumento();

		$rsVentaContratoDocumento = $tblVentaContratoDocumento->getRow(['ven_cont_doc_id' => $_POST['id']]);

		if(!$rsVentaContratoDocumento){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaContratoDocumento->update(['ven_cont_doc_estado' => 'Eliminado'], ['conditions' => 'ven_cont_doc_id = ?', 'bind' => [$rsVentaContratoDocumento['ven_cont_doc_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($rsVentaContratoDocumento['ven_cont_doc__ven_cont_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'contrato' => $contrato]);

	}

	//----------------------------------------------------------------//

	//------------ function contrato condicion adicional -------------//

	public function ListadoVentaContratoCondicionAdicional(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContratoCondicionAdicional = new Ventas_Ds_VentaContratoCondicionAdicional();
			
		$rsVentaContratoCondicionAdicional = $tblVentaContratoCondicionAdicional->ListadoVentaContratoCondicionAdicional($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaContratoCondicionAdicional['rs'], 'count' => $rsVentaContratoCondicionAdicional['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaContratoCondicionAdicional['rs'], 'count' => $rsVentaContratoCondicionAdicional['total'] ]) . ')';
		
	}

	public function RegistroVentaContratoCondicionAdicional(){

		header('Content-Type: application/json');
		
		$tblVentaContratoCondicionAdicional = new Ventas_Ds_VentaContratoCondicionAdicional();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_cont_cond_adc_id != ""){
				
				$update = $tblVentaContratoCondicionAdicional->update((array)$datos, ['conditions' => 'ven_cont_cond_adc_id = ?', 'bind' => [$datos->ven_cont_cond_adc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_cond_adc__ven_cont_id);

				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_cond_adc__ven_cont_id]);
				exit();
				
			}
			
			unset($datos->ven_cont_cond_adc_id);
			
			$insert = $tblVentaContratoCondicionAdicional->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_cond_adc__ven_cont_id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_cond_adc__ven_cont_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaContratoCondicionAdicional(){
		
		header('Content-Type: application/json');
		
		$tblVentaContratoCondicionAdicional = new Ventas_Ds_VentaContratoCondicionAdicional();
		
		$rsVentaContratoCondicionAdicional = $tblVentaContratoCondicionAdicional->getRow(['ven_cont_cond_adc_id' => $_POST['id']]);

		if(!$rsVentaContratoCondicionAdicional){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaContratoCondicionAdicional['ven_cont_cond_adc_estado']);
		unset($rsVentaContratoCondicionAdicional['ven_cont_cond_adc_fecha_created_']);
		unset($rsVentaContratoCondicionAdicional['ven_cont_cond_adc_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'contratoCondicionAdicional' => $rsVentaContratoCondicionAdicional]);
		exit();
		
	}

	public function EliminarVentaContratoCondicionAdicional(){

		header('Content-Type: application/json');

		$tblVentaContratoCondicionAdicional = new Ventas_Ds_VentaContratoCondicionAdicional();

		$rsVentaContratoCondicionAdicional = $tblVentaContratoCondicionAdicional->getRow(['ven_cont_cond_adc_id' => $_POST['id']]);

		if(!$rsVentaContratoCondicionAdicional){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaContratoCondicionAdicional->update(['ven_cont_cond_adc_estado' => 'Eliminado'], ['conditions' => 'ven_cont_cond_adc_id = ?', 'bind' => [$rsVentaContratoCondicionAdicional['ven_cont_cond_adc_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($rsVentaContratoCondicionAdicional['ven_cont_cond_adc__ven_cont_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'contrato' => $contrato]);

	}

	//----------------------------------------------------------------//

	//------------ function contrato condicion especial -------------//

	public function ListadoVentaContratoCondicionEspecial(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContratoCondicionEspecial = new Ventas_Ds_VentaContratoCondicionEspecial();
			
		$rsVentaContratoCondicionEspecial = $tblVentaContratoCondicionEspecial->ListadoVentaContratoCondicionEspecial($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaContratoCondicionEspecial['rs'], 'count' => $rsVentaContratoCondicionEspecial['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaContratoCondicionEspecial['rs'], 'count' => $rsVentaContratoCondicionEspecial['total'] ]) . ')';
		
	}

	public function RegistroVentaContratoCondicionEspecial(){

		header('Content-Type: application/json');
		
		$tblVentaContratoCondicionEspecial = new Ventas_Ds_VentaContratoCondicionEspecial();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_cont_cond_esp_id != ""){
				
				$update = $tblVentaContratoCondicionEspecial->update((array)$datos, ['conditions' => 'ven_cont_cond_esp_id = ?', 'bind' => [$datos->ven_cont_cond_esp_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_cond_esp__ven_cont_id);

				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_cond_esp__ven_cont_id]);
				exit();
				
			}
			
			unset($datos->ven_cont_cond_esp_id);
			
			$insert = $tblVentaContratoCondicionEspecial->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($datos->ven_cont_cond_esp__ven_cont_id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'contrato' => $contrato, 'id' => $datos->ven_cont_cond_esp__ven_cont_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaContratoCondicionEspecial(){
		
		header('Content-Type: application/json');
		
		$tblVentaContratoCondicionEspecial = new Ventas_Ds_VentaContratoCondicionEspecial();
		
		$rsVentaContratoCondicionEspecial = $tblVentaContratoCondicionEspecial->getRow(['ven_cont_cond_esp_id' => $_POST['id']]);

		if(!$rsVentaContratoCondicionEspecial){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaContratoCondicionEspecial['ven_cont_cond_esp_estado']);
		unset($rsVentaContratoCondicionEspecial['ven_cont_cond_esp_fecha_created_']);
		unset($rsVentaContratoCondicionEspecial['ven_cont_cond_esp_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'contratoCondicionEspecial' => $rsVentaContratoCondicionEspecial]);
		exit();
		
	}

	public function EliminarVentaContratoCondicionEspecial(){

		header('Content-Type: application/json');

		$tblVentaContratoCondicionEspecial = new Ventas_Ds_VentaContratoCondicionEspecial();

		$rsVentaContratoCondicionEspecial = $tblVentaContratoCondicionEspecial->getRow(['ven_cont_cond_esp_id' => $_POST['id']]);

		if(!$rsVentaContratoCondicionEspecial){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaContratoCondicionEspecial->update(['ven_cont_cond_esp_estado' => 'Eliminado'], ['conditions' => 'ven_cont_cond_esp_id = ?', 'bind' => [$rsVentaContratoCondicionEspecial['ven_cont_cond_esp_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$contrato = (new Ventas_Fe_Wgt_PdfGeneracionContrato())->render($rsVentaContratoCondicionEspecial['ven_cont_cond_esp__ven_cont_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'contrato' => $contrato]);

	}

	//----------------------------------------------------------------//




	//-------------------- functiones proforma -----------------------//

	public function ListadoVentaProforma(){
	
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaProforma = new Ventas_Ds_VentaProforma();
			
		$rsVentaProforma = $tblVentaProforma->ListadoVentaProforma($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaProforma['rs'], 'count' => $rsVentaProforma['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaProforma['rs'], 'count' => $rsVentaProforma['total'] ]) . ')';
		
	}

	public function RegistroVentaProforma(){

		header('Content-Type: application/json');
		
		$tblVentaProforma = new Ventas_Ds_VentaProforma();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_prof_fecha_proforma = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_prof_fecha_proforma)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
		$datos->ven_prof_fecha_envio = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_prof_fecha_envio)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');

		try {
			
			if($datos->ven_prof_id != ""){
				
				$update = $tblVentaProforma->update((array)$datos, ['conditions' => 'ven_prof_id = ?', 'bind' => [$datos->ven_prof_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_id]);
				exit();
				
			}
			
			unset($datos->ven_prof_id);
			
			$id = $tblVentaProforma->insert((array)$datos);

			if(!$id){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

			$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'proforma' => $proforma, 'id' => $id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaProforma(){
		
		header('Content-Type: application/json');
		
		$tblVentaProforma = new Ventas_Ds_VentaProforma();
		
		$rsVentaProforma = $tblVentaProforma->getRow(['ven_prof_id' => $_POST['id']]);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'proforma' => $rsVentaProforma]);
		exit();
		
	}

	public function EliminarVentaProforma(){

		header('Content-Type: application/json');

		$tblVentaProforma = new Ventas_Ds_VentaProforma();

		$rsVentaProforma = $tblVentaProforma->getRow(['ven_prof_id' => $_POST['id']]);

		if(!$rsVentaProforma){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaProforma->update(['ven_prof_estado' => 'Eliminado'], ['conditions' => 'ven_prof_id = ?', 'bind' => [$rsVentaProforma['ven_prof_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//---------------- functions proforma producto -------------------//

	public function ListadoVentaProformaProducto(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();
			
		$rsVentaProformaProducto = $tblVentaProformaProducto->ListadoVentaProformaProducto($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaProformaProducto['rs'], 'count' => $rsVentaProformaProducto['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaProformaProducto['rs'], 'count' => $rsVentaProformaProducto['total'] ]) . ')';
		
	}

	public function RegistroVentaProformaProducto(){

		header('Content-Type: application/json');
		
		$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();
		
		$datos = json_decode($_POST['datos']);
		
		try {
			
			if($datos->ven_prof_prod_id != ""){
				
				$update = $tblVentaProformaProducto->update((array)$datos, ['conditions' => 'ven_prof_prod_id = ?', 'bind' => [$datos->ven_prof_prod_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos']);
					exit();
				}

				$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_prod__ven_prof_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_prod__ven_prof_id]);
				exit();
				
			}
			
			unset($datos->ven_prof_prod_id);
			
			$insert = $tblVentaProformaProducto->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_prod__ven_prof_id);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_prod__ven_prof_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaProformaProducto(){
		
		header('Content-Type: application/json');
		
		$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();
		
		$rsVentaProformaProducto = $tblVentaProformaProducto->getRow(['ven_prof_prod_id' => $_POST['id']]);

		if(!$rsVentaProformaProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaProformaProducto['ven_prof_prod_estado']);
		unset($rsVentaProformaProducto['ven_prof_prod_fecha_created_']);
		unset($rsVentaProformaProducto['ven_prof_prod_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'proformaProducto' => $rsVentaProformaProducto]);
		exit();
		
	}

	public function EliminarVentaProformaProducto(){

		header('Content-Type: application/json');

		$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();

		$rsVentaProformaProducto = $tblVentaProformaProducto->getRow(['ven_prof_prod_id' => $_POST['id']]);

		if(!$rsVentaProformaProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaProformaProducto->update(['ven_prof_prod_estado' => 'Eliminado'], ['conditions' => 'ven_prof_prod_id = ?', 'bind' => [$rsVentaProformaProducto['ven_prof_prod_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($rsVentaProformaProducto['ven_prof_prod__ven_prof_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'proforma' => $proforma]);

	}

	//----------------------------------------------------------------//

	//---------------- functions proforma documento -------------------//

	public function ListadoVentaProformaDocumento(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();
			
		$rsVentaProformaDocumento = $tblVentaProformaDocumento->ListadoVentaProformaDocumento($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaProformaDocumento['rs'], 'count' => $rsVentaProformaDocumento['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaProformaDocumento['rs'], 'count' => $rsVentaProformaDocumento['total'] ]) . ')';
		
	}

	public function RegistroVentaProformaDocumento(){

		header('Content-Type: application/json');
		
		$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_prof_doc_id != ""){
				
				$update = $tblVentaProformaDocumento->update((array)$datos, ['conditions' => 'ven_prof_doc_id = ?', 'bind' => [$datos->ven_prof_doc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_doc__ven_prof_id);

				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_doc__ven_prof_id]);
				exit();
				
			}
			
			unset($datos->ven_prof_doc_id);
			
			$insert = $tblVentaProformaDocumento->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_doc__ven_prof_id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_doc__ven_prof_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaProformaDocumento(){
		
		header('Content-Type: application/json');
		
		$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();
		
		$rsVentaProformaDocumento = $tblVentaProformaDocumento->getRow(['ven_prof_doc_id' => $_POST['id']]);

		if(!$rsVentaProformaDocumento){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaProformaDocumento['ven_prof_doc_estado']);
		unset($rsVentaProformaDocumento['ven_prof_doc_fecha_created_']);
		unset($rsVentaProformaDocumento['ven_prof_doc_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'proformaDocumento' => $rsVentaProformaDocumento]);
		exit();
		
	}

	public function EliminarVentaProformaDocumento(){

		header('Content-Type: application/json');

		$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();

		$rsVentaProformaDocumento = $tblVentaProformaDocumento->getRow(['ven_prof_doc_id' => $_POST['id']]);

		if(!$rsVentaProformaDocumento){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaProformaDocumento->update(['ven_prof_doc_estado' => 'Eliminado'], ['conditions' => 'ven_prof_doc_id = ?', 'bind' => [$rsVentaProformaDocumento['ven_prof_doc_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($rsVentaProformaDocumento['ven_prof_doc__ven_prof_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'proforma' => $proforma]);

	}

	//----------------------------------------------------------------//

	//------------ function proforma condicion adicional -------------//

	public function ListadoVentaProformaCondicionAdicional(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();
			
		$rsVentaProformaCondicionAdicional = $tblVentaProformaCondicionAdicional->ListadoVentaProformaCondicionAdicional($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaProformaCondicionAdicional['rs'], 'count' => $rsVentaProformaCondicionAdicional['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaProformaCondicionAdicional['rs'], 'count' => $rsVentaProformaCondicionAdicional['total'] ]) . ')';
		
	}

	public function RegistroVentaProformaCondicionAdicional(){

		header('Content-Type: application/json');
		
		$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();
		
		$datos = json_decode($_POST['datos']);

		try {
			
			if($datos->ven_prof_cond_adc_id != ""){
				
				$update = $tblVentaProformaCondicionAdicional->update((array)$datos, ['conditions' => 'ven_prof_cond_adc_id = ?', 'bind' => [$datos->ven_prof_cond_adc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_cond_adc__ven_prof_id);

				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_cond_adc__ven_prof_id]);
				exit();
				
			}
			
			unset($datos->ven_prof_cond_adc_id);
			
			$insert = $tblVentaProformaCondicionAdicional->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($datos->ven_prof_cond_adc__ven_prof_id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'proforma' => $proforma, 'id' => $datos->ven_prof_cond_adc__ven_prof_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaProformaCondicionAdicional(){
		
		header('Content-Type: application/json');
		
		$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();
		
		$rsVentaProformaCondicionAdicional = $tblVentaProformaCondicionAdicional->getRow(['ven_prof_cond_adc_id' => $_POST['id']]);

		if(!$rsVentaProformaCondicionAdicional){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaProformaCondicionAdicional['ven_prof_cond_adc_estado']);
		unset($rsVentaProformaCondicionAdicional['ven_prof_cond_adc_fecha_created_']);
		unset($rsVentaProformaCondicionAdicional['ven_prof_cond_adc_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'proformaCondicionAdicional' => $rsVentaProformaCondicionAdicional]);
		exit();
		
	}

	public function EliminarVentaProformaCondicionAdicional(){

		header('Content-Type: application/json');

		$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();

		$rsVentaProformaCondicionAdicional = $tblVentaProformaCondicionAdicional->getRow(['ven_prof_cond_adc_id' => $_POST['id']]);

		if(!$rsVentaProformaCondicionAdicional){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaProformaCondicionAdicional->update(['ven_prof_cond_adc_estado' => 'Eliminado'], ['conditions' => 'ven_prof_cond_adc_id = ?', 'bind' => [$rsVentaProformaCondicionAdicional['ven_prof_cond_adc_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$proforma = (new Ventas_Fe_Wgt_PdfGeneracionProforma())->render($rsVentaProformaCondicionAdicional['ven_cont_cond_adc__ven_cont_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'proforma' => $proforma]);

	}

	//----------------------------------------------------------------//



	//-------------------- funciones Orden Produccion -----------------------//

	public function ListadoVentaOrdenProduccion(){
	
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();
			
		$rsVentaOrdenProduccion = $tblVentaOrdenProduccion->ListadoVentaOrdenProduccion($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaOrdenProduccion['rs'], 'count' => $rsVentaOrdenProduccion['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaOrdenProduccion['rs'], 'count' => $rsVentaOrdenProduccion['total'] ]) . ')';
		
	}

	public function RegistroVentaOrdenProduccion(){

		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_ord_prod_fecha = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_ord_prod_fecha)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
		$datos->ven_ord_prod_fecha_embarque = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_ord_prod_fecha_embarque)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');

		try {
			
			if($datos->ven_ord_prod_id != ""){

				$update = $tblVentaOrdenProduccion->update((array)$datos, ['conditions' => 'ven_ord_prod_id = ?', 'bind' => [$datos->ven_ord_prod_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
					exit();
				}

				$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_id]);
				exit();
				
			}
			
			unset($datos->ven_ord_prod_id);
			
			$id = $tblVentaOrdenProduccion->insert((array)$datos);

			if(!$id){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

			if($datos->ven_ord_prod__ven_tipo == "Contrato"){

				$tblVentaContratoProducto = new Ventas_Ds_VentaContratoProducto();

				$rsVentaContratoProducto = $tblVentaContratoProducto->getAllNuevo(['ven_cont_prod__ven_cont_id = ' => $datos->ven_ord_prod__ven_tipo_id, 'ven_cont_prod_estado != ' => 'Eliminado']);

				if(count($rsVentaContratoProducto) > 0){

					$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

					foreach($rsVentaContratoProducto as $producto){

						$tblVentaOrdenProduccionProducto->insert([
							'ven_ord_prod_prodc__ven_ord_prod_id'	=> $id,
							'ven_ord_prod_prodc_titulo'				=> $producto['ven_cont_prod_titulo'],
							'ven_ord_prod_prodc_cantidad'			=> $producto['ven_cont_prod_cantidad'],
							'ven_ord_prod_prodc_cantidad_unidad'	=> $producto['ven_cont_prod_unidad_cantidad'],
							'ven_ord_prod_prodc_cantidad_detalle'	=> $producto['ven_cont_prod_detalle_cantidad']
						]);

					}

				}

			}

			if($datos->ven_ord_prod__ven_tipo == "Proforma"){

				$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();

				$rsVentaProformaProducto = $tblVentaProformaProducto->getAllNuevo(['ven_prof_prod__ven_prof_id =' => $datos->ven_ord_prod__ven_tipo_id, 'ven_prof_prod_estado !=' => 'Eliminado' ]);

				if(count($rsVentaProformaProducto) > 0){

					$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

					foreach($rsVentaProformaProducto as $producto){

						$tblVentaOrdenProduccionProducto->insert([
							'ven_ord_prod_prodc__ven_ord_prod_id'	=> $id,
							'ven_ord_prod_prodc_titulo'				=> $producto['ven_prof_prod_titulo'],
							'ven_ord_prod_prodc_cantidad'			=> $producto['ven_prof_prod_cantidad'],
							'ven_ord_prod_prodc_cantidad_unidad'	=> $producto['ven_prof_prod_unidad_cantidad'],
							'ven_ord_prod_prodc_cantidad_detalle'	=> $producto['ven_prof_prod_detalle_cantidad']
						]);

					}

				}

			}

			$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($id);

			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaOrdenProduccion(){
		
		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();
		
		$rsVentaOrdenProduccion = $tblVentaOrdenProduccion->getRow(['ven_ord_prod_id' => $_POST['id']]);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'ordenProduccion' => $rsVentaOrdenProduccion]);
		exit();
		
	}

	public function NumeroVentaOrdenProduccion(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaContrato = new Ventas_Ds_VentaContrato();
		$tblVentaProforma = new Ventas_Ds_VentaProforma();
			
		$rsVentaContrato = $tblVentaContrato->ListadoVentaContrato($_POST, $_GET['q']);
		$rsVentaProforma = $tblVentaProforma->ListadoVentaProforma($_POST, $_GET['q']);


		$result = ['Contrato' => ['name' => 'Contrato', 'results' => []], 'Proforma' => ['name' => 'Proforma', 'results' => []]];

		foreach($rsVentaContrato['rs'] as $contrato){

			$result['Contrato']['results'][] = [
				'tipo'			=> 'Contrato',
				'description'	=> $contrato['ven_cont_comprador_nombre'], 
				'title' 		=> $contrato['ven_cont_numero'],
				'id'			=> $contrato['ven_cont_id'],
				'fecha'			=> $contrato['ven_cont_fecha_contrato'],
				'cliente' 		=> $contrato['ven_cont_comprador_nombre'], 
				'productor' 	=> $contrato['ven_cont_vendedor_nombre'],
				'embarcador' 	=> $contrato['ven_cont_vendedor_nombre'],
				'destino'		=> $contrato['ven_cont_descarga'],
				'puerto'		=> $contrato['ven_cont_origen'],
				'embarque'		=> $contrato['ven_cont_fecha_envio']
			];

		}

		foreach($rsVentaProforma['rs'] as $proforma){

			$result['Proforma']['results'][] = [
				'tipo'			=> 'Proforma',
				'description' 	=> $proforma['ven_prof_comprador_nombre'], 
				'title' 		=> $proforma['ven_prof_numero'],
				'id'			=> $proforma['ven_prof_id'],
				'fecha'			=> $proforma['ven_prof_fecha_proforma'],
				'cliente' 		=> $proforma['ven_prof_comprador_nombre'],
				'productor' 	=> $proforma['ven_prof_vendedor_nombre'],
				'embarcador' 	=> $proforma['ven_prof_vendedor_nombre'],
				'destino'		=> $proforma['ven_prof_descarga'],
				'puerto'		=> $proforma['ven_prof_origen'],
				'embarque'		=> $proforma['ven_prof_fecha_envio']
			];

		}

		echo json_encode(['results' => $result, 'count' => count($result)]);
		exit();
		
	}

	public function EliminarVentaOrdenProduccion(){

		header('Content-Type: application/json');

		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

		$rsVentaOrdenProduccion = $tblVentaOrdenProduccion->getRow(['ven_ord_prod_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccion){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaOrdenProduccion->update(['ven_ord_prod_estado' => 'Eliminado'], ['conditions' => 'ven_ord_prod_id = ?', 'bind' => [$rsVentaOrdenProduccion['ven_ord_prod_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

	//----------------------------------------------------------------//

	//---------------- funciones orden produccion producto -------------------//

	public function ListadoVentaOrdenProduccionProducto(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();
			
		$rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->ListadoVentaOrdenProduccionProducto($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaOrdenProduccionProducto['rs'], 'count' => $rsVentaOrdenProduccionProducto['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaOrdenProduccionProducto['rs'], 'count' => $rsVentaOrdenProduccionProducto['total'] ]) . ')';
		
	}

	public function RegistroVentaOrdenProduccionProducto(){

		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_ord_prod_prodc_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_prodc_descripcion ));
		
		try {
			
			if($datos->ven_ord_prod_prodc_id != ""){
				
				$update = $tblVentaOrdenProduccionProducto->update((array)$datos, ['conditions' => 'ven_ord_prod_prodc_id = ?', 'bind' => [$datos->ven_ord_prod_prodc_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos']);
					exit();
				}

				$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_prodc__ven_ord_prod_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_prodc__ven_ord_prod_id]);
				exit();
				
			}
			
			unset($datos->ven_ord_prod_prodc_id);
			
			$insert = $tblVentaOrdenProduccionProducto->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_prodc__ven_ord_prod_id);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_prodc__ven_ord_prod_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaOrdenProduccionProducto(){
		
		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();
		
		$rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->getRow(['ven_ord_prod_prodc_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_estado']);
		unset($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_fecha_created_']);
		unset($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'ordenProduccionProducto' => $rsVentaOrdenProduccionProducto]);
		exit();
		
	}

	public function EliminarVentaOrdenProduccionProducto(){

		header('Content-Type: application/json');

		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

		$rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->getRow(['ven_ord_prod_prodc_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionProducto){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaOrdenProduccionProducto->update(['ven_ord_prod_prodc_estado' => 'Eliminado'], ['conditions' => 'ven_ord_prod_prodc_id = ?', 'bind' => [$rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'ordenProduccion' => $ordenProduccion]);

	}

	public function ReordenarVentaOrdenProduccionProducto(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionProducto->update(['ven_ord_prod_prodc_orden' => $key], ['conditions' => 'ven_ord_prod_prodc_id = ?', 'bind' => [$dato->ven_ord_prod_prodc_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_prodc__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

	//----------------------------------------------------------------//

	//---------------- funciones orden produccion indicacion -------------------//

	public function ListadoVentaOrdenProduccionIndicacion(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();
			
		$rsVentaOrdenProduccionIndicacion = $tblVentaOrdenProduccionIndicacion->ListadoVentaOrdenProduccionIndicacion($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaOrdenProduccionIndicacion['rs'], 'count' => $rsVentaOrdenProduccionIndicacion['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaOrdenProduccionIndicacion['rs'], 'count' => $rsVentaOrdenProduccionIndicacion['total'] ]) . ')';
		
	}

	public function RegistroVentaOrdenProduccionIndicacion(){

		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_ord_prod_ind_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_ind_descripcion ));
		
		try {
			
			if($datos->ven_ord_prod_ind_id != ""){
				
				$update = $tblVentaOrdenProduccionIndicacion->update((array)$datos, ['conditions' => 'ven_ord_prod_ind_id = ?', 'bind' => [$datos->ven_ord_prod_ind_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos']);
					exit();
				}

				$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_ind__ven_ord_prod_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_ind__ven_ord_prod_id]);
				exit();
				
			}
			
			unset($datos->ven_ord_prod_ind_id);
			
			$insert = $tblVentaOrdenProduccionIndicacion->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_ind__ven_ord_prod_id);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_ind__ven_ord_prod_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaOrdenProduccionIndicacion(){
		
		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();
		
		$rsVentaOrdenProduccionIndicacion = $tblVentaOrdenProduccionIndicacion->getRow(['ven_ord_prod_ind_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionIndicacion){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind_estado']);
		unset($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind_orden']);
		unset($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind_fecha_created_']);
		unset($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'ordenProduccionIndicacion' => $rsVentaOrdenProduccionIndicacion]);
		exit();
		
	}

	public function EliminarVentaOrdenProduccionIndicacion(){

		header('Content-Type: application/json');

		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

		$rsVentaOrdenProduccionIndicacion = $tblVentaOrdenProduccionIndicacion->getRow(['ven_ord_prod_ind_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionIndicacion){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaOrdenProduccionIndicacion->update(['ven_ord_prod_ind_estado' => 'Eliminado'], ['conditions' => 'ven_ord_prod_ind_id = ?', 'bind' => [$rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'ordenProduccion' => $ordenProduccion]);

	}

	public function ReordenarVentaOrdenProduccionIndicacion(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionIndicacion->update(['ven_ord_prod_ind_orden' => $key], ['conditions' => 'ven_ord_prod_ind_id = ?', 'bind' => [$dato->ven_ord_prod_ind_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_ind__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

	//----------------------------------------------------------------//

	//---------------- funciones orden produccion comentario -------------------//

	public function ListadoVentaOrdenProduccionComentario(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];
			
		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();
			
		$rsVentaOrdenProduccionComentario = $tblVentaOrdenProduccionComentario->ListadoVentaOrdenProduccionComentario($_POST, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsVentaOrdenProduccionComentario['rs'], 'count' => $rsVentaOrdenProduccionComentario['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsVentaOrdenProduccionComentario['rs'], 'count' => $rsVentaOrdenProduccionComentario['total'] ]) . ')';
		
	}

	public function RegistroVentaOrdenProduccionComentario(){

		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();
		
		$datos = json_decode($_POST['datos']);

		$datos->ven_ord_prod_com_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_com_descripcion ));
		
		try {
			
			if($datos->ven_ord_prod_com_id != ""){
				
				$update = $tblVentaOrdenProduccionComentario->update((array)$datos, ['conditions' => 'ven_ord_prod_com_id = ?', 'bind' => [$datos->ven_ord_prod_com_id]]);

				if(!$update){

					echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos']);
					exit();
				}

				$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_com__ven_ord_prod_id);
				
				echo json_encode(['status' => 2, 'success' => 'Actualización realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_com__ven_ord_prod_id]);
				exit();
				
			}
			
			unset($datos->ven_ord_prod_com_id);
			
			$insert = $tblVentaOrdenProduccionComentario->insert((array)$datos);

			if(!$insert){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();
			}

			$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos->ven_ord_prod_com__ven_ord_prod_id);
			
			echo json_encode(['status' => 2, 'success' => 'Registro Realizado', 'ordenProduccion' => $ordenProduccion, 'id' => $datos->ven_ord_prod_com__ven_ord_prod_id]);
			exit();
			
		} catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}


	}

	public function SeleccionarVentaOrdenProduccionComentario(){
		
		header('Content-Type: application/json');
		
		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();
		
		$rsVentaOrdenProduccionComentario = $tblVentaOrdenProduccionComentario->getRow(['ven_ord_prod_com_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionComentario){

			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();

		}

		unset($rsVentaOrdenProduccionComentario['ven_ord_prod_com_estado']);
		unset($rsVentaOrdenProduccionComentario['ven_ord_prod_com_orden']);
		unset($rsVentaOrdenProduccionComentario['ven_ord_prod_com_fecha_created_']);
		unset($rsVentaOrdenProduccionComentario['ven_ord_prod_com_fecha_updated_']);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'ordenProduccionComentario' => $rsVentaOrdenProduccionComentario]);
		exit();
		
	}

	public function EliminarVentaOrdenProduccionComentario(){

		header('Content-Type: application/json');

		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();

		$rsVentaOrdenProduccionComentario = $tblVentaOrdenProduccionComentario->getRow(['ven_ord_prod_com_id' => $_POST['id']]);

		if(!$rsVentaOrdenProduccionComentario){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $tblVentaOrdenProduccionComentario->update(['ven_ord_prod_com_estado' => 'Eliminado'], ['conditions' => 'ven_ord_prod_com_id = ?', 'bind' => [$rsVentaOrdenProduccionComentario['ven_ord_prod_com_id']]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id']);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa', 'ordenProduccion' => $ordenProduccion]);

	}

	public function ReordenarVentaOrdenProduccionComentario(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionComentario->update(['ven_ord_prod_com_orden' => $key], ['conditions' => 'ven_ord_prod_com_id = ?', 'bind' => [$dato->ven_ord_prod_com_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_com__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

	//----------------------------------------------------------------//

	



	public function GenerarPdfContrato($id){
		
        header('Content-Type: application/json');
        
        $result = (new Ventas_Fe_Wgt_PdfPlantillaContratoEspañol())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();
        
	}

	public function GenerarPdfProforma($id){
		
        header('Content-Type: application/json');
        
        $result = (new Ventas_Fe_Wgt_PdfPlantillaContratoEspañol())->render();
        
        echo json_encode(['status' => 2, 'file' => $result]);
        exit();
        
	}

	//----------------------------------------------------------------//
	
	private function ManejoErrores($e){
		
		if ($e->getCode() == 23000) { // error de duplicidad
		
			if (strpos($e->errorInfo[2], 'Duplicate entry') !== false) { // Extraer la columna del mensaje de error
			
				preg_match("/for key '([^']+)'/", $e->errorInfo[2], $matches);
				
				if (isset($matches[1])) {
					
					echo json_encode(['status' => 1, 'error' => 'Error de Duplicidad', 'field' => $matches[1] ]);
					exit();
						
				}
			}
			
		} else {
				
			json_encode(['status' => 1, 'error' => 'Error Desconocido: '.$e->errorInfo[2]]);
			exit();
				
		}
		
	}
}