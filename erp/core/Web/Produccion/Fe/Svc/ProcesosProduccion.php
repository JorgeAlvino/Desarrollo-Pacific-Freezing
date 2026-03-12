<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

//use Greenter\Ws\Reader\XmlReader;
use Greenter\Xml\Parser\InvoiceParser;
use Greenter\Xml\Parser\ReceiptParser;
use Greenter\Xml\Parser\NoteParser;
use Greenter\Xml\Parser\DespatchParser;
use Greenter\Ws\Reader\DomCdrReader;

use Greenter\Xml\XmlReader;

use Greenter\Model\Sale\Document;


// //use Greenter\Ws\Reader\XmlReader;
// use Greenter\Reader\XmlReaderException;

class Produccion_Fe_Svc_ProcesosProduccion
{
    private $table;
    private $old_bitacora;
    private $new_bitacora;

    protected function selectTable($table, $datos){

        header('Content-Type: application/json');

        $listTable = [
            'Bitacora' => new Bitacora_Ds_Bitacora(),
            'Programacion' => new Ventas_Ds_VentaProgramacion(),
            'ProgramacionAccion' => new Ventas_Ds_VentaProgramacionAccion(),
            'ProgramacionOrdenProduccion' => new Ventas_Ds_VentaProgramacionOrdenProduccion(),
            'ProgramacionOrdenProduccionProducto' => new Ventas_Ds_VentaProgramacionOrdenProduccionProducto(),
            'ProgramacionOrdenProduccionGuia' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuia(),
            'ProgramacionOrdenProduccionGuiaProducto' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto(),
            'ProgramacionOrdenProduccionGuiaArchivo' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaArchivo(),
            'ProgramacionOrdenProduccionGuiaAccion' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaAccion(),
            'ProgramacionOrdenProduccionGuiaPrecinto' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecinto(),
            'ProgramacionOrdenProduccionGuiaPrecintoArchivo' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo(),
            'ProduccionProgramacionOrdenProduccionVersion' => new Produccion_Ds_ProduccionProgramacionOrdenProduccionVersion(),
            'ExportacionesProgramacionOrdenProduccionMain' => new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain(),
            'Directorio' => new Main_Ds_Directorio()
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if(!$datos){

            return;

        }

        if($table === 'Directorio'){

            if($_FILES['ArchivoFile']){

                 // Tipos de archivos permitidos
                 $tiposPermitidos = [
                    'application/pdf' => [
                        'icono' => 'file pdf',
                        'color' => 'red'
                    ], //.pdf
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => [
                        'icono' => 'file word',
                        'color' => 'blue'
                    ], // .docx
                    'application/msword' => [ 
                        'icono' => 'file word',
                        'color' => 'blue'
                    ], // .doc Antiguo
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => [
                        'icono' => 'file excel',
                        'color' => 'green'
                    ], //.xlsx
                    'application/vnd.ms-excel' => [
                        'icono' => 'file excel',
                        'color' => 'green'
                    ], //.xls Antiguo
                    'audio/mpeg' => [
                        'icono' => 'file audio',
                        'color' => 'grey'
                    ], // .mp3
                    'audio/wav' => [
                        'icono' => 'file audio',
                        'color' => 'grey'
                    ], // .wav
                    'audio/ogg' => [
                        'icono' => 'file audio',
                        'color' => 'grey'
                    ], // .ogg
                    'audio/x-flac' => [
                        'icono' => 'file audio',
                        'color' => 'grey'
                    ], // .flac
                    'video/mp4' => [
                        'icono' => 'file video',
                        'color' => 'grey'
                    ], // .mp4
                    'video/x-msvideo' => [
                        'icono' => 'file video',
                        'color' => 'grey'
                    ], // .avi
                    'video/quicktime' => [
                        'icono' => 'file video',
                        'color' => 'grey'
                    ], // .mov
                    'video/x-matroska' => [
                        'icono' => 'file video',
                        'color' => 'grey'
                    ], // .mkv
                    'application/zip' => [
                        'icono' => 'file archive',
                        'color' => 'grey'
                    ], // .zip
                    'application/x-rar-compressed' => [
                        'icono' => 'file archive',
                        'color' => 'grey'
                    ], // .rar
                    'application/x-7z-compressed' => [
                        'icono' => 'file archive',
                        'color' => 'grey'
                    ], // .7z
                    'image/jpeg' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'image/jpg' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'image/png' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'image/gif' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'image/webp' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'image/svg+xml' => [
                        'icono' => 'file image',
                        'color' => 'grey'
                    ], //.jpeg
                    'text/plain' => [
                        'icono' => 'file alternate',
                        'color' => 'grey'
                    ], // .txt
                    'text/xml' => [
                        'icono' => 'code',
                        'color' => 'grey'
                    ], // .xml
                ];

                if (!array_key_exists($_FILES['ArchivoFile']['type'], $tiposPermitidos)) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo no es permitido.']);
                    exit();

                }

                $upload = new Upload($_FILES['ArchivoFile']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el archivo']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'directorio';

                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->dir_nombre = $upload->file_src_name;
                $datos->dir_extension = $upload->file_src_name_ext;
                $datos->dir_tipo = $upload->file_src_mime;
                $datos->dir_tamaño = $upload->file_src_size;
                $datos->dir_directorio = $directorio.'/'.$name;
                
                $datos->dir_icono = $tiposPermitidos[$upload->file_src_mime]['icono'];
                $datos->dir_color = $tiposPermitidos[$upload->file_src_mime]['color'];
                $datos->dir__dir_id = (empty($_POST['path'])) ? 0 : $_POST['path'];               

            }

            if (isset($datos->dir_fecha_created_)) { unset($datos->dir_fecha_created_); }

            if (isset($datos->dir_fecha_updated_)) { unset($datos->dir_fecha_updated_); }

            if (isset($datos->data)) { unset($datos->data); }

            $datos->dir__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->dir__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->dir__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->dir__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table === 'ProgramacionOrdenProduccionGuia'){

            if($_FILES['prod_prog_ord_prod_gui_nombre_pdf']){

                if($_FILES['prod_prog_ord_prod_gui_nombre_pdf']['type'] != 'application/pdf'){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo no es un pdf']);
                    exit();

                }

                $upload = new Upload($_FILES['prod_prog_ord_prod_gui_nombre_pdf']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el pdf']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'produccion' . DS . 'programacion_orden_produccion' . DS . 'guia_remision' . DS . 'pdf';
    
                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->prod_prog_ord_prod_gui_nombre_pdf = $upload->file_src_name;
                $datos->prod_prog_ord_prod_gui_extension_pdf = $upload->file_src_name_ext;
                $datos->prod_prog_ord_prod_gui_tipo_pdf = $upload->file_src_mime;
                $datos->prod_prog_ord_prod_gui_tamaño_pdf = $upload->file_src_size;
                $datos->prod_prog_ord_prod_gui_directorio_pdf = $directorio.'/'.$name;

                return;

            }

            // if(!isset($_FILES['prod_prog_ord_prod_gui_nombre_xml']) && $datos->prod_prog_ord_prod_gui_id == ''){

            //     http_response_code(400);
            //     echo json_encode(['status' => 1, 'error' => 'Es obligatorio subir el xml']);
            //     exit();
                
            // }

            if($_FILES['prod_prog_ord_prod_gui_nombre_xml']){

                if($_FILES['prod_prog_ord_prod_gui_nombre_xml']['type'] != 'text/xml'){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo no es un xml']);
                    exit();

                }

                $tipoXML = self::ObtenerTipoXml($_FILES['prod_prog_ord_prod_gui_nombre_xml']['tmp_name']);

                if(!$tipoXML || $tipoXML['tipo'] != 'GUIA_REMISION'){
        
                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El xml no pertenece a una guia de remisión']);
                    exit();
    
                }

                $upload = new Upload($_FILES['prod_prog_ord_prod_gui_nombre_xml']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el xml.']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'produccion' . DS . 'programacion_orden_produccion' . DS . 'guia_remision' . DS . 'xml';
    
                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->prod_prog_ord_prod_gui_nombre_xml = $upload->file_src_name;
                $datos->prod_prog_ord_prod_gui_extension_xml = $upload->file_src_name_ext;
                $datos->prod_prog_ord_prod_gui_tipo_xml = $upload->file_src_mime;
                $datos->prod_prog_ord_prod_gui_tamaño_xml = $upload->file_src_size;
                $datos->prod_prog_ord_prod_gui_directorio_xml = $directorio.'/'.$name;

                $datos->prod_prog_ord_prod_gui_numero_xml = (!empty($tipoXML['datos']['numeracion'])) ? $tipoXML['datos']['numeracion'] : NULL;
                $datos->prod_prog_ord_prod_gui_fcl_xml = (!empty($tipoXML['datos']['envio']['numero_contenedor'])) ? $tipoXML['datos']['envio']['numero_contenedor'] : NULL;
                $datos->prod_prog_ord_prod_gui_linea_xml = (!empty($tipoXML['datos']['envio']['numero_precinto'])) ? $tipoXML['datos']['envio']['numero_precinto'] : NULL;
                $datos->prod_prog_ord_prod_gui_peso_bruto_xml = (!empty($tipoXML['datos']['envio']['peso_bruto_total'])) ? $tipoXML['datos']['envio']['peso_bruto_total'] : NULL;
                $datos->prod_prog_ord_prod_gui_observacion_xml = (!empty($tipoXML['datos']['observaciones'])) ? $tipoXML['datos']['observaciones'] : NULL;

                $datos->prod_prog_ord_prod_gui__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
                $datos->prod_prog_ord_prod_gui__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
                $datos->prod_prog_ord_prod_gui__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            }

        }

        if($table == 'ProgramacionOrdenProduccionGuiaArchivo'){

            if($_FILES['prod_prog_ord_prod_gui_arc_nombre']){

                // Tipos de archivos permitidos
                $tiposPermitidos = [
                    'application/pdf', //.pdf
                    'image/jpeg', //.jpeg
                    'image/png', // .png
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', //.xlsx
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // .docx
                ];

                if (!in_array($_FILES['prod_prog_ord_prod_gui_arc_nombre']['type'], $tiposPermitidos)){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo no es permitido.']);
                    exit();

                }

                $upload = new Upload($_FILES['prod_prog_ord_prod_gui_arc_nombre']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el archivo']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'produccion' . DS . 'programacion_orden_produccion' . DS . 'guia_remision' . DS . 'archivo';
    
                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->prod_prog_ord_prod_gui_arc_nombre = $upload->file_src_name;
                $datos->prod_prog_ord_prod_gui_arc_extension = $upload->file_src_name_ext;
                $datos->prod_prog_ord_prod_gui_arc_tipo = $upload->file_src_mime;
                $datos->prod_prog_ord_prod_gui_arc_tamaño = $upload->file_src_size;
                $datos->prod_prog_ord_prod_gui_arc_directorio = $directorio.'/'.$name;

            }

            $datos->prod_prog_ord_prod_gui_arc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->prod_prog_ord_prod_gui_arc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->prod_prog_ord_prod_gui_arc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            if (isset($datos->prod_prog_ord_prod_gui_arc_nombre) && !$_FILES['prod_prog_ord_prod_gui_arc_nombre']) {

                if (!filter_var($datos->prod_prog_ord_prod_gui_arc_nombre, FILTER_VALIDATE_URL)) {

                    echo json_encode(['status' => 1, 'error' => 'Link no Validó', 'field' => 'prod_prog_ord_prod_gui_arc_nombre' ]);
					exit();
                    
                }

            }

        }

        if($table == 'ProgramacionOrdenProduccionGuiaProducto'){

            $datos->prod_prog_ord_prod_gui_prodc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->prod_prog_ord_prod_gui_prodc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->prod_prog_ord_prod_gui_prodc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'ProgramacionOrdenProduccionGuiaAccion'){

            $datos->prog_ord_prod_gui_acc__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->prog_ord_prod_gui_acc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->prog_ord_prod_gui_acc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->prog_ord_prod_gui_acc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'ProgramacionOrdenProduccionGuiaPrecinto'){

            if(empty($datos->prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id)){

                $datos->prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id = NULL;
                
            }

            $datos->prod_prog_ord_prod_gui_pre__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->prod_prog_ord_prod_gui_pre__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->prod_prog_ord_prod_gui_pre__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'ProgramacionOrdenProduccionGuiaPrecintoArchivo'){

            if($_FILES['prod_prog_ord_prod_gui_pre_arc_nombre']){

                // Tipos de archivos permitidos
                $tiposPermitidos = [
                    'application/pdf', //.pdf
                    'image/jpeg', //.jpeg
                    'image/png', // .png
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', //.xlsx
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // .docx
                ];

                if (!in_array($_FILES['prod_prog_ord_prod_gui_pre_arc_nombre']['type'], $tiposPermitidos)){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo no es permitido.']);
                    exit();

                }

                $upload = new Upload($_FILES['prod_prog_ord_prod_gui_pre_arc_nombre']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el archivo']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'produccion' . DS . 'programacion_orden_produccion' . DS . 'guia_remision' . DS . 'precinto' . DS . 'archivo';
    
                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->prod_prog_ord_prod_gui_pre_arc_nombre = $upload->file_src_name;
                $datos->prod_prog_ord_prod_gui_pre_arc_extension = $upload->file_src_name_ext;
                $datos->prod_prog_ord_prod_gui_pre_arc_tipo = $upload->file_src_mime;
                $datos->prod_prog_ord_prod_gui_pre_arc_tamaño = $upload->file_src_size;
                $datos->prod_prog_ord_prod_gui_pre_arc_directorio = $directorio.'/'.$name;

            }

            $datos->prod_prog_ord_prod_gui_pre_arc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->prod_prog_ord_prod_gui_pre_arc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->prod_prog_ord_prod_gui_pre_arc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'ProgramacionAccion'){

            $datos->ven_prog_acc__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->ven_prog_acc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->ven_prog_acc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog_acc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'Bitacora'){

            $datos->ws_bit_datos_json = json_encode( $this->table->VerificarCambiosBitacora($this->old_bitacora, $this->new_bitacora));
            $datos->ws_bit_ip = $_SESSION[FE_USER_SESSION]['__ip_local'];
            $datos->ws_bit__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->ws_bit__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->ws_bit__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ws_bit__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

    }

    /*     Funciones generica registro de datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function RegistroDatos(){

        header('Content-Type: application/json');

        $datos = json_decode($_POST['datos']);

        $this->selectTable($_POST['table'], $datos);

        $id = $this->table->getTable()['id'];

        try{

            if($datos->$id != ""){

                $this->ValidarActualizarDatos($datos);

				$update = $this->table->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$datos->$id]]);

				if(!$update){
                    
                    echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
                    exit();

				}

                $response = $this->ProcesosDatosActualizados($datos->$id);

               echo json_encode(['status' => 2, 'success' => 'Actualización realizado'] + $response );
               exit();
			
			}

            $this->ValidarRegistroDatos($datos);

            unset($datos->$id);

			$register = $this->table->insert((array)$datos);

			if(!$register){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

            $response = $this->ProcesosDatosRegistrados($register);

            //http_response_code(200);
            echo json_encode(['status' => 2, 'success' => 'Registro Realizado'] + $response );
            exit();


        } catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}

    }

    /*     Funciones generica listado de datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function ListadoDatos(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
           $datos = $_POST;
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
           $datos = $_GET;
        } else {
            echo json_encode(['status' => 1, 'error' => 'No se recibieron datos o el método no es POST/GET.']);
            exit();
        }

        $this->selectTable(($_POST['table']) ? $_POST['table'] : $_GET['table'], '');

		
		$rsListado = $this->table->Listado($datos, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]) . ')';
		
	}

    /*     Funciones generica seleccionar datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function SeleccionarDatos(){

        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], '');

        $rsDatos = $this->table->Listado($_POST, '');
       
        if(!$rsDatos){
            
            echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
            exit();
        }

        echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos' => $rsDatos['rs'][0]]);
		exit();

    }

    /*     Funciones generica eliminar datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function EliminarDatos(){

		header('Content-Type: application/json');

        $this->selectTable($_POST['table'], '');

        $id = $this->table->getTable()['id'];
        $estado = $this->table->getTable()['estado'];

		$rsDatos = $this->table->getRow([$id => $_POST['id']]);

		if(!$rsDatos){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $this->table->update([$estado => 'Eliminado'], ['conditions' => $id.' = ?', 'bind' => [$rsDatos[$id]]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

        $response = $this->ProcesosDatosEliminados($rsDatos);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa'] + $response);

	}

    public function ValidarRegistroDatos($datos){

        switch($this->table->getTable()['name']){
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA:

                if($datos->prod_prog_ord_prod_gui_directorio_xml){

                    $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'prod_prog_ord_prod_gui_numero_xml', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_numero_xml],
                            [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                        ])
                    ])['rs'][0];

                    if($rsProduccionProgramacionOrdenProduccionGuia){

                        unlink(DATA_DIR . DS . $datos->prod_prog_ord_prod_gui_directorio_xml.'.'.$datos->prod_prog_ord_prod_gui_extension_xml);

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'El número de la guía de remisión ya se encuentra registrado.']);
                        exit();

                    }

                }

                if($datos->prod_prog_ord_prod_gui_directorio_pdf){

                    $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'prod_prog_ord_prod_gui_nombre_pdf', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_nombre_pdf],
                            [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                        ])
                    ])['rs'][0];

                    if($rsProduccionProgramacionOrdenProduccionGuia){

                        unlink(DATA_DIR . DS . $datos->prod_prog_ord_prod_gui_directorio_pdf.'.'.$datos->prod_prog_ord_prod_gui_extension_pdf);

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'El pdf de la guía de remisión ya se encuentra registrado.']);
                        exit();

                    }

                }

                $this->new_bitacora = $datos;

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO:

                $rsProduccionProgramacionOrdenProduccionGuiaArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_arc_nombre', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_arc_nombre],
                        [ 'field' => 'prod_prog_ord_prod_gui_arc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                    ])
                ])['rs'][0];

                if($rsProduccionProgramacionOrdenProduccionGuiaArchivo){

                    unlink(DATA_DIR . DS . $datos->prod_prog_ord_prod_gui_arc_directorio.'.'.$datos->prod_prog_ord_prod_gui_arc_extension);

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Ya se encuentra registrado.']);
                    exit();

                }

                $this->new_bitacora = $datos;

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO:

                $this->new_bitacora = $datos;

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_codigo', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_pre_codigo],
                        [ 'field' => 'prod_prog_ord_prod_gui_pre__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                    ])
                ])['rs'][0];

                if($rsProduccionProgramacionOrdenProduccionGuiaPrecinto){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El precinto ya se encuentra registrado.']);
                    exit();

                }

                $this->new_bitacora = $datos;

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO:

                $this->new_bitacora = $datos;

                break;
            default:
                break;
        }

        return $datos;

    }

    public function ValidarActualizarDatos($datos){

        switch($this->table->getTable()['name']){
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA:

                $id = $this->table->getTable()['id'];

                $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $datos->$id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                 if(!$rsProduccionProgramacionOrdenProduccionGuia){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
                    exit();

                }

                $this->old_bitacora = $rsProduccionProgramacionOrdenProduccionGuia;
                $this->new_bitacora = $datos;

                $this->selectTable('ProgramacionOrdenProduccionGuia', '');

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_codigo', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_pre_codigo],
                        [ 'field' => 'prod_prog_ord_prod_gui_pre__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_id', 'operator' => 'neq', 'value' => $datos->prod_prog_ord_prod_gui_pre_id]
                    ])
                ])['rs'][0];

                if($rsProduccionProgramacionOrdenProduccionGuiaPrecinto){

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El precinto ya se encuentra registrado.']);
                    exit();

                }

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $datos->prod_prog_ord_prod_gui_pre_id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                if(!empty($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']) && $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'] != $datos->prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id){

                    $this->table->update(
                        ['prod_prog_ord_prod_gui_pre__edo_id' => ESTADO_REGISTRADO], 
                        [
                            'conditions' => 'prod_prog_ord_prod_gui_pre_id = ?', 
                            'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]
                        ]
                    );

                    $estado = $this->table->getTable()['estado'];

                    $accion = new stdClass();

                    $accion->ws_bit__mod_id = MOD_PRODUCCION;
                    $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                    $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['ven_prog_ord_prod__ven_prog_id'];
                    $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
                    $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'];
                    $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                    $accion->ws_bit_descripcion = 'Restauración de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' a estado Registrado por edición de precinto ' . $datos->prod_prog_ord_prod_gui_pre_codigo;
                    $accion->ws_bit__acc_id = ACCION_EDITAR;
                    $accion->ws_bit_impacto = IMPACTO_ALTO;

                    $this->old_bitacora = [ $estado => 'Reemplazado' ];
                    $this->new_bitacora = [ $estado => 'Registrado' ];

                    $this->selectTable('Bitacora', $accion);
                    $this->table->insert((array)$accion);

                }

                $this->old_bitacora = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto;
                $this->new_bitacora = $datos;

                $this->selectTable('ProgramacionOrdenProduccionGuiaPrecinto', NULL);

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO:

                $this->old_bitacora = $this->table->getRow(['prod_prog_ord_prod_gui_prodc_id' => $datos->prod_prog_ord_prod_gui_prodc_id]);
                $this->new_bitacora = $datos;

                $this->selectTable('ProgramacionOrdenProduccionGuiaProducto', NULL);

                break;
            default:
                break;
        }

        return $datos;
    }

    /*    Aqui se codifica los procesos por registro realizado en cada tabla   */

    public function ProcesosDatosRegistrados($id){

        switch($this->table->getTable()['name']){
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA:

                $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $event = false;

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuia['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'];
                $accion->ws_bit_descripcion = 'Registro de guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_CREAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);

                if($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_xml'] != ''){

                    $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));
                    $this->table->insert((array)$accion);

                    $event = true;

                    $datosXML = self::ObtenerTipoXml(DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_xml'].'.'.$rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_extension_xml']);

                    if(count($datosXML['datos']['items']) > 0){

                        foreach($datosXML['datos']['items'] as $data){

                            $item = new stdClass();

                            $item->prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id =  $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                            $item->prod_prog_ord_prod_gui_prodc_descripcion = $data['descripcion'];
                            $item->prod_prog_ord_prod_gui_prodc_peso_codigo = $data['cantidad'];

                            $this->selectTable('ProgramacionOrdenProduccionGuiaProducto', $item);

                            $insert = $this->table->insert((array)$item);

                            $this->new_bitacora = $item;

                            $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                            $accion->ws_bit_entidad_id = $insert;
                            $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                            $accion->ws_bit_descripcion = 'Registro de producto ' . $item->prod_prog_ord_prod_gui_prodc_descripcion . ' para guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                            $accion->ws_bit__acc_id = ACCION_CREAR;
                            $accion->ws_bit_impacto = IMPACTO_ALTO;

                            $this->selectTable('Bitacora', $accion);

                            $this->table->insert((array)$accion);
                            
                        }

                    }

                }

                if(!$event){

                    $this->table->insert((array)$accion);

                }

                $programacionOrdenProduccionVersion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);
                $programacionOrdenProduccionXml = (new Produccion_Fe_Wgt_PdfGeneracionProgramacionOrdenProduccionGuiaXml())->render($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']);

                //------------------------------------------------------------------------------------------------------------//
                // Actualizar el archivo de exportacion de la programacion de orden de produccion Main

                $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);

                if($rsExportacionesProgramacionOrdenProduccionMain){

                    $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                }

                //------------------------------------------------------------------------------------------------------------//

                $response =  [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuia, 
                    'programacionOrdenProduccionVersion' => $programacionOrdenProduccionVersion
                ];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO:

                $rsProduccionProgramacionOrdenProduccionGuiaProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_descripcion = 'Registro de producto ' . $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_descripcion'] . ' para guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_CREAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);

                $this->table->insert((array)$accion);

                $programacionOrdenProduccion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);               

                //------------------------------------------------------------------------------------------------------------//
                // Actualizar el archivo de exportacion de la programacion de orden de produccion Main

                $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);

                if($rsExportacionesProgramacionOrdenProduccionMain){

                    $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                    $rsExportacionesProgramacionOrdenProduccionMainProducto = $tblExportacionesProgramacionOrdenProduccionMainProducto->getRowNuevo([
                        'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                        'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id =' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']
                    ]);

                    if(!$rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id']){

                       $tblExportacionesProgramacionOrdenProduccionMainProducto->update([
                            'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id']
                       ], ['conditions' => 'exp_prog_ord_prod_m_prodc_id = ?', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc_id']] ]);

                    }else{

                        $tblExportacionesProgramacionOrdenProduccionMainProducto->insert([
                            'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                            'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id'],
                            'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id']
                        ]);

                    }

                    $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                }

                //------------------------------------------------------------------------------------------------------------//

                $response =  ['id' => $id, 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO:

                $rsProduccionProgramacionOrdenProduccionGuiaArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc__prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_descripcion = 'Registro de archivo ' . $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc_nombre'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_CREAR;
                $accion->ws_bit_impacto = IMPACTO_BAJO;

                $this->selectTable('Bitacora', $accion);
                $this->table->insert((array)$accion);

                $response =  ['id' => $id];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $event = false;

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_descripcion = 'Registro de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_CREAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);
                
                if($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']){

                    $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));
                    $this->table->insert((array)$accion);

                    $event = true;

                    $this->selectTable('ProgramacionOrdenProduccionGuiaPrecinto', null);

                    $rsOldPrecinto = $this->table->getRow(['prod_prog_ord_prod_gui_pre_id' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]);

                    $estado = $this->table->getTable()['estado'];

                    $this->table->update(
                        ['prod_prog_ord_prod_gui_pre__edo_id' => ESTADO_REEMPLAZADO], 
                        [
                            'conditions' => 'prod_prog_ord_prod_gui_pre_id = ?', 
                            'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]
                        ]
                    );

                    $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'];
                    $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                    $accion->ws_bit_descripcion = 'Reemplazo de precinto ' . $rsOldPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' por precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                    $accion->ws_bit__acc_id = ACCION_EDITAR;
                    $accion->ws_bit_impacto = IMPACTO_ALTO;

                    $this->old_bitacora = [ $estado => 'Registrado' ];
                    $this->new_bitacora = [ $estado => 'Reemplazado' ];

                    $this->selectTable('Bitacora', $accion);
                    $this->table->insert((array)$accion);

                }

                if(!$event){

                    $this->table->insert((array)$accion);

                }
                
                $programacionOrdenProduccionVersion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                $response = [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_id'], 
                    'programacionOrdenProduccionVersion' => $programacionOrdenProduccionVersion
                ];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia_precinto' => true,
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id'];
                $accion->ws_bit_descripcion = 'Registro de archivo ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_nombre'] . ' para el precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_CREAR;
                $accion->ws_bit_impacto = IMPACTO_BAJO;

                $this->selectTable('Bitacora', $accion);
                $this->table->insert((array)$accion);

                $response = ['id' => $id];

                break;
            default:
                $response = ['id' => $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por actualizado realizado en cada tabla   */

    public function ProcesosDatosActualizados($id){

        switch($this->table->getTable()['name']){
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA:

                $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $event = false;

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuia['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'];
                $accion->ws_bit_descripcion = 'Actualización de guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_EDITAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);

                if(!empty($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_pdf']) && empty($this->old_bitacora['prod_prog_ord_prod_gui_directorio_pdf'])){

                    $event = true;

                    $accion->ws_bit_descripcion = 'Registro de nuevo archivo PDF '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_nombre_pdf']. ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];

                    $this->table->insert((array)$accion);

                }

                if(!empty($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_pdf']) && !empty($this->old_bitacora['prod_prog_ord_prod_gui_directorio_pdf']) && $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_pdf'] != $this->old_bitacora['prod_prog_ord_prod_gui_directorio_pdf']){

                    $event = true;

                    $accion->ws_bit_descripcion = 'Actualización de nuevo archivo PDF '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_nombre_pdf']. ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                    $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));

                    $this->table->insert((array)$accion);

                    unlink(DATA_DIR . DS . $this->old_bitacora['prod_prog_ord_prod_gui_directorio_pdf'].'.'.$this->old_bitacora['prod_prog_ord_prod_gui_extension_pdf']);

                    $accion->ws_bit_descripcion = 'Eliminación del PDF '. $this->old_bitacora['prod_prog_ord_prod_gui_nombre_pdf'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'] . ' por actualización de nuevo archivo PDF '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_nombre_pdf'];
                    $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                    $accion->ws_bit_impacto = IMPACTO_ALTO;

                    $this->old_bitacora = ['PDF' => 'Registrado'];
                    $this->new_bitacora = ['PDF' => 'Eliminado' ];

                    $this->selectTable('Bitacora', $accion);
                    $this->table->insert((array)$accion);

                }

                if(!empty($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_xml']) && $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_xml'] != $this->old_bitacora['prod_prog_ord_prod_gui_directorio_xml']){

                    $event = true;

                    $accion->ws_bit_descripcion = 'Actualización de nuevo archivo XML '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_nombre_xml']. ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                    $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));

                    $this->table->insert((array)$accion);

                    unlink(DATA_DIR . DS . $this->old_bitacora['prod_prog_ord_prod_gui_directorio_xml'].'.'.$this->old_bitacora['prod_prog_ord_prod_gui_extension_xml']);
                    unlink(DATA_DIR . DS . $this->old_bitacora['prod_prog_ord_prod_gui_directorio_xml'].'.pdf');

                    $accion->ws_bit_descripcion = 'Eliminación del XML y PDF '. $this->old_bitacora['prod_prog_ord_prod_gui_numero_xml'] . ' por actualización de nuevo archivo XML '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_nombre_xml'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                    $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                    $accion->ws_bit_impacto = IMPACTO_ALTO;

                    $this->old_bitacora = ['XML' => 'Registrado', 'PDF' => 'Registrado'];
                    $this->new_bitacora = [ 'XML' => 'Eliminado', 'PDF' => 'Eliminado' ];

                    $this->selectTable('Bitacora', $accion);
                    $this->table->insert((array)$accion);

                    $this->selectTable('ProgramacionOrdenProduccionGuiaProducto', []);

                    $estado = $this->table->getTable()['estado'];

                    $rsProgramacionOrdenProduccionGuiaProductos = $this->table->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']],
                            [ 'field' => 'prod_prog_ord_prod_gui_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                        ])
                    ])['rs'];

                    foreach($rsProgramacionOrdenProduccionGuiaProductos as $producto){

                        $this->selectTable('ProgramacionOrdenProduccionGuiaProducto', []);

                        $this->table->update(['prod_prog_ord_prod_gui_prodc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_prodc_id = ?', 'bind' => [$producto['prod_prog_ord_prod_gui_prodc_id']]]);

                        $this->old_bitacora = [ $estado => 'Registrado' ];
                        $this->new_bitacora = [ $estado => 'Eliminado' ];

                        $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                        $accion->ws_bit_entidad_id = $producto['prod_prog_ord_prod_gui_prodc_id'];
                        $accion->ws_bit_parent_id = $producto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'];
                        $accion->ws_bit_descripcion  = 'Eliminación de producto ' . $producto['prod_prog_ord_prod_gui_prodc_descripcion'] . ' por actualización de nuevo archivo XML ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_ALTO;
        
                        $this->selectTable('Bitacora', $accion);
                        $this->table->insert((array)$accion);

                    }

                    $datosXML = self::ObtenerTipoXml(DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_directorio_xml'].'.'.$rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_extension_xml']);

                  
                    if(count($datosXML['datos']['items']) > 0){

                        foreach($datosXML['datos']['items'] as $data){

                            $item = new stdClass();

                            $item->prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id =  $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                            $item->prod_prog_ord_prod_gui_prodc_descripcion = $data['descripcion'];
                            $item->prod_prog_ord_prod_gui_prodc_peso_codigo = $data['cantidad'];

                            $this->selectTable('ProgramacionOrdenProduccionGuiaProducto', $item);

                            $insert = $this->table->insert((array)$item);

                            $this->old_bitacora = [];
                            $this->new_bitacora = $item;

                            $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                            $accion->ws_bit_entidad_id = $insert;
                            $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                            $accion->ws_bit_descripcion = 'Registro de producto ' . $item->prod_prog_ord_prod_gui_prodc_descripcion . ' por actualización de nuevo archivo XML ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                            $accion->ws_bit__acc_id = ACCION_CREAR;
                            $accion->ws_bit_impacto = IMPACTO_ALTO;

                            $this->selectTable('Bitacora', $accion);

                            $this->table->insert((array)$accion);
                            
                        }

                    }

                }


                if(!$event){
                    $this->table->insert((array)$accion);
                }

                $programacionOrdenProduccionVersion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);
                $programacionOrdenProduccionXml = (new Produccion_Fe_Wgt_PdfGeneracionProgramacionOrdenProduccionGuiaXml())->render($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']);

                //------------------------------------------------------------------------------------------------------------//
                // Actualizar el archivo de exportacion de la programacion de orden de produccion Main

                $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);

                if($rsExportacionesProgramacionOrdenProduccionMain){

                    $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                }

                //------------------------------------------------------------------------------------------------------------//
                
                $response =  [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuia,
                    'programacionOrdenProduccionVersion' => $programacionOrdenProduccionVersion
                ];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO:

                $rsProduccionProgramacionOrdenProduccionGuiaProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];


                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_descripcion = 'Actualización de producto ' . $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_descripcion'] . ' para guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_EDITAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);

                $this->table->insert((array)$accion);

                $programacionOrdenProduccion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                //------------------------------------------------------------------------------------------------------------//
                // Actualizar el archivo de exportacion de la programacion de orden de produccion Main

                $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);

                if(!$rsExportacionesProgramacionOrdenProduccionMain){

                    $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                    break;
                }

                if(!$rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']){

                    $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                    break;

                }

                $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                $rsExportacionesProgramacionOrdenProduccionMainProducto_Aliado = $tblExportacionesProgramacionOrdenProduccionMainProducto->getRowNuevo([
                    'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                    'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id =' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id'],
                    'exp_prog_ord_prod_m_prodc__edo_id != ' => ESTADO_ELIMINADO
                ]);

                // if(!$rsExportacionesProgramacionOrdenProduccionMainProducto_Aliado){

                //     $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'valid' => 'valid'];

                //     break;

                // }

                if($rsExportacionesProgramacionOrdenProduccionMainProducto_Aliado['exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id'] != $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']){

                    // verificacion de si se usa uno disponible o se registra uno nuevo
                    //------------------------------------------------------------------------------------------------------------------------
                    $rsExportacionesProgramacionOrdenProduccionMainProducto = $tblExportacionesProgramacionOrdenProduccionMainProducto->getRowNuevo([
                        'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                        'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id =' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']
                    ]);

                    if(!$rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id']){

                        $tblExportacionesProgramacionOrdenProduccionMainProducto->update([
                            'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id'],
                            'exp_prog_ord_prod_m_prodc_product_name' => NULL,
                            'exp_prog_ord_prod_m_prodc_secondary_description' => NULL,
                            'exp_prog_ord_prod_m_prodc_measure_unit' => NULL,
                            'exp_prog_ord_prod_m_prodc_container_nro' => NULL,
                            'exp_prog_ord_prod_m_prodc_seal_number' => NULL,
                            'exp_prog_ord_prod_m_prodc_qty_count' => NULL,
                            'exp_prog_ord_prod_m_prodc_net_weight' => NULL,
                            'exp_prog_ord_prod_m_prodc_gross_weight' => NULL,
                            'exp_prog_ord_prod_m_prodc_unit_price' => NULL,
                            'exp_prog_ord_prod_m_prodc_amount' => NULL
                        ], ['conditions' => 'exp_prog_ord_prod_m_prodc_id = ?', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc_id']] ]);
 
                     }else{
 
                         $tblExportacionesProgramacionOrdenProduccionMainProducto->insert([
                             'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                             'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id'],
                             'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id']
                         ]);
 
                     }

                     //------------------------------------------------------------------------------------------------------------------------
                     //Validacion del producto main, si se mantiene o se elimina

                     $rsExportacionesProgramacionOrdenProduccionMainProductos = $tblExportacionesProgramacionOrdenProduccionMainProducto->getAllNuevo(['exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'], 'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id =' => $rsExportacionesProgramacionOrdenProduccionMainProducto_Aliado['exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id'], 'exp_prog_ord_prod_m_prodc__edo_id != ' => ESTADO_ELIMINADO]);


                    $data = [
                        'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => NULL  
                    ];

                    if(count($rsExportacionesProgramacionOrdenProduccionMainProductos) > 1){

                        $data['exp_prog_ord_prod_m_prodc__edo_id'] = ESTADO_ELIMINADO;

                    }

                    $update = $tblExportacionesProgramacionOrdenProduccionMainProducto->update($data, ['conditions' => 'exp_prog_ord_prod_m_prodc_id = ?', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMainProducto_Aliado['exp_prog_ord_prod_m_prodc_id']]]);

 
                    //----------------------------------------------------------------------------------------------------------------------------

                }
                
                $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                //------------------------------------------------------------------------------------------------------------//

                $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $event = false;

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_descripcion = 'Actualización de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                $accion->ws_bit__acc_id = ACCION_EDITAR;
                $accion->ws_bit_impacto = IMPACTO_ALTO;

                $this->selectTable('Bitacora', $accion);

                if(!empty($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']) && $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'] != $this->old_bitacora['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']){

                    $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));
                    $this->table->insert((array)$accion);

                    $event = true;

                    $this->selectTable('ProgramacionOrdenProduccionGuiaPrecinto', null);

                    $rsOldPrecinto = $this->table->getRow(['prod_prog_ord_prod_gui_pre_id' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]);

                    $estado = $this->table->getTable()['estado'];

                    $this->table->update(
                        ['prod_prog_ord_prod_gui_pre__edo_id' => ESTADO_REEMPLAZADO], 
                        [
                            'conditions' => 'prod_prog_ord_prod_gui_pre_id = ?', 
                            'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]
                        ]
                    );

                    $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'];
                    $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                    $accion->ws_bit_descripcion = 'Reemplazo de precinto ' . $rsOldPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' por precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' para la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                    $accion->ws_bit__acc_id = ACCION_EDITAR;
                    $accion->ws_bit_impacto = IMPACTO_ALTO;

                    $this->old_bitacora = [ $estado => 'Registrado' ];
                    $this->new_bitacora = [ $estado => 'Reemplazado' ];

                    $this->selectTable('Bitacora', $accion);
                    $this->table->insert((array)$accion);
                    
                }

                if(!$event){
                    $this->table->insert((array)$accion);
                }

                $programacionOrdenProduccionVersion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                $response = [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_id'], 
                    'programacionOrdenProduccionVersion' => $programacionOrdenProduccionVersion
                ];

                break;
            default:
                $response = ['id' => $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por eliminado realizado en cada tabla   */

    public function ProcesosDatosEliminados($datos) {
        switch($this->table->getTable()['name']) {
            default:
                $response = [];
                break;
        }

        return $response;
    }

    //--------------------------------- logica nueva de estados Globales(en prueba) -----------------------------------//

    public function ActualizarEstado(){

        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
            $datos = $_POST;
         } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
            $datos = $_GET;
         } else {
             echo json_encode(['status' => 1, 'error' => 'No se recibieron datos o el método no es POST/GET.']);
             exit();
         }

        $this->selectTable($datos['table'], []);

        $id = $this->table->getTable()['id'];

        $this->ValidarActualizarEstado($datos);

        $update = $this->table->update([$this->table->getTable()['estado'] => $datos['estado']], ['conditions' => $id.' = ?', 'bind' => [$datos['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar el estado.']);
            exit();

        }

        $response = $this->ProcesosEstadoActualizado($datos['id']);

        echo json_encode(['status' => 2, 'success' => 'Estado Actualizado'] + $response );
        exit();

    }

    public function ValidarActualizarEstado($datos){

        $estado = $this->table->getTable()['estado'];
        $id = $this->table->getTable()['id'];

        switch($this->table->getTable()['name']){
            default:

                $rsDatos = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => $id, 'operator' => 'eq', 'value' => $datos['id']]
                    ])
                ])['rs'][0];

                $this->old_bitacora = [ $estado => $rsDatos['edo_nombre'] ];

                break;

        }

        return $datos;

    }

    public function ProcesosEstadoActualizado($id){

        $estado = $this->table->getTable()['estado'];
        $name = $this->table->getTable()['name'];

        $response = [];

        switch($name){
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $id;

                switch($rsVentaProgramacion['ven_prog__edo_id']){
                    case ESTADO_FINALIZADO:

                        $accion->ven_prog_acc__edo_id = ESTADO_FINALIZADO;
                        $accion->ven_prog_acc__acc_id = ACCION_FINALIZAR;
                        $accion->ven_prog_acc_json_data = json_encode([
                            'Estado' => 'Finalizado'
                        ]);

                        $this->table->insert((array)$accion);

                        break;
                    case ESTADO_ELIMINADO:

                        $accion->ven_prog_acc__edo_id = ESTADO_ELIMINADO;
                        $accion->ven_prog_acc__acc_id = ACCION_ELIMINAR;
                        $accion->ven_prog_acc_json_data = json_encode([
                            'Estado' => 'Eliminado'
                        ]);

                        $this->table->insert((array)$accion);

                        break;
                }

                $response =  ['id' => $id];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA:
                $rsProduccionProgramacionOrdenProduccionGuia = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuia['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'];

                $this->new_bitacora = [ $estado => $rsProduccionProgramacionOrdenProduccionGuia['edo_nombre']];

                switch($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__edo_id']){
                    case ESTADO_REGISTRADO:

                        break;
                    case ESTADO_FINALIZADO:

                        $accion->ws_bit_descripcion = 'Finalización de guía de remisión';
                        $accion->ws_bit__acc_id = ACCION_FINALIZAR;
                        $accion->ws_bit_impacto = IMPACTO_ALTO;

                        $this->selectTable('Bitacora', $accion);
                      
                        $this->table->insert((array)$accion);

                        break;
                    case ESTADO_ELIMINADO:

                        $accion->ws_bit_descripcion = 'Eliminación de guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_ALTO;
                        $accion->ws_bit_event_id = 'EVT_' . bin2hex(random_bytes(8));

                        $this->selectTable('Bitacora', $accion);

                        $this->table->insert((array)$accion);

                        $programacionOrdenProduccion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                        $tblProduccionProgramacionOrdenProduccionGuiaProducto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto();

                        $estado = $tblProduccionProgramacionOrdenProduccionGuiaProducto->getTable()['estado'];

                        $rsProduccionProgramacionOrdenProduccionGuiaProducto = $tblProduccionProgramacionOrdenProduccionGuiaProducto->Listado([
                            'params' => $this->crearParamsKendo([
                                [ 'field' => 'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']],
                                [ 'field' => 'prod_prog_ord_prod_gui_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                            ])
                        ]);

                        if($rsProduccionProgramacionOrdenProduccionGuiaProducto['total'] > 0){

                            $accion->ws_bit_impacto = IMPACTO_ALTO;

                            foreach($rsProduccionProgramacionOrdenProduccionGuiaProducto['rs'] as $guiaProducto){

                                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                                $accion->ws_bit_descripcion = 'Eliminación de producto ' . $guiaProducto['prod_prog_ord_prod_gui_prodc_descripcion'] . ' por eliminación de guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                                $accion->ws_bit_entidad_id = $guiaProducto['prod_prog_ord_prod_gui_prodc_id'];
                                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];

                                $this->old_bitacora = [ $estado => $guiaProducto['edo_nombre']];

                                $tblProduccionProgramacionOrdenProduccionGuiaProducto->update(['prod_prog_ord_prod_gui_prodc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_prodc_id = ?', 'bind' => [$guiaProducto['prod_prog_ord_prod_gui_prodc_id']]]);

                                $this->new_bitacora = [ $estado => 'Eliminado'];

                                $this->selectTable('Bitacora', $accion);
                              
                                $this->table->insert((array)$accion);

                            }

                        }

                        $tblProduccionProgramacionOrdenProduccionGuiaArchivo = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaArchivo();

                        $estado = $tblProduccionProgramacionOrdenProduccionGuiaArchivo->getTable()['estado'];

                        $rsProduccionProgramacionOrdenProduccionGuiaArchivo = $tblProduccionProgramacionOrdenProduccionGuiaArchivo->Listado([
                            'params' => $this->crearParamsKendo([
                                [ 'field' => 'prod_prog_ord_prod_gui_arc__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']],
                                [ 'field' => 'prod_prog_ord_prod_gui_arc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                            ])
                        ]);

                        if($rsProduccionProgramacionOrdenProduccionGuiaArchivo['total'] > 0){

                            $accion->ws_bit_impacto = IMPACTO_BAJO;

                            foreach($rsProduccionProgramacionOrdenProduccionGuiaArchivo['rs'] as $guiaArchivo){

                                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO;
                                $accion->ws_bit_descripcion = 'Eliminación de archivo ' . $guiaArchivo['prod_prog_ord_prod_gui_arc_nombre'] . ' por eliminación de guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                                $accion->ws_bit_entidad_id = $guiaArchivo['prod_prog_ord_prod_gui_arc_id'];
                                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];

                                $this->old_bitacora = [ $estado => $guiaArchivo['edo_nombre']];

                                $tblProduccionProgramacionOrdenProduccionGuiaArchivo->update(['prod_prog_ord_prod_gui_arc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_arc_id = ?', 'bind' => [$guiaArchivo['prod_prog_ord_prod_gui_arc_id']]]);

                                $this->new_bitacora = [ $estado => 'Eliminado'];

                                $this->selectTable('Bitacora', $accion);
                              
                                $this->table->insert((array)$accion);

                            }

                        }

                        $tblProduccionProgramacionOrdenProduccionGuiaPrecinto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecinto();

                        $estadoPrecinto = $tblProduccionProgramacionOrdenProduccionGuiaPrecinto->getTable()['estado'];

                        $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $tblProduccionProgramacionOrdenProduccionGuiaPrecinto->Listado([
                            'params' => $this->crearParamsKendo([
                                [ 'field' => 'prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id']],
                                [ 'field' => 'prod_prog_ord_prod_gui_pre__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                            ])
                        ]);

                        if($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['total'] > 0){

                            foreach($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['rs'] as $guiaPrecinto){

                                $accion->ws_bit_impacto = IMPACTO_ALTO;
                                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
                                $accion->ws_bit_descripcion = 'Eliminación de precinto ' . $guiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' por eliminación de guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                                $accion->ws_bit_entidad_id = $guiaPrecinto['prod_prog_ord_prod_gui_pre_id'];
                                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_id'];

                                $this->old_bitacora = [ $estadoPrecinto => $guiaPrecinto['edo_nombre']];

                                $tblProduccionProgramacionOrdenProduccionGuiaPrecinto->update(['prod_prog_ord_prod_gui_pre__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_pre_id = ?', 'bind' => [$guiaPrecinto['prod_prog_ord_prod_gui_pre_id']]]);

                                $this->new_bitacora = [ $estadoPrecinto => 'Eliminado'];

                                $this->selectTable('Bitacora', $accion);
                              
                                $this->table->insert((array)$accion);

                                $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo();

                                $estadoPrecintoArchivo = $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->getTable()['estado'];

                                $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->Listado([
                                    'params' => $this->crearParamsKendo([
                                        [ 'field' => 'prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $guiaPrecinto['prod_prog_ord_prod_gui_pre_id']],
                                        [ 'field' => 'prod_prog_ord_prod_gui_pre_arc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                                    ])
                                ]);

                                if($rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['total'] > 0){

                                    foreach($rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['rs'] as $guiaPrecintoArchivo){

                                        $accion->ws_bit_impacto = IMPACTO_BAJO;
                                        $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO;
                                        $accion->ws_bit_descripcion = 'Eliminación de archivo ' . $guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_nombre'] . ' por eliminación de precinto ' . $guiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui_numero_xml'];
                                        $accion->ws_bit_entidad_id = $guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id'];
                                        $accion->ws_bit_parent_id = $guiaPrecinto['prod_prog_ord_prod_gui_pre_id'];

                                        $this->old_bitacora = [ $estadoPrecintoArchivo => $guiaPrecintoArchivo['edo_nombre']];

                                        $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->update(['prod_prog_ord_prod_gui_pre_arc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_pre_arc_id = ?', 'bind' => [$guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id']]]);

                                        $this->new_bitacora = [ $estadoPrecintoArchivo => 'Eliminado'];

                                        $this->selectTable('Bitacora', $accion);
                                      
                                        $this->table->insert((array)$accion);

                                    }
                                }

                            }

                        }

                        //------------------------------------------------------------------------------------------------------------//
                        // Actualizar el archivo de exportacion de la programacion de orden de produccion Main

                        $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                        $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);

                        if($rsExportacionesProgramacionOrdenProduccionMain){

                            $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                            foreach($rsProduccionProgramacionOrdenProduccionGuiaProducto['rs'] as $guiaProducto){

                                if(!$guiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']){
                                    continue;
                                }

                                $rsExportacionesProgramacionOrdenProduccionMainProducto = $tblExportacionesProgramacionOrdenProduccionMainProducto->getAll(['exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'], 'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id' => $guiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']]);

                                if($rsExportacionesProgramacionOrdenProduccionMainProducto){

                                    foreach($rsExportacionesProgramacionOrdenProduccionMainProducto as $key => $exportacionProducto){

                                        if($key == 0){

                                            $tblExportacionesProgramacionOrdenProduccionMainProducto->update(['exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => NULL], ['conditions' => 'exp_prog_ord_prod_m_prodc_id = ?', 'bind' => [$exportacionProducto['exp_prog_ord_prod_m_prodc_id']]]);

                                            continue;
                                        }

                                        $tblExportacionesProgramacionOrdenProduccionMainProducto->update(['exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => NULL, 'exp_prog_ord_prod_m_prodc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'exp_prog_ord_prod_m_prodc_id = ?', 'bind' => [$exportacionProducto['exp_prog_ord_prod_m_prodc_id']]]);

                                    }

                                }

                            }

                            $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                        }

                        //------------------------------------------------------------------------------------------------------------//


                        $response =  ['id' => $id, 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuia['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                        break;
                }
                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO:

                $rsProduccionProgramacionOrdenProduccionGuiaProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'];

                $this->new_bitacora = [ $estado => $rsProduccionProgramacionOrdenProduccionGuiaProducto['edo_nombre']];

                switch($rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $accion->ws_bit_descripcion = 'Eliminación de producto ' . $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_gui_prodc_descripcion'] . 'de la guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_ALTO;

                        $this->selectTable('Bitacora', $accion);
                      
                        $this->table->insert((array)$accion);

                        $programacionOrdenProduccion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                        if(!$rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id']){

                            $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                            break;

                        }

                        $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

                        $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->getRowNuevo(['exp_prog_ord_prod_m__ven_prog_ord_prod_id = ' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 'exp_prog_ord_prod_m__edo_id = ' => ESTADO_REGISTRADO]);


                        if($rsExportacionesProgramacionOrdenProduccionMain){

                            $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                            $rsExportacionesProgramacionOrdenProduccionMainProducto = $tblExportacionesProgramacionOrdenProduccionMainProducto->getAllNuevo(['exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'], 'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id =' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id'], 'exp_prog_ord_prod_m_prodc__edo_id != ' => ESTADO_ELIMINADO]);

                            $data = [
                              'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => NULL  
                            ];

                            if(count($rsExportacionesProgramacionOrdenProduccionMainProducto) > 1){

                                $data['exp_prog_ord_prod_m_prodc__edo_id'] = ESTADO_ELIMINADO;

                            }

                            $update = $tblExportacionesProgramacionOrdenProduccionMainProducto->update($data, ['conditions' => 'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id = ?', 'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc_id']]]);

                            $ExportacionprogramacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                        }

                        $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaProducto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                        break;
                }

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO:

                $rsProduccionProgramacionOrdenProduccionGuiaArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ARCHIVO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc__prod_prog_ord_prod_gui_id'];

                $this->new_bitacora = [ $estado => $rsProduccionProgramacionOrdenProduccionGuiaArchivo['edo_nombre']];

                switch($rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $accion->ws_bit_descripcion = 'Eliminación de archivo ' . $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_arc_nombre'] . 'de la guía de remisión '. $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_BAJO;

                        $this->selectTable('Bitacora', $accion);

                        $this->table->insert((array)$accion);

                        break;
                }

                $response =  ['id' => $id, 'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'], 'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaArchivo['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecinto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $event = false;

                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];

                $this->new_bitacora = [ $estado => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['edo_nombre']];

                switch($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__edo_id']){
                    case ESTADO_ELIMINADO:

                        $accion->ws_bit_descripcion = 'Eliminación de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_ALTO;

                        $this->selectTable('Bitacora', $accion);

                        $code_event = 'EVT_' . bin2hex(random_bytes(8));

                        $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo();

                        $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->Listado([
                            'params' => $this->crearParamsKendo([
                                [ 'field' => 'prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_id']],
                                [ 'field' => 'prod_prog_ord_prod_gui_pre_arc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                            ])
                        ]);

                        if($rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['total'] > 0){

                            $event = true;

                            $accion->ws_bit_event_id = $code_event;

                            $this->table->insert((array)$accion);

                            $estado = $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->getTable()['estado'];

                            foreach($rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['rs'] as $guiaPrecintoArchivo){

                                $tblProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo->update(['prod_prog_ord_prod_gui_pre_arc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'prod_prog_ord_prod_gui_pre_arc_id = ?', 'bind' => [$guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id']]]);

                                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO;
                                $accion->ws_bit_impacto = IMPACTO_BAJO;
                                $accion->ws_bit_descripcion = 'Eliminación de archivo ' . $guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_nombre'] . ' por eliminación de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                                $accion->ws_bit_entidad_id = $guiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id'];
                                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_id'];

                                $this->old_bitacora = [ $estado => $guiaPrecintoArchivo['edo_nombre']];
                                $this->new_bitacora = [ $estado => 'Eliminado'];

                                $this->selectTable('Bitacora', $accion);
                              
                                $this->table->insert((array)$accion);

                            }

                        }

                        if($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']){

                            $accion->ws_bit_event_id = $code_event;

                            $this->table->insert((array)$accion);

                            $event = true;

                            $this->selectTable('ProgramacionOrdenProduccionGuiaPrecinto', null);

                            $rsOldPrecinto = $this->table->getRow(['prod_prog_ord_prod_gui_pre_id' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]);

                            $estado = $this->table->getTable()['estado'];

                            $this->table->update(
                                ['prod_prog_ord_prod_gui_pre__edo_id' => ESTADO_REGISTRADO], 
                                [
                                    'conditions' => 'prod_prog_ord_prod_gui_pre_id = ?', 
                                    'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id']]
                                ]
                            );

                            $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id'];
                            $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'];
                            $accion->ws_bit_descripcion = 'Reactivación de precinto ' . $rsOldPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' por eliminación de precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_numero_xml'];
                            $accion->ws_bit__acc_id = ACCION_EDITAR;
                            $accion->ws_bit_impacto = IMPACTO_ALTO;
        
                            $this->old_bitacora = [ $estado => 'Reemplazado' ];
                            $this->new_bitacora = [ $estado => 'Registrado' ];
        
                            $this->selectTable('Bitacora', $accion);
                            $this->table->insert((array)$accion);
        
                        }

                        if(!$event){

                            $this->table->insert((array)$accion);

                        }

                        break;

                }

                $programacionOrdenProduccionVersion = (new Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion())->render($rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id']);

                $response = [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaPrecinto['prod_prog_ord_prod_gui_id'], 
                    'programacionOrdenProduccionVersion' => $programacionOrdenProduccionVersion
                ];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO:

                $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_pre_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_guia_precinto' => true,
                        'programacion_orden_produccion_guia' => true,
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];


                $accion = new stdClass();

                $accion->ws_bit__mod_id = MOD_PRODUCCION;
                $accion->ws_bit_sub__mod_id = MOD_SUB_PRODUCCION_PROGRAMACION;
                $accion->ws_bit_root_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['ven_prog_ord_prod__ven_prog_id'];
                $accion->ws_bit_entidad = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO;
                $accion->ws_bit_entidad_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_id'];
                $accion->ws_bit_parent_id = $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id'];

                $this->new_bitacora = [ $estado => $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['edo_nombre']];

                switch($rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $accion->ws_bit_descripcion = 'Eliminación de archivo ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_arc_nombre'] . ' para el precinto ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_pre_codigo'] . ' de la guía de remisión ' . $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_numero_xml'];
                        $accion->ws_bit__acc_id = ACCION_ELIMINAR;
                        $accion->ws_bit_impacto = IMPACTO_BAJO;

                        $this->selectTable('Bitacora', $accion);

                        $this->table->insert((array)$accion);

                        break;
                }

                $response = [
                    'id' => $id, 
                    'programacionOrdenProduccion' => $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'], 
                    'programacionOrdenProduccionGuia' => $rsProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo['prod_prog_ord_prod_gui_id']
                ];

                break;
            case TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_VERSION:

                $rsProduccionProgramacionOrdenProduccionGuiaVersion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prodc_v_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];


                $tblProduccionProgramacionOrdenProduccionGuia = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuia();
                $rsProduccionProgramacionOrdenProduccionGuia = $tblProduccionProgramacionOrdenProduccionGuia->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id']],
                        [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                    ])
                ]);

                $tblProduccionProgramacionOrdenProduccionGuia->update(['prod_prog_ord_prod_gui__edo_id' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__edo_id']], ['conditions' => 'prod_prog_ord_prod_gui__ven_prog_ord_prod_id = ? and prod_prog_ord_prod_gui__edo_id != ?', 'bind' => [$rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id'], ESTADO_ELIMINADO]]);

                if($rsProduccionProgramacionOrdenProduccionGuia['total'] > 0){

                    $tblVentaProgramacionOrdenProduccionProductoGuiaProducto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto();

                    foreach($rsProduccionProgramacionOrdenProduccionGuia['rs'] as $guia){

                        $tblVentaProgramacionOrdenProduccionProductoGuiaProducto->update(['prod_prog_ord_prod_gui_prodc__edo_id' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__edo_id']], ['conditions' => 'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id = ? and prod_prog_ord_prod_gui_prodc__edo_id != ?', 'bind' => [$guia['prod_prog_ord_prod_gui_id'], ESTADO_ELIMINADO]]);

                    }

                }

                switch($rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__edo_id']){
                    case ESTADO_FINALIZADO:

                        $this->selectTable('ExportacionesProgramacionOrdenProduccionMain', null);

                        $rsExportacionesProgramacionOrdenProduccionMain = $this->table->Listado([
                            'params' => $this->crearParamsKendo([
                                [ 'field' => 'exp_prog_ord_prod_m__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id']],
                                [ 'field' => 'exp_prog_ord_prod_m__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                            ])
                        ])['rs'][0];

                        if($rsExportacionesProgramacionOrdenProduccionMain){

                            $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                            return $response;

                        }

                        $newMain = $this->table->insert([
                            'exp_prog_ord_prod_m__ven_prog_ord_prod_id'   => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id'],
                            'exp_prog_ord_prod_m__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                            'exp_prog_ord_prod_m__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
                        ]);

                        if($newMain){

                            $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                            $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->Listado([ 
                                'params' => $this->crearParamsKendo([
                                    [ 'field' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id']],
                                    [ 'field' => 'ven_prog_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                                ])
                            ]);

                            $tblProduccionProgramacionOrdenProduccionGuiaProducto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto();

                            $rsProduccionProgramacionOrdenProduccionGuiaProducto = $tblProduccionProgramacionOrdenProduccionGuiaProducto->Listado([
                                'params' => $this->crearParamsKendo([
                                    [ 'field' => 'prod_prog_ord_prod_gui__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id']],
                                    [ 'field' => 'prod_prog_ord_prod_gui_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                                    [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
                                ]),
                                'joins' => [
                                    'programacion_orden_produccion_guia' => true
                                ]
                            ])['rs'];

                            if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                                $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                                foreach($rsVentaProgramacionOrdenProduccionProducto['rs'] as $key => $producto){

                                    $guia_productos = array_keys(array_column($rsProduccionProgramacionOrdenProduccionGuiaProducto, 'prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id'), $producto['ven_prog_ord_prod_prodc_id']);

                                    $guia_productos = $guia_productos ?: ['-'];

                                    foreach ($guia_productos as $item) {

                                        $guia_producto = $rsProduccionProgramacionOrdenProduccionGuiaProducto[$item];

                                        $tblExportacionesProgramacionOrdenProduccionMainProducto->insert([
                                            'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id' => $newMain,
                                            'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id' => $producto['ven_prog_ord_prod_prodc_id'],
                                            'exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id' => $guia_producto['prod_prog_ord_prod_gui_prodc_id']
                                        ]);
                    
                                    }

                                }

                            }

                        }

                        $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($newMain);

                        return $response;

                        break;

                }

                //$programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsProduccionProgramacionOrdenProduccionGuiaVersion['prod_prog_ord_prodc_v__ven_prog_ord_prod_id']);

                break;
        }

        return $response;

    }
    

    //-------------------------------------------------------------------------------------------------------------------//

    /* Aqui es la función para mostrar los archivos generados guardados en (DATA_DIR . DS . ventas) */
    
    public function PointPdfViewer(){


        $file_path = null;

        if (isset($_GET['guia_xml'])) {

            $this->selectTable('ProgramacionOrdenProduccionGuia', '');

            $rsDatos = $this->table->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $_GET['guia_xml']]
                ])
            ])['rs'][0];

            if ($rsDatos) {
                $file_path = DATA_DIR . DS . $rsDatos['prod_prog_ord_prod_gui_directorio_xml'].'.'.$rsDatos['prod_prog_ord_prod_gui_extension_xml'];
            }
          
        }

        if (isset($_GET['guia_pdf'])) {

            $this->selectTable('ProgramacionOrdenProduccionGuia', '');

            $rsDatos = $this->table->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $_GET['guia_pdf']]
                ])
            ])['rs'][0];

            if ($rsDatos['prod_prog_ord_prod_gui_directorio_pdf']) {
                $file_path = DATA_DIR . DS . $rsDatos['prod_prog_ord_prod_gui_directorio_pdf'].'.'.$rsDatos['prod_prog_ord_prod_gui_extension_pdf'];
            }
          
        }

        if (isset($_GET['guia_pdf_xml'])) {

            $this->selectTable('ProgramacionOrdenProduccionGuia', '');

            $rsDatos = $this->table->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $_GET['guia_pdf_xml']]
                ])
            ])['rs'][0];

            if ($rsDatos) {
                $file_path = DATA_DIR . DS . $rsDatos['prod_prog_ord_prod_gui_directorio_pdf_xml'];
            }
          
        }

        if ($file_path != null && file_exists($file_path)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit();
        } else {

            $defaultFile = DATA_DIR . DS . 'ventas' . DS . 'default' . DS . 'documento_blanco.pdf';

            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($defaultFile) . '"');
            header('Content-Length: ' . filesize($defaultFile));
            readfile($defaultFile);
            exit();
        }

    }

    public function PointExcelViewer(){

        $file_path = null;

        if (isset($_GET['ProgramacionOrdenProduccion'])) {
            $tblProduccionProgramacionOrdenProduccionVersion = new Produccion_Ds_ProduccionProgramacionOrdenProduccionVersion();

            $rsProduccionProgramacionOrdenProduccionVersion = $tblProduccionProgramacionOrdenProduccionVersion->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prodc_v__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prodc_v__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $_GET['ProgramacionOrdenProduccion']]
                ])
            ])['rs'][0];

            if ($rsProduccionProgramacionOrdenProduccionVersion) {
                $file_path = DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionVersion['prod_prog_ord_prodc_v_directorio'];
            }
           
        }

        if (isset($_GET['ProgramacionOrdenProduccionVersion'])) {
            $tblProduccionProgramacionOrdenProduccionVersion = new Produccion_Ds_ProduccionProgramacionOrdenProduccionVersion();

            $rsProduccionProgramacionOrdenProduccionVersion = $tblProduccionProgramacionOrdenProduccionVersion->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prodc_v__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prodc_v_id', 'operator' => 'eq', 'value' => $_GET['ProgramacionOrdenProduccionVersion']]
                ])
            ])['rs'][0];

            if ($rsProduccionProgramacionOrdenProduccionVersion) {
                $file_path = DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionVersion['prod_prog_ord_prodc_v_directorio'];
            }
           
        }

        if ($file_path && file_exists($file_path)) {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit();
        } else {
            http_response_code(404);
            echo "Archivo no encontrado.";
        }

    }

    public function DescargarArchivo(){

        if($_POST['idFile'] && $_POST['idFile'] == ''){

            exit();

        }

        $this->selectTable($_POST['table'], '');

        //$rsArchivo = $this->table->getRow([ $this->table->getTable()['id'] => $_POST['idFile'] ]);

        $rsArchivo = $this->table->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'prod_prog_ord_prod_gui_arc_id', 'operator' => 'eq', 'value' => $_POST['idFile']]
            ]),
            'joins' => [
                'programacion_orden_produccion_producto_guia' => true,
            ]
        ])['rs'][0];

        if(!$rsArchivo){

            http_response_code(404);
            echo json_encode(['status' => 1, 'error' => 'Archivo no encontrado.']);
            exit();

        }

        $accion = new stdClass();

        $this->selectTable('ProgramacionOrdenProduccionGuiaAccion', $accion);
        
        $accion->prog_ord_prod_gui_acc__prog_ord_prod_id = $rsArchivo['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'];
        $accion->prog_ord_prod_gui_acc__prod_prog_ord_prod_gui_id = $rsArchivo['prod_prog_ord_prod_gui_id'];
        $accion->prog_ord_prod_gui_acc__prod_prog_ord_prod_gui_arc_id = $rsArchivo['prod_prog_ord_prod_gui_arc_id'];
        $accion->prog_ord_prod_gui_acc__acc_id = ACCION_DESCARGAR;
        $accion->prog_ord_prod_gui_acc__edo_id = ESTADO_REGISTRADO;
        $accion->prog_ord_prod_gui_acc_json_data = json_encode([
            'Estado' => 'Descargado',
        ]);

        $this->table->insert((array)$accion);
        

        $file = DATA_DIR . DS . $rsArchivo['prod_prog_ord_prod_gui_arc_directorio'].'.'.$rsArchivo['prod_prog_ord_prod_gui_arc_extension'];


        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$rsArchivo['prod_prog_ord_prod_gui_arc_nombre'].'"');
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: must-revalidate');
        header('Content-Length: '.filesize($file));
            
        try{
            $page = file_get_contents($file);
            echo $page;
            header('Set-Cookie: fileDownload=true; path=/');
        }catch(Exception $e){
            header('Set-Cookie: fileDownload=false; path=/');	
        }
            
        exit();
        
    }

    public function DescargarArchivoPrecinto(){

        if($_POST['idFile'] && $_POST['idFile'] == ''){

            exit();

        }

        $this->selectTable($_POST['table'], '');

        $rsArchivo = $this->table->getRow([ $this->table->getTable()['id'] => $_POST['idFile'] ]);

        // $rsArchivo = $this->table->Listado([
        //     'params' => $this->crearParamsKendo([
        //         [ 'field' => 'prod_prog_ord_prod_gui_arc_id', 'operator' => 'eq', 'value' => $_POST['idFile']]
        //     ]),
        //     'joins' => [
        //         'programacion_orden_produccion_producto_guia' => true,
        //     ]
        // ])['rs'][0];

        // if(!$rsArchivo){

        //     http_response_code(404);
        //     echo json_encode(['status' => 1, 'error' => 'Archivo no encontrado.']);
        //     exit();

        // }

        // $accion = new stdClass();

        // $this->selectTable('ProgramacionOrdenProduccionGuiaAccion', $accion);
        
        // $accion->prog_ord_prod_gui_acc__prog_ord_prod_id = $rsArchivo['prod_prog_ord_prod_gui__ven_prog_ord_prod_id'];
        // $accion->prog_ord_prod_gui_acc__prod_prog_ord_prod_gui_id = $rsArchivo['prod_prog_ord_prod_gui_id'];
        // $accion->prog_ord_prod_gui_acc__prod_prog_ord_prod_gui_arc_id = $rsArchivo['prod_prog_ord_prod_gui_arc_id'];
        // $accion->prog_ord_prod_gui_acc__acc_id = ACCION_DESCARGAR;
        // $accion->prog_ord_prod_gui_acc__edo_id = ESTADO_REGISTRADO;
        // $accion->prog_ord_prod_gui_acc_json_data = json_encode([
        //     'Estado' => 'Descargado',
        // ]);

        // $this->table->insert((array)$accion);
        

        $file = DATA_DIR . DS . $rsArchivo['prod_prog_ord_prod_gui_pre_arc_directorio'].'.'.$rsArchivo['prod_prog_ord_prod_gui_pre_arc_extension'];

        if (!file_exists($file)) {
            http_response_code(404);
            exit('Archivo no encontrado');
        }

        if (ob_get_level()) {
            ob_end_clean();
        }
        

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$rsArchivo['prod_prog_ord_prod_gui_pre_arc_nombre'].'"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: '.filesize($file));
        header('Cache-Control: must-revalidate');
        $mime = mime_content_type($file);
        header('Content-Type: ' . $mime);
        
            
        try{
            $page = file_get_contents($file);
            echo $page;
            header('Set-Cookie: fileDownload=true; path=/');
        }catch(Exception $e){
            header('Set-Cookie: fileDownload=false; path=/');	
        }
            
        exit();
        
    }

    /* Manejo de errores en cada ejecución a la BD */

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

    /* crear logica de filtros similar a kendo ui */

    function crearParamsKendo(array $filtros, string $logic = 'and', ?int $skip = null, ?int $take = null): string {

        $operadoresSinValor = ['isnull', 'isnotnull', 'isempty', 'isnotempty'];
    
        $obj = [
            'filter' => [
                'logic' => $logic,
                'filters' => array_map(function ($filtro) use ($operadoresSinValor) {
                    return [
                        'field'    => $filtro['field'],
                        'operator' => $filtro['operator'],
                        'value'    => in_array($filtro['operator'], $operadoresSinValor)
                                        ? ''
                                        : ($filtro['value'] ?? '')
                    ];
                }, $filtros),
            ]
        ];
    
        // Solo se agregan si fueron especificados
        if ($skip !== null) {
            $obj['skip'] = $skip;
        }
        if ($take !== null) {
            $obj['take'] = $take;
            $obj['pageSize'] = $take;
        }
    
        return json_encode([$obj]);
    }

    function validarGuiaRemisionXml(){

        header('Content-Type: application/json');
      
        if($_FILES['prog_ord_prod_gui_nombre_xml']['type'] == 'text/xml'){

            $tipoXML = self::ObtenerTipoXml($_FILES['prog_ord_prod_gui_nombre_xml']['tmp_name']);

            if(!$tipoXML || $tipoXML['tipo'] != 'GUIA_REMISION'){

                http_response_code(400);
                echo json_encode(['status' => 1, 'error' => 'El xml no pertenece a una guia de remisión']);
                exit();

            }

            echo json_encode(['status' => 2, 'success' => 'xml validado']);
            exit();

        }else{

            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'El archivo no es un xml']);
            exit();

        }

    }

    function validarGuiaRemisionPdf(){

        header('Content-Type: application/json');

        if($_FILES['prog_ord_prod_gui_nombre_pdf']['type'] == 'application/pdf'){

            echo json_encode(['status' => 2, 'success' => 'pdf validado']);
            exit();

        }else{

            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'El archivo no es un xml']);
            exit();

        }

    }

    function eliminarGuiaRemisionXml(){

        exit();
    }

    function eliminarGuiaRemisionPdf(){

        exit();
    }


    protected static function ObtenerTipoXml($xmlTemp){

        if (empty($xmlTemp)) {

            return null;
            //return throw new Exception("El contenido XML está vacío");
            
        }

        $xmlContent = file_get_contents($xmlTemp);

        if(!$xmlContent){

            return null;
            //return throw new Exception("Error al procesar el XML");

        }

        $dom = new DOMDocument();

        if (!$dom->loadXML($xmlContent)) {

            return null;
            //throw new Exception("XML mal formateado");
        }

        $xpath = new DOMXPath($dom);
        
        // 1. Identificación por etiqueta raíz (100% confiable para NC/ND/Guías/Resúmenes/Bajas)
        $rootTag = $dom->documentElement->tagName;
        
        switch ($rootTag) {
            case 'CreditNote':
                return ['tipo' => 'NOTA_CREDITO', 'codigo' => '07'];
                //return self::extractCreditNoteData($dom);
            case 'DebitNote':
                return ['tipo' => 'NOTA_DEBITO', 'codigo' => '08'];
                //return self::extractDebitNoteData($dom);
            case 'DespatchAdvice':
                return ['tipo' => 'GUIA_REMISION', 'codigo' => '09', 'datos' => self::extractDespatchAdviceData($dom)];
                //return self::extractDespatchAdviceData($dom);
            case 'SummaryDocuments':
                return ['tipo' => 'RESUMEN_DIARIO', 'codigo' => 'RC'];
            case 'VoidedDocuments':
                return ['tipo' => 'COMUNICACION_BAJA', 'codigo' => 'RA'];
        }
        
        // 2. Para Facturas/Boletas (comparten etiqueta Invoice)
        if ($rootTag === 'Invoice') {
            $invoiceType = $xpath->evaluate('string(//cbc:InvoiceTypeCode)');
            
            if ($invoiceType === '01') {
                return ['tipo' => 'FACTURA', 'codigo' => '01'];
                //return self::extractInvoiceData($dom, 'FACTURA');
            }
            if ($invoiceType === '03') {
                return ['tipo' => 'BOLETA', 'codigo' => '03'];
                //return self::extractInvoiceData($dom, 'BOLETA');
            }
            
            // Validación adicional por serie (segundo método más confiable)
            $serie = explode('-', $xpath->evaluate('string(//cbc:ID)'))[0] ?? '';
            if (str_starts_with($serie, 'F')) {
                return ['tipo' => 'FACTURA', 'codigo' => '01'];
                //return self::extractInvoiceData($dom, 'FACTURA');
            }
            if (str_starts_with($serie, 'B')) {
                return ['tipo' => 'BOLETA', 'codigo' => '03'];
                //return self::extractInvoiceData($dom, 'BOLETA');
            }
        }

        return null;
        //throw new Exception("No se pudo identificar el documento de manera confiable");
  
    }

    private static function extractInvoiceData($dom, $docType){

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        
        // Datos básicos
        $idParts = explode('-', $xpath->evaluate('string(//cbc:ID)'));
        
        $data = [
            'tipo_documento' => $docType['type'],
            'serie' => $idParts[0] ?? '',
            'correlativo' => $idParts[1] ?? '',
            'fecha_emision' => $xpath->evaluate('string(//cbc:IssueDate)'),
            'moneda' => $xpath->evaluate('string(//cbc:DocumentCurrencyCode)'),
            'emisor' => [
                'ruc' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID)'),
                'razon_social' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)'),
                'direccion' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:StreetName)')
            ],
            'cliente' => [
                'tipo_documento' => strlen($xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID@schemeID)')) === 8 ? 'DNI' : 'RUC',
                'numero' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID)'),
                'razon_social' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')
            ],
            'totales' => [
                'gravadas' => $xpath->evaluate('string(//cac:TaxTotal/cac:TaxSubtotal[cac:TaxCategory/cbc:ID="S"]/cbc:TaxableAmount)'),
                'igv' => $xpath->evaluate('string(//cac:TaxTotal/cac:TaxSubtotal[cac:TaxCategory/cbc:ID="S"]/cbc:TaxAmount)'),
                'total' => $xpath->evaluate('string(//cac:LegalMonetaryTotal/cbc:PayableAmount)')
            ],
            'items' => []
        ];
        
        // Items
        $items = $xpath->query('//cac:InvoiceLine');
        foreach ($items as $item) {
            $itemXpath = new DOMXPath($item->ownerDocument);
            
            $data['items'][] = [
                'codigo' => $itemXpath->evaluate('string(.//cac:Item/cbc:ID)', $item),
                'descripcion' => $itemXpath->evaluate('string(.//cac:Item/cbc:Description)', $item),
                'cantidad' => $itemXpath->evaluate('string(.//cbc:InvoicedQuantity)', $item),
                'unidad_medida' => $itemXpath->evaluate('string(.//cbc:InvoicedQuantity/@unitCode)', $item),
                'precio_unitario' => $itemXpath->evaluate('string(.//cbc:PriceAmount)', $item),
                'subtotal' => $itemXpath->evaluate('string(.//cbc:LineExtensionAmount)', $item)
            ];
        }
        
        return $data;

    }

    private static function extractDebitNoteData($dom){

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        
        $idParts = explode('-', $xpath->evaluate('string(//cbc:ID)'));
        
        $data = [
            'tipo_documento' => 'NOTA_DEBITO',
            'serie' => $idParts[0] ?? '',
            'correlativo' => $idParts[1] ?? '',
            'fecha_emision' => $xpath->evaluate('string(//cbc:IssueDate)'),
            'moneda' => $xpath->evaluate('string(//cbc:DocumentCurrencyCode)'),
            'documento_afectado' => [
                'tipo' => $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:DocumentTypeCode)'),
                'serie' => explode('-', $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:ID)'))[0] ?? '',
                'correlativo' => explode('-', $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:ID)'))[1] ?? '',
                'motivo' => $xpath->evaluate('string(//cbc:Note)')
            ],
            'emisor' => [
                'ruc' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cbc:CustomerAssignedAccountID)'),
                'razon_social' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)'),
                'direccion' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:StreetName)')
            ],
            'cliente' => [
                'tipo_documento' => strlen($xpath->evaluate('string(//cac:AccountingCustomerParty/cbc:CustomerAssignedAccountID)')) === 8 ? 'DNI' : 'RUC',
                'numero' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cbc:CustomerAssignedAccountID)'),
                'razon_social' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')
            ],
            'totales' => [
                'total' => $xpath->evaluate('string(//cac:RequestedMonetaryTotal/cbc:PayableAmount)')
            ],
            'items' => []
        ];
        
        // Items
        $items = $xpath->query('//cac:DebitNoteLine');
        foreach ($items as $item) {
            $itemXpath = new DOMXPath($item->ownerDocument);
            
            $data['items'][] = [
                'codigo' => $itemXpath->evaluate('string(.//cac:Item/cbc:ID)', $item),
                'descripcion' => $itemXpath->evaluate('string(.//cac:Item/cbc:Description)', $item),
                'cantidad' => $itemXpath->evaluate('string(.//cbc:DebitedQuantity)', $item),
                'unidad_medida' => $itemXpath->evaluate('string(.//cbc:DebitedQuantity/@unitCode)', $item),
                'precio_unitario' => $itemXpath->evaluate('string(.//cbc:PriceAmount)', $item),
                'subtotal' => $itemXpath->evaluate('string(.//cbc:LineExtensionAmount)', $item),
                'motivo' => $itemXpath->evaluate('string(.//cbc:Note)', $item)
            ];
        }
        
        return $data;

    }

    protected static function extractDespatchAdviceData($dom){

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $xpath->registerNamespace('sac', 'urn:sunat:names:specification:ubl:peru:schema:xsd:SunatAggregateComponents-1');
        
        $idParts = explode('-', $xpath->evaluate('string(//cbc:ID)'));

        // Estructura generada manualmente en la version UBL 2.1.  https://cdn.www.gob.pe/uploads/document/file/3416155/RS_123-2022%20GRE.pdf.pdf
        
        $data = [
            'versionUBL' => (empty($xpath->evaluate('string(//cbc:UBLVersionID)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:UBLVersionID)')),
            'versionEstructuraDocumento' => (empty($xpath->evaluate('string(//cbc:CustomizationID)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:CustomizationID)')), // Version asignado por sunat 2.0 para lo que es GRE 
            'numeracion' => (empty($xpath->evaluate('string(//cbc:ID)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:ID)')),
            'fecha_emision' => (empty($xpath->evaluate('string(//cbc:IssueDate)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:IssueDate)')),
            'hora_emision' => (empty($xpath->evaluate('string(//cbc:IssueTime)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:IssueTime)')),
            'tipo_documento' => (empty($xpath->evaluate('string(//cbc:DespatchAdviceTypeCode)')) ? 'obligatorio' : $xpath->evaluate('string(//cbc:DespatchAdviceTypeCode)')),
            'observaciones' => $xpath->evaluate('string(//cbc:Note)'),
            //'serie' => $idParts[0] ?? '',
            //'correlativo' => $idParts[1] ?? '',
            'remitente' => [
                'tipo_documento' => (empty($xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID/@schemeID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID/@schemeID)')),
                'numero_documento' => (empty($xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID)')),
                'razon_social' => (empty($xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DespatchSupplierParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')),
            ],
            'destinatario' => [
                'tipo_documento' => (empty($xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID/@schemeID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID/@schemeID)')),
                'numero_documento' => (empty($xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID)')),
                'razon_social' => (empty($xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:DeliveryCustomerParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)')),
            ],
            'envio' => [
                'identificador' => (empty($xpath->evaluate('string(//cac:Shipment/cbc:ID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cbc:ID)')),
                'motivo' => (empty($xpath->evaluate('string(//cac:Shipment/cbc:HandlingCode)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cbc:HandlingCode)')),
                'descripcion' => $xpath->evaluate('string(//cac:Shipment/cbc:HandlingInstructions)'),
                'peso_bruto_items_seleccionados' => $xpath->evaluate('string(//cac:Shipment/cbc:NetWeightMeasure)'),
                'unidad_medida_items_seleccionados' => $xpath->evaluate('string(//cac:Shipment/cbc:NetWeightMeasure/@unitCode)'),
                'sustento_diferencia_carga' => $xpath->evaluate('string(//cac:Shipment/cbc:Information)'),
                'peso_bruto_total' => (empty($xpath->evaluate('string(//cac:Shipment/cbc:GrossWeightMeasure)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cbc:GrossWeightMeasure)')),
                'unidad_medida_total' => (empty($xpath->evaluate('string(//cac:Shipment/cbc:GrossWeightMeasure/@unitCode)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cbc:GrossWeightMeasure/@unitCode)')),
                'numero_bultos' => $xpath->evaluate('string(//cac:Shipment/cbc:TotalTransportHandlingUnitQuantity)'),
                'numero_contenedor' => $xpath->evaluate('string(//cac:TransportHandlingUnit/cac:Package/cbc:ID)'),
                'numero_precinto' => $xpath->evaluate('string(//cac:TransportHandlingUnit/cac:Package/cbc:TraceID)'),
                'modalidad_translado' => (empty($xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cbc:TransportModeCode)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cbc:TransportModeCode)')),
                'fecha_inicio' => $xpath->evaluate('string(//cac:ShipmentStage/cac:TransitPeriod/cbc:StartDate)'),
                'fecha_entrega' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:TransitPeriod/cbc:StartDate)'),
            ],
            'transportista' => [
                'tipo_documento' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:PartyIdentification/cbc:ID/@schemeID)'),
                'numero_documento' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:PartyIdentification/cbc:ID)'),
                'razon_social' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:PartyLegalEntity/cbc:RegistrationName)'),
                'numero_registro_MTC' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:PartyLegalEntity/cbc:CompanyID)'),
                'emisor_autorizacion_especial' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:AgentParty/cac:PartyLegalEntity/cbc:CompanyID)'),
                'numero_autorizacion_especial' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:CarrierParty/cac:AgentParty/cac:PartyLegalEntity/cbc:CompanyID/@schemeID)'),
            ],
            'vehiculo' => [
                'placa' => $xpath->evaluate('string(//cac:Shipment/cac:TransportHandlingUnit/cac:TransportEquipment/cbc:ID)'),
                'numero_tarjeta' => $xpath->evaluate('string(//cac:Shipment/cac:TransportHandlingUnit/cac:TransportEquipment/cac:ApplicableTransportMeans/cbc:RegistrationNationalityID)'),
                'emisor_autorizacion_especial' => $xpath->evaluate('string(//cac:Shipment/cac:TransportHandlingUnit/cac:TransportEquipment/cac:ShipmentDocumentReference/cbc:ID)'),
                'numero_autorizacion_especial' => $xpath->evaluate('string(//cac:Shipment/cac:TransportHandlingUnit/cac:TransportEquipment/cac:ShipmentDocumentReference/cbc:ID/@schemeID )'),
            ],
            'conductor' => [
                'tipo' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cbc:JobTitle)'),
                'tipo_documento' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cbc:ID/@schemeID)'),
                'numero_documento' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cbc:ID)'),
                'nombres' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cbc:FirstName)'),
                'apellidos' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cbc:FamilyName)'),
                'numero_licencia' => $xpath->evaluate('string(//cac:Shipment/cac:ShipmentStage/cac:DriverPerson/cac:IdentityDocumentReference/cbc:ID)')
            ],
            'punto_partida' => [
                'ubigeo' => (empty($xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cbc:ID)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cbc:ID)')),
                'direccion' => (empty($xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cac:AddressLine/cbc:Line)')) ? 'obligatorio' : $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cac:AddressLine/cbc:Line)')),
                'numero_ruc' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cbc:AddressTypeCode/@listID)'),
                'codigo_establecimiento' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:Despatch/cac:DespatchAddress/cbc:AddressTypeCode)')
            ],
            'punto_llegada' => [
                'ubigeo' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:DeliveryAddress/cbc:ID)'),
                'direccion' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:DeliveryAddress/cac:AddressLine/cbc:Line)'),
                'numero_ruc' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:DeliveryAddress/cbc:AddressTypeCode/@listID)'),
                'codigo_establecimiento' => $xpath->evaluate('string(//cac:Shipment/cac:Delivery/cac:DeliveryAddress/cbc:AddressTypeCode)')
            ],
            'items' => []
        ];
        
        $items = $xpath->query('//cac:DespatchLine');

        foreach ($items as $item) {
            $itemXpath = new DOMXPath($item->ownerDocument);

            $data['items'][] = [
                'numero' => (empty($itemXpath->evaluate('string(.//cbc:ID)', $item)) ? $itemXpath->evaluate('string(.//cac:OrderLineReference/cbc:LineID)', $item) :  $itemXpath->evaluate('string(.//cbc:ID)', $item) ),
                'cantidad' => $itemXpath->evaluate('string(.//cbc:DeliveredQuantity)', $item),
                'unidad_medida' => $itemXpath->evaluate('string(.//cbc:DeliveredQuantity/@unitCode)', $item),
                'descripcion' => $itemXpath->evaluate('string(.//cac:Item/cbc:Description)', $item),
                'codigo' => $itemXpath->evaluate('string(.//cac:Item/cac:SellersItemIdentification/cbc:ID)', $item),
                'codigo_sunat' => $itemXpath->evaluate('string(.//cac:Item/cac:CommodityClassification/cbc:ItemClassificationCode)', $item),
                'codigo_GTIN' => $itemXpath->evaluate('string(.//cac:Item/cac:StandardItemIdentification/cbc:ID)', $item),
                'tipo_estructura_GTIN' => $itemXpath->evaluate('string(.//cac:Item/cac:StandardItemIdentification/cbc:ID/@schemeID)', $item),
                'informacion_adicional' => [
                    'nombre_concepto' => $itemXpath->evaluate('string(.//cac:Item/cac:AdditionalItemProperty/cbc:Name)', $item),
                    'codigo_concepto' => $itemXpath->evaluate('string(.//cac:Item/cac:AdditionalItemProperty/cbc:NameCode)', $item),
                    'valor' => $itemXpath->evaluate('string(.//cac:Item/cac:AdditionalItemProperty/cbc:Value)', $item),
                    'bien_normalizado' => $itemXpath->evaluate('string(.//cac:Item/cac:AdditionalItemProperty/cbc:Value)', $item),
                    'numeracion_DAM' => $itemXpath->evaluate('string(.//cac:AdditionalItemProperty/cbc:Value)', $item),
                    'numero_serie_DAM' => $itemXpath->evaluate('string(.//cac:Item/cac:AdditionalItemProperty/cbc:Value)', $item),
                ]
            ];
     
        }
        
        return $data;
    }

    private static function extractCreditNoteData($dom) {
        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $xpath->registerNamespace('cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $xpath->registerNamespace('sac', 'urn:sunat:names:specification:ubl:peru:schema:xsd:SunatAggregateComponents-1');
        
        $idParts = explode('-', $xpath->evaluate('string(//cbc:ID)'));
        
        $data = [
            'tipo_documento' => 'NOTA_CREDITO',
            'serie' => $idParts[0] ?? '',
            'correlativo' => $idParts[1] ?? '',
            'fecha_emision' => $xpath->evaluate('string(//cbc:IssueDate)'),
            'fecha_vencimiento' => $xpath->evaluate('string(//cbc:DueDate)'),
            'moneda' => $xpath->evaluate('string(//cbc:DocumentCurrencyCode)'),
            'tipo_nota' => $xpath->evaluate('string(//cbc:Note/@languageLocaleID)'), // Código de tipo de nota
            'motivo' => $xpath->evaluate('string(//cbc:Note)'),
            'documento_afectado' => [
                'tipo' => $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:DocumentTypeCode)'),
                'serie' => explode('-', $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:ID)'))[0] ?? '',
                'correlativo' => explode('-', $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:ID)'))[1] ?? '',
                'fecha_emision' => $xpath->evaluate('string(//cac:BillingReference/cac:InvoiceDocumentReference/cbc:IssueDate)')
            ],
            'emisor' => [
                'ruc' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID)'),
                'tipo_documento' => strlen($xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyIdentification/cbc:ID@schemeID)')) === 8 ? 'DNI' : 'RUC',
                'razon_social' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)'),
                'nombre_comercial' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PartyName/cbc:Name)'),
                'direccion' => [
                    'ubigeo' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:ID)'),
                    'direccion' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:StreetName)'),
                    'departamento' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:CityName)'),
                    'provincia' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:CountrySubentity)'),
                    'distrito' => $xpath->evaluate('string(//cac:AccountingSupplierParty/cac:Party/cac:PostalAddress/cbc:District)')
                ]
            ],
            'cliente' => [
                'numero' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID)'),
                'tipo_documento' => strlen($xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyIdentification/cbc:ID@schemeID)')) === 8 ? 'DNI' : 'RUC',
                'razon_social' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PartyLegalEntity/cbc:RegistrationName)'),
                'direccion' => $xpath->evaluate('string(//cac:AccountingCustomerParty/cac:Party/cac:PostalAddress/cbc:StreetName)')
            ],
            'totales' => [
                'total_gravadas' => $xpath->evaluate('string(//sac:AdditionalMonetaryTotal[cbc:ID="1001"]/cbc:PayableAmount)'),
                'total_igv' => $xpath->evaluate('string(//sac:AdditionalMonetaryTotal[cbc:ID="2001"]/cbc:PayableAmount)'),
                'total_isc' => $xpath->evaluate('string(//sac:AdditionalMonetaryTotal[cbc:ID="2002"]/cbc:PayableAmount)'),
                'otros_cargos' => $xpath->evaluate('string(//sac:AdditionalMonetaryTotal[cbc:ID="2003"]/cbc:PayableAmount)'),
                'total_descuentos' => $xpath->evaluate('string(//sac:AdditionalMonetaryTotal[cbc:ID="2005"]/cbc:PayableAmount)'),
                'importe_total' => $xpath->evaluate('string(//cac:RequestedMonetaryTotal/cbc:PayableAmount)')
            ],
            'leyendas' => [],
            'items' => []
        ];
        
        // Leyendas (textos adicionales)
        $leyendas = $xpath->query('//cac:AdditionalProperty/cbc:Value');
        foreach ($leyendas as $leyenda) {
            $data['leyendas'][] = $leyenda->nodeValue;
        }
        
        // Items (detalle de la nota)
        $items = $xpath->query('//cac:CreditNoteLine');
        foreach ($items as $item) {
            $itemXpath = new DOMXPath($item->ownerDocument);
            
            $itemData = [
                'id' => $itemXpath->evaluate('string(.//cbc:ID)', $item),
                'codigo' => $itemXpath->evaluate('string(.//cac:Item/cbc:ID)', $item),
                'descripcion' => $itemXpath->evaluate('string(.//cac:Item/cbc:Description)', $item),
                'cantidad' => $itemXpath->evaluate('string(.//cbc:CreditedQuantity)', $item),
                'unidad_medida' => $itemXpath->evaluate('string(.//cbc:CreditedQuantity/@unitCode)', $item),
                'precio_unitario' => $itemXpath->evaluate('string(.//cbc:PriceAmount)', $item),
                'subtotal' => $itemXpath->evaluate('string(.//cbc:LineExtensionAmount)', $item),
                'tipo_afectacion_igv' => $itemXpath->evaluate('string(.//cac:TaxTotal/cac:TaxSubtotal/cac:TaxCategory/cbc:TaxExemptionReasonCode)', $item),
                'igv' => $itemXpath->evaluate('string(.//cac:TaxTotal/cac:TaxSubtotal/cbc:TaxAmount)', $item),
                'isc' => $itemXpath->evaluate('string(.//cac:TaxTotal/cac:TaxSubtotal[cac:TaxCategory/cbc:ID="2002"]/cbc:TaxAmount)', $item),
                'descuentos' => [],
                'cargos' => [],
                'motivo' => $itemXpath->evaluate('string(.//cbc:Note)', $item)
            ];
            
            // Descuentos aplicados al item
            $descuentos = $itemXpath->query('.//cac:AllowanceCharge[cbc:ChargeIndicator="false"]', $item);
            foreach ($descuentos as $descuento) {
                $descXpath = new DOMXPath($descuento->ownerDocument);
                $itemData['descuentos'][] = [
                    'monto' => $descXpath->evaluate('string(.//cbc:Amount)', $descuento),
                    'motivo' => $descXpath->evaluate('string(.//cbc:AllowanceChargeReason)', $descuento)
                ];
            }
            
            // Cargos adicionales al item
            $cargos = $itemXpath->query('.//cac:AllowanceCharge[cbc:ChargeIndicator="true"]', $item);
            foreach ($cargos as $cargo) {
                $cargoXpath = new DOMXPath($cargo->ownerDocument);
                $itemData['cargos'][] = [
                    'monto' => $cargoXpath->evaluate('string(.//cbc:Amount)', $cargo),
                    'motivo' => $cargoXpath->evaluate('string(.//cbc:AllowanceChargeReason)', $cargo)
                ];
            }
            
            $data['items'][] = $itemData;
        }
        
        return $data;
    }

}