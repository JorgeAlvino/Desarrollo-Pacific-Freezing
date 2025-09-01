<?php 
use Greenter\Xml\Parser\DespatchParser;
use Greenter\Ws\Reader\DomCdrReader;
use Greenter\Ws\Reader\XmlReader;
use Greenter\Xml\Parser\InvoiceParser;
class Documentos_Fe_Svc_ProcesosRegistroGuias
{
	//Vista general de listado y registro de guias
	/*public function vistaGuiasListado(){
		echo Documentos_Fe_Wgt_ListadoGuias::render();
	}*/
	//Vista Previa de una guia en el listado
	public function vistaPreviaGuia()
	{
		echo Documentos_Fe_Wgt_VistaPreviaGuia::render();
	}
	// Listado de Guias de un documento
	public function listadoGuias(){
		//header('Content-Type: application/json');
		$idDocumento = bmgPrm(4);
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
    	$guias = $tbl_guias->getListadoGuiasPorDocumento($idDocumento);
    	$guias_mostrar = [];
    	foreach($guias as $guia){
    		$key=$guia['guir_id'] ;
    		$tool = '
    		<a id="tool' . $key . '" class="mdl-button mdl-js-button mdl-button--icon">
                            <i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $key . '">
         					<li class="mdl-menu__item">
         						<a class="LG_previewGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">remove_red_eye</i><span>Vista Previa</span></a
         					</li>
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar XML</span></a
         					</li>';
         	if($guia['guir_code_cdr']!='' && $guia['guir_code_cdr']!=NULL){
         				$tool.='
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuiaCdr" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar CDR</span></a
         					</li>';
         	}
         	if($guia['guir_file_pdf']!='' && $guia['guir_file_pdf']!=NULL){
         				$tool.='
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuiaPdf" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar PDF</span></a
         					</li>';
         	}
         	
         	$tool.='<li class="mdl-menu__item">
         						<a class="LG_unlinkGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">link_off</i><span>Desasociar</span></a
         					</li>
         				';
    		$tool.='<li class="mdl-menu__item">
         						<a class="LG_eliminarGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">delete</i><span>Eliminar</span></a
         					</li>
         				</ul>';
    		$guia['identificador']= '<div>'.$guia['guir_serie'] ."-".$guia['guir_correlativo'];
    		if($guia['guir_code_cdr']=='' && $guia['guir_code_cdr']==NULL){
    			$guia['identificador'].='</div>';		
    		}else if($guia['guir_code_cdr']=='0'){
    			$guia['identificador'].='<br>
    									<p style="color:green">'.$guia['guir_description_cdr'].'</p>
    									</div>';
    		}else{
    			$guia['identificador'].='<br>
    									<p style="color:red">'.$guia['guir_description_cdr'].'</p>
    									</div>';
    		}
    		$guia['fecha_registro']= date(' d/m/Y', strtotime($guia['guir_fecha_registro']));
    		$guia['fecha_traslado']= date(' d/m/Y', strtotime($guia['guir_fecha_traslado']));
    		$guia['fecha_emision']= date(' d/m/Y', strtotime($guia['guir_fecha_emision']));
    		$guia['tool']=$tool;
					            	
    		$guias_mostrar[]=$guia;
    	}
		$response = (array("status"=>2,"data"=>$guias_mostrar,"count"=>2));
		$callback = $_GET['callback'];
		echo $callback . '(' . json_encode($response) . ')';
	}
	//Listado Mis Guias
	public function listadoMisGuias(){
		//header('Content-Type: application/json');
		$idDocumento = bmgPrm(4);
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		$todas = bmgPrm(5);
    	$guias = $tbl_guias->getMisGuias($_SESSION[FE_USER_SESSION]['usu_id'],$todas!="true");
    	$guias_mostrar = [];
    	foreach($guias as $guia){
    		$key=$guia['guir_id'] ;
    		$tool = '
    		<a id="tool' . $key . '" class="mdl-button mdl-js-button mdl-button--icon">
                            <i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $key . '">
         					<li class="mdl-menu__item">
         						<a class="LG_previewGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">remove_red_eye</i><span>Vista Previa</span></a>
         					</li>
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar XML</span></a>
         					</li>';
         	if($guia['guir_code_cdr']!='' && $guia['guir_code_cdr']!=NULL){
         				$tool.='
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuiaCdr" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar CDR</span></a>
         					</li>';
         	}
         	if($guia['guir_file_pdf']!='' && $guia['guir_file_pdf']!=NULL){
         				$tool.='
         					<li class="mdl-menu__item">
         						<a class="LG_downloadGuiaPdf" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">get_app</i><span>Descargar PDF</span></a>
         					</li>';
         	}
         	
         	
    		$tool.='<li class="mdl-menu__item">
         						<a class="LG_eliminarGuia" data-idkey="' . $guia['guir_id'] . '">
         							<i class="material-icons">delete</i><span>Eliminar</span></a>
         					</li>
         				</ul>';
         	if($guia['guir_dcu_id']==NULL){
         		$guia['estado']='<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . "SIN DOCUMENTO REGISTRADO". '</p></div> ';
         	}else{
         		$tbl_documento = new Documentos_Ds_DcnDocumento();
         		$dcn_actual = $tbl_documento->getRow(['dcu_id'=>$guia['guir_dcu_id']]);
         		$guia['estado']='<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' .$dcn_actual['dcu_serie_numero'] . '</p></div> ';
         	}
    		$guia['identificador']= '<div>'.$guia['guir_serie'] ."-".$guia['guir_correlativo'];
    		if($guia['guir_code_cdr']=='' && $guia['guir_code_cdr']==NULL){
    			$guia['identificador'].='</div>';		
    		}else if($guia['guir_code_cdr']=='0'){
    			$guia['identificador'].='<br>
    									<p style="color:green">'.$guia['guir_description_cdr'].'</p>
    									</div>';
    		}else{
    			$guia['identificador'].='<br>
    									<p style="color:red">'.$guia['guir_description_cdr'].'</p>
    									</div>';
    		}
    		$guia['fecha_registro']= date(' d/m/Y', strtotime($guia['guir_fecha_registro']));
    		$guia['fecha_traslado']= date(' d/m/Y', strtotime($guia['guir_fecha_traslado']));
    		$guia['fecha_emision']= date(' d/m/Y', strtotime($guia['guir_fecha_emision']));
    		if($todas=="true"){
	    		$tool = '<a class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored LG_cacheGuia" data-idkey="' . $guia['guir_id'] . '">
	         							<i class="material-icons">remove_red_eye</i><span>Agregar a Documento</span></a>';
	 
	    	}
    		$guia['tool']=$tool;
					            	
    		$guias_mostrar[]=$guia;
    	}
    	
		$response = (array("status"=>2,"data"=>$guias_mostrar,"count"=>2));
		$callback = $_GET['callback'];
		echo $callback . '(' . json_encode($response) . ')';
	}
	//Funcionalidad de botón agregar, para guias de remision
	public function agregarGuia(){
		header('Content-Type: application/json');
		
		if($_POST['infoXml'] == ''){
			
			echo json_encode(['status' => 1, 'error' => 'Por favor subir el xml']);
			exit();
		}
		
		$idDocumento = $_POST['idDocumento'];
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$json = json_decode($_POST['infoXml']);
		
		$verificarExistencia = $tbl_guias->verificarExistencia($json->serie,$json->numero);

		if($verificarExistencia!= false){
			
			$guia= $verificarExistencia;
			
			if($guia['guir_dcu_id']==$idDocumento){
				
				//unset($_SESSION['_prepareGuia']['archivo_xml'] );
				unset($_SESSION['_prepareGuia']['archivo_cdr'] );
				//unset($_SESSION['_prepareGuia']['archivo_pdf'] );
				echo json_encode(array("status"=>1,"error"=>"La guía ya se encuentrada registrada en este documento. Verifiquelo!"));
				
			}else{
				
				$tblPersona = new Personas_Ds_Persona();
				$persona = $tblPersona->getDatosPersonaById($guia['guir_usu_creator_id']);
				$nombreCompleto =$persona['prs_nombres'].", ".$persona['prs_apellido_paterno']." ".$persona['prs_apellido_materno'];
				//unset($_SESSION['_prepareGuia']['archivo_xml'] );
				unset($_SESSION['_prepareGuia']['archivo_cdr'] );
				//unset($_SESSION['_prepareGuia']['archivo_pdf'] );
				echo json_encode(array("status"=>1,"error"=>"Esta guía ya fue registrada en otro documento por ".$nombreCompleto));
			}
			
		}else{
			
			$dataGuia = [
				'guir_serie'=>$json->serie,
				'guir_correlativo'=>$json->numero,
				'guir_fecha_emision'=>date('Y-m-d', strtotime($json->fecha_emision)),
				'guir_fecha_traslado'=>date('Y-m-d', strtotime($json->envio->fecTraslado->date)),
				'guir_fecha_registro'=>date('Y-m-d', strtotime('now')),
				'guir_usu_creator_id'=>$_SESSION[FE_USER_SESSION]['usu_id'],
				'guir_tipo'=>"09",
				'guir_emisor_razon_social'=>$json->company->razonSocial,
				'guir_emisor_ruc'=>$json->company->ruc,
				'guir_destinatario_ruc'=>$json->destinatario->numDoc,
				'guir_content_json'=>$_POST['infoXml'],
				'guir_code_cdr'=>$_POST['code_cdr'],
				'guir_description_cdr'=>$_POST['description_cdr'] ,
				'guir_file_xml' => $_POST['_RD_iptDocumentoXml_File'].'.'.$_POST['_RD_iptDocumentoXml_Ext'],
				'guir_name_xml' => $_POST['_RD_iptDocumentoXml_Name'],
				'guir_file_cdr'=>($_SESSION['_prepareGuia']['archivo_cdr'])?$_SESSION['_prepareGuia']['archivo_cdr']['file']:'',
				'guir_file_pdf'=>($_POST['_RD_iptDocumentoPdf_File'] != '') ? $_POST['_RD_iptDocumentoPdf_File'].'.'.$_POST['_RD_iptDocumentoPdf_Ext'] :'',
				'guir_name_pdf' => ($_POST['_RD_iptDocumentoPdf_File'] != '') ? $_POST['_RD_iptDocumentoPdf_Name'] : ''
			];
			if($idDocumento !== "usu"){
				$dataGuia['guir_dcu_id'] = $idDocumento;
			}
			$idtbl = $tbl_guias->insert($dataGuia);
			if(!$idtbl){
				echo json_encode(array("status"=>1,"error"=>"Hubo un problema al registrar la guía"));
			}
			$rsGuia=$tbl_guias->getRow(["guir_id"=>intval($idtbl)]);
			$rsDocumento = $tblDcnDocumento->getRow(['dcu_id'=>($idDocumento)]);
			
			$fileInfo = $_SESSION['_prepareGuia']['archivo_xml'];
			//pasar documento de carpeta temporal a una de la empresa
			if (file_exists(DATA_DIR . DS . 'tmp' . DS . $_POST['_RD_iptDocumentoXml_File'].'.'.$_POST['_RD_iptDocumentoXml_Ext'])) {
				//@rename(DATA_DIR . DS . 'tmp' . DS . $_POST['_RD_iptDocumentoXml_File'].'.'.$_POST['_RD_iptDocumentoXml_Ext'], constant('DIR_DOCUMENTOS_EMP_FILES_' .$rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_' . $idtbl . '_' . $fileInfo['file']);
				@rename(DATA_DIR . DS . 'tmp' . DS . $_POST['_RD_iptDocumentoXml_File'].'.'.$_POST['_RD_iptDocumentoXml_Ext'], DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'xml' . DS . 'dcn_guia_' . $idtbl . '_' . $_POST['_RD_iptDocumentoXml_File'].'.'.$_POST['_RD_iptDocumentoXml_Ext']);
					
				if ($_POST['code_cdr'] != '') {
					@rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareGuia']['archivo_cdr']['file'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_cdr_' . $idtbl . '_' . $_SESSION['_prepareGuia']['archivo_cdr']['file']);
				}
				if($_POST['_RD_iptDocumentoPdf_File'] != ''){
					//@rename(DATA_DIR . DS . 'tmp' . DS . $_POST['_RD_iptDocumentoPdf_File'].'.'.$_POST['_RD_iptDocumentoPdf_Ext'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_pdf_' . $idtbl . '_' . $_POST['_RD_iptDocumentoPdf_File'].'.'.$_POST['_RD_iptDocumentoPdf_Ext']);
					@rename(DATA_DIR . DS . 'tmp' . DS . $_POST['_RD_iptDocumentoPdf_File'].'.'.$_POST['_RD_iptDocumentoPdf_Ext'], DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'pdf' . DS .  'dcn_guia_pdf_' . $idtbl . '_' . $_POST['_RD_iptDocumentoPdf_File'].'.'.$_POST['_RD_iptDocumentoPdf_Ext']);
				}
				$name =  constant('DIR_DOCUMENTOS_EMP_FILES_' .$rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_' . $idtbl . '_' . $fileInfo['file'];
				//unset($_SESSION['_prepareGuia']['archivo_xml'] );
				unset($_SESSION['_prepareGuia']['archivo_cdr'] );
				//unset($_SESSION['_prepareGuia']['archivo_pdf'] );
				echo json_encode(array("status"=>2,"id-guia"=>$idtbl,'name'=>$name));
			}else{
				echo json_encode(array("status"=>1,"error"=>"Error a encontrar el archivo"));
			}
			
		}
	}
	//Asociar una guia existente al documento actual
	public function linkGuia(){
		header('Content-Type: application/json');
		$idGuia = $_POST['idGuiaSeleccionada'];
		if($idGuia == 0){
			echo json_encode(array("status"=>1,"error"=>"Debe seleccionar una guía"));
			exit();
		}
		$idDocumento = $_POST['idDocumento'];
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		$idEliminado = $tbl_guias->update(['guir_dcu_id' => $idDocumento], ['conditions' => 'guir_id = ?', 'bind' => [$idGuia]]);
		if(!$idEliminado){
			echo json_encode(array("status"=>1,"error"=>"Hubo un problema al asociar la guía"));
		}
		$misGuias = $tbl_guias->getMisGuias($_SESSION[FE_USER_SESSION]['usu_id'],false);
		$contenidoSelect = "<option value='0'>Seleccione...</option>";
		foreach($misGuias as $miGuia){
			$contenidoSelect.="<option value='".$miGuia['guir_id']."'>".$miGuia['guir_serie']."-".$miGuia['guir_correlativo']."</option>";
		}
		//unlink($name =  constant('DIR_DOCUMENTOS_EMP_FILES_' .$rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_' . $idtbl . '_' . $fileInfo['file']);
		echo json_encode(array("status"=>2,"data"=>$idEliminado, "contenido"=>$contenidoSelect));
	}
	//Desasociar una guia del documento actual
	public function unlinkGuia(){
		header('Content-Type: application/json');
		$idGuia = $_POST['idKey'];
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		$idEliminado = $tbl_guias->update(['guir_dcu_id' => NULL], ['conditions' => 'guir_id = ?', 'bind' => [$idGuia]]);
		if(!$idEliminado){
			echo json_encode(array("status"=>1,"error"=>"Hubo un problema al desasociar la guía"));
		}
		$misGuias = $tbl_guias->getMisGuias($_SESSION[FE_USER_SESSION]['usu_id'],false);
		$contenidoSelect = "<option value='0'>Seleccione...</option>";
		foreach($misGuias as $miGuia){
			$contenidoSelect.="<option value='".$miGuia['guir_id']."'>".$miGuia['guir_serie']."-".$miGuia['guir_correlativo']."</option>";
		}
		//unlink($name =  constant('DIR_DOCUMENTOS_EMP_FILES_' .$rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_' . $idtbl . '_' . $fileInfo['file']);
		echo json_encode(array("status"=>2,"data"=>$idEliminado, "contenido"=>$contenidoSelect));
	}
	//Eliminar una guía del listado de guias
	public function eliminarGuia(){
		header('Content-Type: application/json');
		$idGuia = $_POST['idKey'];
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		//$idEliminado = $tbl_guias->delete('guir_id = '.$idGuia);
		
		$idEliminado = $tbl_guias->update(['guir_estado' => 0], ['conditions' => 'guir_id = ?', 'bind' => [$idGuia]]);
		
		if(!$idEliminado){
			echo json_encode(array("status"=>1,"error"=>"Hubo un problema al eliminar la guía"));
		}
		unlink($name =  constant('DIR_DOCUMENTOS_EMP_FILES_' .$rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_' . $idtbl . '_' . $fileInfo['file']);
		echo json_encode(array("status"=>2,"data"=>$idEliminado));
	}
	/*-----------InitXML------------*/
	//Cargar el xml de guia en archivo temporal y en la sesion
	public function cargarDocumentoXml()
	{
		header('Content-Type: application/json');

		$file = [];

		$archivoXml = new Upload($_FILES['RD_iptDocumentoXml']);
		
		if ($archivoXml->uploaded) {
			$newFileName = str_replace(' ', '', $archivoXml->file_src_name_body);

			$archivoXml->file_new_name_body = $newFileName;
			$archivoXml->file_new_name_ext = $archivoXml->file_src_name_ext;
			$archivoXml->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivoXml->processed) {

				$file =	[
					'nombre' 	=> $newFileName,
					'extension' => $archivoXml->file_src_name_ext,
					'file' 		=> $newFileName . '.' . $archivoXml->file_src_name_ext
				];

				$archivoXml->Clean();

				//$_SESSION['_prepareGuia']['archivo_xml'] = $file;
			}
		}

		echo json_encode($file);
	}
	//Eliminar el xml de guia del archivo temporal y de la sesion
	public function removerDocumentoXml()
	{
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
				unset($_SESSION['_prepareGuia']['archivo_xml'] );
			}
		}
	}
	//Procesar el xml de guia de la sesion y obtener sus datos para formulario
	public function procesarDocumentoXml()
	{
		header('Content-Type: application/json');
		
		if (file_exists(DATA_DIR . DS . 'tmp' . DS . $_POST['fileArchivoTmp'].'.'.$_POST['fileArchivoExtUpload'])) {
			
			$xml = file_get_contents(DATA_DIR . DS . 'tmp' . DS . $_POST['fileArchivoTmp'].'.'.$_POST['fileArchivoExtUpload']);
			
			$destpatchParser = new DespatchParser();
			$rsDocumento = $destpatchParser->parse($xml);
			
			$tblDcnGuia= new Documentos_Ds_DcnDocumentoGuia();
				
			/*	$verificarExistenciaGuia = $tblDcnGuia->verificarExistencia( $rsDocumento->getSerie(), $rsDocumento->getCorrelativo(),$rsDocumento->getCompany()->getRuc());

				if ($verificarExistenciaGuia) {
					$tblPersona = new Personas_Ds_Persona();
					$rsPersona = $tblPersona->getDatosPersonaById($verificarExistenciaGuia['guir_usu_creator_id']);
					$nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

					//echo json_encode(['status' => 1, 'error' => 'La guía ya se encuentra registrada por: ' . $nombrePersonaFormat, 'data' => $rsDocumento->getClient()]);
					echo json_encode(['status' => 1, 'error' => 'La guía ya se encuentra registrada por: ' . $nombrePersonaFormat]);
					exit();
				}*/
				
				$frmDocumento['file'] = $_POST['fileArchivoTmp'].'.'.$_POST['fileArchivoExtUpload'];


			
				$frmDocumento['tipoDoc'] = $rsDocumento->getTipoDoc();//Validar con 09 y 31
				$frmDocumento['serie'] = $rsDocumento->getSerie();
				$frmDocumento['numero'] = $rsDocumento->getCorrelativo();
				$frmDocumento['observacion'] = $rsDocumento->getObservacion();
				$frmDocumento['fecha_emision'] = $rsDocumento->getFechaEmision()->format('Y-m-d');
				$company = null;
				if($rsDocumento->getCompany()!=null){
					$company = array(
						"ruc"=>$rsDocumento->getCompany()->getRuc(),
						"razonSocial"=>$rsDocumento->getCompany()->getRazonSocial(),
						"nombreComercial"=>$rsDocumento->getCompany()->getNombreComercial(),
						"address"=>$rsDocumento->getCompany()->getAddress(),
						"email"=>$rsDocumento->getCompany()->getEmail(),
						"telephone"=>$rsDocumento->getCompany()->getTelephone(),
					);
				}
				$frmDocumento['company'] = $company;
				$destinatario = null;
				if($rsDocumento->getDestinatario()!=null){
					$destinatario = array(
						"tipoDoc"=>$rsDocumento->getDestinatario()->getTipoDoc(),
						"numDoc"=>$rsDocumento->getDestinatario()->getNumDoc(),
						"rznSocial"=>$rsDocumento->getDestinatario()->getRznSocial(),
						"address"=>$rsDocumento->getDestinatario()->getAddress(),
						"email"=>$rsDocumento->getDestinatario()->getEmail(),
						"telephone"=>$rsDocumento->getDestinatario()->getTelephone(),
					);
					$id_empresa_actual=$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
					$tbl_empresa = new Empresas_Ds_Empresa();
					$empresa_actual = $tbl_empresa->getEmpresaId($id_empresa_actual);
					if($rsDocumento->getDestinatario()->getNumDoc()!=$empresa_actual['emp_ruc']){
						$this->removerDocumentoXml();
						echo json_encode(['status' => 1, 'error' => "El documento no pertenece a la empresa actual"]);
						exit();
					}
				}
				$frmDocumento['destinatario'] = $destinatario;
				$frmDocumento['tercero'] = $rsDocumento->getTercero();
				$envio = null;
				if($rsDocumento->getEnvio()!=null){
					$transportista = null;
					if($rsDocumento->getEnvio()->getTransportista()!= null){
						$transportista = array(
							"tipoDoc"=>$rsDocumento->getEnvio()->getTransportista()->getTipoDoc(),
							"numDoc"=>$rsDocumento->getEnvio()->getTransportista()->getNumDoc(),
							"rznSocial"=>$rsDocumento->getEnvio()->getTransportista()->getRznSocial(),
							"placa"=>$rsDocumento->getEnvio()->getTransportista()->getPlaca(),
							"choferTipoDoc"=>$rsDocumento->getEnvio()->getTransportista()->getChoferTipoDoc(),
							"choferDoc"=>$rsDocumento->getEnvio()->getTransportista()->getChoferDoc(),
						);
					}
					$llegado = null;
					if($rsDocumento->getEnvio()->getLlegada()!=null){
						$llegada = array(
							"ubigeo"=>$rsDocumento->getEnvio()->getLlegada()->getUbigueo(),
							"direccion"=>$rsDocumento->getEnvio()->getLlegada()->getDireccion(),
						);
					}
					$partida= null;
					if($rsDocumento->getEnvio()->getPartida()!=null){
						$partida = array(
							"ubigeo"=>$rsDocumento->getEnvio()->getPartida()->getUbigueo(),
							"direccion"=>$rsDocumento->getEnvio()->getPartida()->getDireccion(),
						);
					}
					$envio = array(
						"codTraslado"=>$rsDocumento->getEnvio()->getCodTraslado(),
						"desTraslado"=>$rsDocumento->getEnvio()->getDesTraslado(),
						"isIndTransbordo"=>$rsDocumento->getEnvio()->isIndTransbordo(),
						"pesoTotal"=>$rsDocumento->getEnvio()->getPesoTotal(),
						"undPesoTotal"=>$rsDocumento->getEnvio()->getUndPesoTotal(),
						"numBultos"=>$rsDocumento->getEnvio()->getNumBultos(),
						"modTraslado"=>$rsDocumento->getEnvio()->getModTraslado(),
						"fecTraslado"=>$rsDocumento->getEnvio()->getFecTraslado(),
						"numContenedor"=>$rsDocumento->getEnvio()->getNumContenedor(),
						"codPuerto"=>$rsDocumento->getEnvio()->getCodPuerto(),
						"transportista"=>$transportista,
						"llegada"=>$llegada,
						"partida"=>$partida,
					);
				}
				$frmDocumento['envio'] = $envio;
				$frmDocumento['docBaja'] = $rsDocumento->getDocBaja();
				$frmDocumento['relDoc'] = $rsDocumento->getRelDoc();
				$details = $rsDocumento->getDetails();
				$detalles = [];
				foreach($details as $detail){
					$d=array();
					$d['codigo']=$detail->getCodigo();
					$d['descripcion']=$detail->getDescripcion();
					$d['unidad']=$detail->getUnidad();
					$d['cantidad']=$detail->getCantidad();
					$d['codProdSunat']=$detail->getCodProdSunat();
					$detalles[]=$d;
				}
				$frmDocumento['details']=$detalles;
				$frmDocumento['name'] = $rsDocumento->getName();

				$json=json_encode($frmDocumento);
				echo json_encode(['status' => 2, 'documento' => $frmDocumento,'json'=>$json]);
				exit();
			}
		
	}
	//Funcionalidad de descargar documento XML
	public function getDocumentoXml()
    {
        $idGuia = $_POST['idKey'];

        $tblDcnGuia= new Documentos_Ds_DcnDocumentoGuia();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $rsGuia = $tblDcnGuia->getRow(['guir_id' => $idGuia]);
        $rsDocumento = $tblDcnDocumento->getRow(['dcu_id'=>$rsGuia['guir_dcu_id']]);

        if ($rsGuia !== FALSE) {
        	//$json = json_decode($rsGuia['guir_content_json']);
        					
            if (file_exists(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'xml' . DS . 'dcn_guia_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_xml'])) {
                
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' .  $rsGuia['guir_name_xml'] . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'xml' . DS . 'dcn_guia_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_xml']));

                try {
                    $page = file_get_contents(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'xml' . DS . 'dcn_guia_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_xml']);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo "No se encontró el archivo";
            }
        }
    }
/*------------EndXML------------*/
/*----------Init CDR------------*/
	//Cargar documento XML en un archivo temporal y en la sesion
	public function cargarDocumentoCdr()
	{
		header('Content-Type: application/json');

		$file = [];

		$archivoCdr = new Upload($_FILES['RD_iptDocumentoCdr']);

		if ($archivoCdr->uploaded) {
			$newFileName = str_replace(' ', '', $archivoCdr->file_src_name_body);
			
			$archivoCdr->file_new_name_body = $newFileName;
			$archivoCdr->file_new_name_ext = $archivoCdr->file_src_name_ext;
			$archivoCdr->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivoCdr->processed) {
				$file = [
					'nombre'	=> $newFileName,
					'extension' => $archivoCdr->file_src_name_ext,
					'file' 		=> $newFileName . '.' . $archivoCdr->file_src_name_ext
				];

				$archivoCdr->Clean();

				$_SESSION['_prepareGuia']['archivo_cdr'] = $file;
			}
		}

		echo json_encode($_SESSION['_prepareGuia']['archivo_cdr']);
	}
	//Eliminar documento XML del archivo temporal y de la sesion
	public function removerDocumentoCdr()
	{
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
				unset($_SESSION['_prepareGuia']['archivo_cdr']);
			}
		}
	}
	
	public function procesarDocumentoCdr()
	{
		header('Content-Type: application/json');

		$fileInfoXml = $_SESSION['_prepareGuia']['archivo_xml'];
		$fileInfoCdr = $_SESSION['_prepareGuia']['archivo_cdr'];

		if (count($fileInfoCdr) > 0) {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoCdr['file'])) {
				
				/*$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

				if ($tblDcnDocumentoSunat->verificarDocumentoCdrGuardado($fileInfoCdr['file'])) {
					$response = ['status' => 1, 'error' => 'El documento CDR ya se encuentra registrado.'];

					echo json_encode($response);
					exit();
				}

				$fileXml = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoXml['file']);

				$invoiceParser = new InvoiceParser();

				$rsDocumento = $invoiceParser->parse($fileXml);

				$xmlSerieNumero = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo(); */

				$cdrReader = new DomCdrReader(new XmlReader());

				$fileCdr = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $fileInfoCdr['file']);

				$result = $cdrReader->getCdrResponse($fileCdr);
				
				$xmlResponseId = $result->getId(); // Código de la factura
				$xmlResponseCode = $result->getCode();
				$xmlResponseDescription = $result->getDescription();
				$xmlResponseNotes = $result->getNotes();

				/*print($xmlResponseId);
				print('------');
				print($xmlSerieNumero);
				exit()
				if ($xmlResponseId != $xmlSerieNumero) {
					echo json_encode(['status' => 1, 'error' => 'El documento CDR no coincide con los datos del documento XML.']);
					exit();
				}*/

				$response = ['status' => 2, 'id'=>$xmlResponseId,'code' => $xmlResponseCode, 'description' => $xmlResponseDescription,'notes'=>$xmlResponseNotes];

				$_SESSION['_prepareGuia']['contenido_cdr'] = $response;

				echo json_encode($response);
				exit();
			}else{
				echo "No existe el documento";
			}
		}
		else{
			echo "Archivos no detectados";
		}
	}
	//Funcionalidad de descargar documento Cdr
	public function getDocumentoCdr()
    {
        $idGuia = $_POST['idKey'];

        $tblDcnGuia= new Documentos_Ds_DcnDocumentoGuia();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $rsGuia = $tblDcnGuia->getRow(['guir_id' => $idGuia]);
        $rsDocumento = $tblDcnDocumento->getRow(['dcu_id'=>$rsGuia['guir_dcu_id']]);

        if ($rsGuia !== FALSE) {
        					
            if (file_exists(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_cdr_' . $idGuia . '_' . $rsGuia['guir_file_cdr'])) {
                
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $rsGuia['guir_file_cdr']  . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_cdr_' . $idGuia . '_' . $rsGuia['guir_file_cdr']));

                try {
                    $page = file_get_contents(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_cdr_' . $idGuia . '_' . $rsGuia['guir_file_cdr']);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo "No se encontró el archivo".constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_cdr_' . $idGuia . '_' . $rsGuia['guir_file_cdr'];
            }
        }
    }
    /*-------------EndCdr-----------*/
    /*-------------Init Pdf---------*/
    //Cargar documento PDF en un archivo temporal y en la sesion
	public function cargarDocumentoPdf()
	{
		header('Content-Type: application/json');

		$file = [];

		$archivoPdf = new Upload($_FILES['RD_iptDocumentoPdf']);

		if ($archivoPdf->uploaded) {
			$newFileName = str_replace(' ', '', $archivoPdf->file_src_name_body);
			
			$archivoPdf->file_new_name_body = $newFileName;
			$archivoPdf->file_new_name_ext = $archivoPdf->file_src_name_ext;
			$archivoPdf->process(DIR_DOCUMENTOS_FILES_TMP);

			if ($archivoPdf->processed) {
				$file = [
					'nombre'	=> $newFileName,
					'extension' => $archivoPdf->file_src_name_ext,
					'file' 		=> $newFileName . '.' . $archivoPdf->file_src_name_ext
				];

				$archivoPdf->Clean();

				$_SESSION['_prepareGuia']['archivo_pdf'] = $file;
			}
		}

		echo json_encode($_SESSION['_prepareGuia']['archivo_pdf']);
	}
	//Eliminar documento PDF del archivo temporal y de la sesion
	public function removerDocumentoPdf()
	{
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
				unset($_SESSION['_prepareGuia']['archivo_pdf']);
			}
		}
	}
	//Funcionalidad de descargar documento Pdf
	public function getDocumentoPdf()
    {
        $idGuia = $_POST['idKey'];

        $tblDcnGuia= new Documentos_Ds_DcnDocumentoGuia();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $rsGuia = $tblDcnGuia->getRow(['guir_id' => $idGuia]);
        $rsDocumento = $tblDcnDocumento->getRow(['dcu_id'=>$rsGuia['guir_dcu_id']]);

        if ($rsGuia !== FALSE) {
        					
            if (file_exists(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'pdf' . DS . 'dcn_guia_pdf_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_pdf'])) {
                
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $rsGuia['guir_name_pdf']  . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'pdf' . DS . 'dcn_guia_pdf_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_pdf']));

                try {
                    $page = file_get_contents(DATA_DIR . DS . 'documentos' . DS . 'guias' . DS . 'pdf' . DS . 'dcn_guia_pdf_' . $rsGuia['guir_id'] . '_' . $rsGuia['guir_file_pdf']);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo "No se encontró el archivo".constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['dcu_emp_id']) . DS . 'dcn_guia_pdf_' . $idGuia . '_' . $rsGuia['guir_file_pdf'];
            }
        }
    }
}