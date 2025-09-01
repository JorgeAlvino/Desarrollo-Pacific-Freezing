<?php

class Usuarios_Fe_Svc_ProcesosConfigurarUsuario
{
    public function contenidoCrearPermiso()
    {
        echo (new Usuarios_Fe_Wgt_ContenidoCrearPermiso())->render();
    }
    public  function listadoPermisosUsuario()
    {
        $callback = $_GET['callback'];

        $idUsuario = json_decode($_POST['params'], true)[0]['idUsuario'];

        if ($_POST['params'] != '') {
            //$_SESSION['mod_tareas']['listado_tareas']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }
		
        $rsPermisos = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getPermisosUsuario($idUsuario,$params);

        $listadoPermisos = [];
        if (count($rsPermisos['rs']) > 0) {
            foreach ($rsPermisos['rs'] as $item) {
            	//Add para visualizacion de tipo de permiso
					$idSubmodulo = $item['mod_id'];
			        if ($idSubmodulo == 8) {
			            //8 Listado Pedidos
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==2){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 31) {
			            //31 Listado Servicios
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "ADMINISTRADOR";
			            }else if($item['uelmp_permiso']==2){
			            	$permiso = "CONTADOR";
			            }else if($item['uelmp_permiso']==3){
			            	$permiso = "ENCARGADO";
			            }
			        } elseif ($idSubmodulo == 17) {
			            //17 Listado
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==2){
			            	$permiso = "SUPERVISOR";
			            }else if($item['uelmp_permiso']==3){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 25) {
			            //25 Listado de permisos
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==2){
			            	$permiso = "SUPERVISOR";
			            }else if($item['uelmp_permiso']==3){
			            	$permiso = "SUPERVISOR - ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 30) {
			            //30 Listado de Comisiones
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==2){
			            	$permiso = "SUPERVISOR";
			            }else if($item['uelmp_permiso']==3){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 34 || $idSubmodulo == 51) {
			            //34 Listado de documentos
			            //51 Listado de documentos - nuevos
			            if ($item['uelmp_permiso']==ID_USUARIO_RECEPCIONISTA){
			            	$permiso = "RECEPCIONISTA";
			            }else if($item['uelmp_permiso']==ID_USUARIO_OPERADOR){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_CONTADOR){
			            	$permiso = "CONTADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_GERENCIAL){
			            	$permiso = "GERENCIAL";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ALMACENERO){
			            	$permiso = "ALMACENERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR_PLANTA){
			            	$permiso = "ADMINISTRADOR DE PLANTA";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 39) {
			            //39 Programación de pagos
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_GERENCIAL){
			            	$permiso = "GERENCIAL";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }
			        } elseif ($idSubmodulo == 44) {
			            //44 Listado órdenes pago
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_CONTADOR){
			            	$permiso = "CONTADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_GERENCIAL){
			            	$permiso = "GERENCIAL";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR_PLANTA){
			            	$permiso = "ADMINISTRADOR DE PLANTA";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			           
			        } elseif ($idSubmodulo == 47) {
			            //47 Cuentas bancarias
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_GERENCIAL){
			            	$permiso = "GERENCIAL";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR_PLANTA){
			            	$permiso = "ADMINISTRADOR DE PLANTA";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 42) {
			            //42 Listado de fondos
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_OPERADOR){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } elseif ($idSubmodulo == 43) {
			            //43 Listado de rendiciones
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_OPERADOR){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_CONTADOR){
			            	$permiso = "CONTADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_GERENCIAL){
			            	$permiso = "GERENCIAL";
			            }else if($item['uelmp_permiso']==ID_USUARIO_FINANCIERO){
			            	$permiso = "FINANCIERO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			            
			        } elseif ($idSubmodulo == 46) {
			            //46 Listado de encuestas
			            if ($item['uelmp_permiso']==1){
			            	$permiso = "BÁSICO";
			            }else if($item['uelmp_permiso']==ID_USUARIO_OPERADOR){
			            	$permiso = "OPERADOR";
			            }else if($item['uelmp_permiso']==ID_USUARIO_ADMINISTRADOR){
			            	$permiso = "ADMINISTRADOR";
			            }
			        } else {
			            $permiso = "BÁSICO";
			        }
			    //End agregate
                $listadoPermisos[] = [
                    'empresa' => $item['emp_nombre'],
                    'localidad' => $item['loc_nombre'],
                    'modulo' => $item['mod_nombre'],
                    'permiso' => $permiso,
                ];
            }
        }

        $response = array('data' => $listadoPermisos, 'count' => $rsPermisos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listaLocalidadesEmpresa()
    {
        echo (new Usuarios_Fe_Wgt_ListaLocalidadesEmpresa())->render();
    }

    public function listaSubmodulosModulo()
    {
        echo (new Usuarios_Fe_Wgt_ListaSubmodulosModulo())->render();
    }

    public function listaTiposPermisoSubmodulo()
    {
        echo (new Usuarios_Fe_Wgt_ListaTiposPermisoSubmodulo())->render();
    }

    public function guardarPermiso()
    {
        header('Content-Type: application/json');

        if (!isset($_POST['CU_iptIdUsuario']) || $_POST['CU_iptIdUsuario'] == 0) {
            $error['CU_iptIdUsuario'] = 'Usuario no identificado. Actualice la página por favor.';
        }
        if (!isset($_POST['CU_iptEmpresa']) || $_POST['CU_iptEmpresa'] == 0) {
            $error['CU_iptEmpresa'] = 'Tiene que seleccionar la empresa.';
        }
        if (!isset($_POST['CU_iptLocalidad']) || $_POST['CU_iptLocalidad'] == 0) {
            $error['CU_iptLocalidad'] = 'Tiene que seleccionar la localidad.';
        }
        if (!isset($_POST['CU_iptModulo']) || $_POST['CU_iptModulo'] == 0) {
            $error['CU_iptModulo'] = 'Tiene que seleccionar el módulo.';
        }
        if (!isset($_POST['CU_iptSubModulo']) || $_POST['CU_iptSubModulo'] == 0) {
            $error['CU_iptSubModulo'] = 'Tiene que seleccionar el submódulo.';
        }
        if (!isset($_POST['CU_iptTipoPermiso']) || $_POST['CU_iptTipoPermiso'] == 0) {
            $error['CU_iptTipoPermiso'] = 'Tiene que seleccionar el tipo de permiso.';
        }

        if (count($error) > 0) {
            $response = array('status' => STATUS_FAIL, 'error' => $error);
            echo json_encode($response);
            exit();
        }

        $tblUELMP = new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso();

        $exists = $tblUELMP->getRow([
            'uelmp_usu_id' => $_POST['CU_iptIdUsuario'],
            'uelmp_emp_id' => $_POST['CU_iptEmpresa'],
            'uelmp_loc_id' => $_POST['CU_iptLocalidad'],
            'uelmp_mod_id' => $_POST['CU_iptSubModulo'],
            //'uelmp_permiso' => $_POST['CU_iptTipoPermiso'],
        ]);

        if (!$exists) {
            $tblUELMP->insert([
                'uelmp_usu_id' => $_POST['CU_iptIdUsuario'],
                'uelmp_emp_id' => $_POST['CU_iptEmpresa'],
                'uelmp_loc_id' => $_POST['CU_iptLocalidad'],
                'uelmp_mod_id' => $_POST['CU_iptSubModulo'],
                'uelmp_permiso' => $_POST['CU_iptTipoPermiso'],
            ]);

            $response = array('status' => STATUS_OK);
        } else {
            if ($exists['uelmp_estado'] == 1) {
                if ($exists['uelmp_permiso'] == $_POST['CU_iptTipoPermiso']) {
                    $response = array('status' => STATUS_FAIL, 'error' => ['CU_iptTipoPermiso' => 'Ya tiene asignado este permiso.']);
                } else {
                    $tblUELMP->update(['uelmp_permiso' => $_POST['CU_iptTipoPermiso']], ['conditions' => 'uelmp_id = ?', 'bind' => [$exists['uelmp_id']]]);
                    $response = array('status' => STATUS_OK);
                }
            } else {
                $tblUELMP->update(['uelmp_permiso' => $_POST['CU_iptTipoPermiso'], 'uelmp_estado' => 1], ['conditions' => 'uelmp_id = ?', 'bind' => [$exists['uelmp_id']]]);
                $response = array('status' => STATUS_OK);
            }
        }

        echo json_encode($response);
    }

    public function habilitarPermiso()
    {
        header('Content-Type: application/json');

        (new Usuarios_Ds_Usuario())->update(['usu_nuevo_permiso' => 1], ['conditions' => 'usu_id = ?', 'bind' => [$_POST['idUsuario']]]);

        echo json_encode(array('status' => STATUS_OK));
    }

    public function deshabilitarPermiso()
    {
        header('Content-Type: application/json');

        (new Usuarios_Ds_Usuario())->update(['usu_nuevo_permiso' => 0], ['conditions' => 'usu_id = ?', 'bind' => [$_POST['idUsuario']]]);

        echo json_encode(array('status' => STATUS_OK));
    }
}
