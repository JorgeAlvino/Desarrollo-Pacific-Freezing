<?php

class Main_Fe_Svc_ProcesosSubirArchivos
{
     public function cargarArchivos()
    {
        header('Content-Type: application/json');
        
        foreach($_FILES as $file){
        	
        	$archivo = new Upload($file);
        	
        }
		
        $date = new DateTime('now');

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = strtolower(substr($archivo->file_src_pathname, 4)).'_'.$date->format('YmdHis');
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . 'tmp');

            if ($archivo->processed) {
                $file = [
                    'nombre' => str_replace ( ["|", ",", "$","&","%",'"',"'","!"], '', $archivo->file_src_name),
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $archivo->file_dst_name_body,
                    'isImage' => $archivo->file_is_image
                ];
                
                $archivo->Clean();
            }
        }

		
        echo json_encode($file);
    }
    
    
    public function removerArchivos(){
    	
    	header('Content-Type: application/json');
    	
    	echo json_encode(['status' => 2]);
    }
    
    public function borrarArchivo()
	{
		header('Content-Type: application/json');
		
		$archivo = explode('|',$_POST['archivo']);

		if ($_POST['archivo'] != '') {
			
			unlink(DATA_DIR . DS . 'tmp'. DS . $archivo[0].'.'.$archivo[1]);
		}
		
		echo json_encode(['status' => 2, 'file' => $archivo[2]]);
	}
    
    
     public function descargarArchivoTemporal()
	{
		
		$archivo = explode('|', $_POST['archivo']);
		
		if(file_exists(DATA_DIR.DS.'tmp'.DS. $archivo[0].'.'.$archivo[1]))
		{
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="'.$archivo[2].'"');
			header('Content-Transfer-Encoding: binary');
			header('Cache-Control: must-revalidate');
			header('Content-Length: '.filesize(DATA_DIR.DS.'tmp'.DS.$archivo[0].'.'.$archivo[1]));
			
			try{
				$page = file_get_contents(DATA_DIR.DS.'tmp'.DS.$archivo[0].'.'.$archivo[1]);
				echo $page;
				header('Set-Cookie: fileDownload=true; path=/');
			}catch(Exception $e){
				header('Set-Cookie: fileDownload=false; path=/');	
			}
			exit();
		}
				
			
	}
}