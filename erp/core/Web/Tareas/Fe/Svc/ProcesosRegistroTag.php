<?php

class Tareas_Fe_Svc_ProcesosRegistroTag
{
    public function registroTag()
    {
    	header('Content-Type: application/json');
    		
    	if ($_POST['Evt_TagDescripcion'] == '') {
			$error['Evt_TagDescripcion'] = 'Ingrese la descripcion.';
		}
    
    	if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}
		
		
		$tareaTag = new Tareas_Ds_TareaTag();
		
		$existColor = $tareaTag->getRow(['tart_color' => $_POST['Evt_TagColor'], 'tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']]);
		$existTag = $tareaTag->getRow(['tart_descripcion' => $_POST['Evt_TagDescripcion'], 'tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']]);
		
		if($existColor){
			
			$error['Evt_TagColor'] = 'Ya tienes un Tag con este color.';
		}
		if($existTag){
			$error['Evt_TagDescripcion'] = 'Ya tienes un Tag con un nombre similar.';
		}
		
		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}
		
		
		
		$data = [
			'tart_prs_id'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'tart_descripcion'	=> $_POST['Evt_TagDescripcion'],
			'tart_color'		=> $_POST['Evt_TagColor']
			];
		
		
		
		
		$idTareaTag = $tareaTag->insert($data);
		
		if($idTareaTag){
			
			$dataTareaTag = $tareaTag->getRow(['tart_id' => $idTareaTag]);
			
			$response = ['status' => STATUS_OK, 'tag' => $dataTareaTag];
			echo json_encode($response);
			exit();
			
		}
        
    }
    
    
    public function asignarTag(){
    	
    	header('Content-Type: application/json');
    	
    	$tarea = new Tareas_Ds_Tarea();
    	
    	$rsTarea = $tarea->getRow(['tar_id' => $_POST['idTarea']]);
    	
    	if($rsTarea['tar_tags'] != ''){
    		
    		$explode = explode(',',$rsTarea['tar_tags']);
    		
			if (!in_array($_POST['idTag'], $explode)) {
				
				$explode [] = $_POST['idTag'];
				
			}
			
			$tags = implode(',', $explode);
    		
    	}else{
    		
    		$tags = $_POST['idTag'];
    		
    	}
    	
    	$idTarea = $tarea->update(['tar_tags' => $tags],['conditions' => 'tar_id = ?', 'bind' => $_POST['idTarea']]);
    	
    	if($idTarea){
    		
    		$response = ['status' => STATUS_OK];
			echo json_encode($response);
			exit();
    		
    	}

    	
    }
    
    
    public function eliminarTagTarea(){
    	header('Content-Type: application/json');
    	
    	$tarea = new Tareas_Ds_Tarea();
    	
    	$rsTarea = $tarea->getRow(['tar_id' => $_POST['idTarea']]);
    	
    	if($rsTarea['tar_tags'] != ''){
    		
    		$explode = explode(',',$rsTarea['tar_tags']);
    		
			if (($clave = array_search($_POST['idTag'], $explode)) !== false) {
    			unset($explode[$clave]);
    			
				}
			
			$tags = implode(',', $explode);
    		
    	}
    	
    	$idTarea = $tarea->update(['tar_tags' => $tags],['conditions' => 'tar_id = ?', 'bind' => $_POST['idTarea']]);
    	
    	if($idTarea){
    		
    		$response = ['status' => STATUS_OK];
			echo json_encode($response);
			exit();
    		
    	}

    }
    
    
    public function eliminarTag(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTareaTag = new Tareas_Ds_TareaTag();
    	
    	$tags = [];
    	
    	foreach($_POST as $key => $item){
    		
		$tags[] = $key;
    		
    	$tblTareaTag->update(['tart_eliminado' => 1],['conditions' => 'tart_id = ?', 'bind' => $key]);
    		
    	}
    	
    	$response = ['status' => STATUS_OK, 'tags' => $tags];
		echo json_encode($response);
		exit();
    	
    }

}
