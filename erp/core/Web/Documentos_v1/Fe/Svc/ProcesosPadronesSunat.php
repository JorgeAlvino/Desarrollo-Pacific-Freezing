<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '600');

class Documentos_Fe_Svc_ProcesosPadronesSunat
{
    public function __construct()
    {
        // Definir la función anónima que recibe una tabla y devuelve las variables correspondientes
        $this->table = function($table, $datos) {
            $result = [];
            switch ($table) {
                case 'Contribuyente':
                    $result['table'] = new Documentos_Ds_PadronSunatContribuyente();
                    $result['id'] = 'pad_sunt_cont_id';
                    $result['ruc'] = 'pad_sunt_cont_ruc';
                    $datos->pad_sunt_file_type = $table;
                    break;
                case 'Retenedor':
                    $result['table'] = new Documentos_Ds_PadronSunatRetenedor();
                    $result['id'] = 'pad_sunt_ret_id';
                    $result['ruc'] = 'pad_sunt_ret_ruc';
                    $datos->pad_sunt_file_type = $table;
                    break;
                case 'PercepcionVentaInterna':
                    $result['table'] = new Documentos_Ds_PadronSunatPercepcionVentaInterna();
                    $result['id'] = 'pad_sunt_pvi_id';
                    $result['ruc'] = 'pad_sunt_pvi_ruc';
                    $datos->pad_sunt_file_type = $table;
                    break;
                case 'Percepcion':
                    $result['table'] = new Documentos_Ds_PadronSunatPercepcion();
                    $result['id'] = 'pad_sunt_per_id';
                    $result['ruc'] = 'pad_sunt_per_ruc';
                    $datos->pad_sunt_file_type = $table;
                    break;
                case 'File':
                    $result['table'] = new Documentos_Ds_PadronSunatFile();
                    $result['id'] = 'pad_sunt_file_id';
                    $datos->pad_sunt_file_usu = $_SESSION[FE_USER_SESSION]['usu_id'];
                    $datos->pad_sunt_file_ip = $_SESSION[FE_USER_SESSION]['__ip_local'];
                    break;
                default:
                	throw new InvalidArgumentException("Tabla no reconocida: " . $table);
            	
            }
            
            return $result;
        	
        };
    	
    }
    
    public function ProcesarArchivo(){
		header('Content-Type: application/json');
		
		$datos = json_decode($_POST['datos']);
		
		if (file_exists(DATA_DIR . DS . 'tmp' . DS . $datos->pad_sunt_file_temp.'.'.$datos->pad_sunt_file_extencion)) {
			
			$contenido = file_get_contents(DATA_DIR . DS . 'tmp' . DS . $datos->pad_sunt_file_temp.'.'.$datos->pad_sunt_file_extencion);
			$lineas = explode('|', $contenido);
			
			echo json_encode(['status' => 2, 'success' => 'Archivo Procesado.', 'count' => ((count($lineas) - 1) / 9) * 100]);
			exit();
			
		}
    	
    	echo json_encode(['status' => 1, 'Error. No se encontro el archivo']);
    	exit();
    	
    }
    
    public function RegistrarDatos(){
        
        header('Content-Type: application/json');
   
        $datos = json_decode($_POST['datos']);
        
        $dataTable = ($this->table)($_POST['type'], $datos);
        
        $column = explode('_',$dataTable['id']);
        end($column);
        
        $contenido = file_get_contents(DATA_DIR . DS . 'tmp' . DS . $datos->pad_sunt_file_temp.'.'.$datos->pad_sunt_file_extencion);
        
        $lineas = explode('|', $contenido);
        
        $dataTable['table']->delete($dataTable['id'].' >= 1');
        
        for($x = 4; $x < (count($lineas) - 1); ){
            
            $column[key($column)] = 'ruc';
            $array[implode('_', $column)] = intval($lineas[$x]);
            $x++;
            
            $column[key($column)] = 'nombre';
            $array[implode('_', $column)] = utf8_encode($lineas[$x]);
            $x++;
            
            $fecha = DateTime::createFromFormat('d/m/Y', $lineas[$x]);
            
            $column[key($column)] = 'fecha_inicio';
            $array[implode('_', $column)] = $fecha->format('Y-m-d');
            $x++;
            
            $column[key($column)] = 'resolucion';
            $array[implode('_', $column)] = $lineas[$x];
            $x++;
            
            $column[key($column)] = 'usu';
            $array[implode('_', $column)] = $_SESSION[FE_USER_SESSION]['usu_id'];
            
            $column[key($column)] = 'ip';
            $array[implode('_', $column)] = $_SESSION[FE_USER_SESSION]['__ip_local'];
            
            $dataTable['table']->insert($array);
            
        }
        
        $dataFile = ($this->table)('File', $datos);
        
        $insertFile = $dataFile['table']->insert((array)$datos);
        
        if($insertFile){
        	
        	@rename(DATA_DIR . DS . 'tmp' . DS . $datos->pad_sunt_file_temp.'.'.$datos->pad_sunt_file_extencion, DATA_DIR . DS . 'padrones' . DS . strtolower($_POST['type']) . DS . strtolower($_POST['type']). '_' . $insertFile . '_usu_' . $_SESSION[FE_USER_SESSION]['usu_id'] . '.' . $datos->pad_sunt_file_extencion);
        }
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Completo']);
     	exit();
        
    }
    
    public function getListado()
    {
        
        header('Content-Type: application/json');
        $callback = $_GET['callback'];
        
        if ($_POST['params'] != '') {
            $params = json_decode($_POST['params']);
        }
        
        $datos = json_decode($_POST['datos'])[0];
        
        $dataTable = ($this->table)($datos->table, []);
        
        $rsPadronSunat = $dataTable['table']->getListado($params);
        
        echo $callback . '(' . json_encode(['data' => $rsPadronSunat['rs'], 'count' => $rsPadronSunat['total']]) . ')';
    	
    }
    
}