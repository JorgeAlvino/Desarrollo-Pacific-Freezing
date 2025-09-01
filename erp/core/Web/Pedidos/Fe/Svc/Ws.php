<?php
class Pedidos_Fe_Svc_Ws
{
    public function listaProductosCodigo()
    {
        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        $campo = $_GET['campo'];
        $valor = $_GET['valor'];
        $idEmpresa = $_GET['empresa'];
        $idEmpresaOrganizacion = $_GET['organizacion'];

        if (strlen($valor) >= 3) {

            $tblProductos = new Articulos_Ds_ArticuloEmpresa();

            //$rsProductos = $tblProductos->getProductosStock(/*array($campo => $valor)*/$valor, $idEmpresa, $idEmpresaOrganizacion);
            
            $rsProductos = $tblProductos->getProductosStock($valor);

            echo $callback . '(' . json_encode($rsProductos) . ')';
        } else {
            echo $callback . '(' . json_encode(array()) . ')';
        }
    }

    public function listaColaboradores()
    {
        Pedidos_Fe_Wgt_ListadoColaboradores::render();
    }

    public function configuracionBusquedaColaborador()
    {
        echo Pedidos_Fe_Wgt_ConfiguracionListadoColaborador::render();
    }

    public function guardarConfiguracionListadoColaborador()
    {
        header('Content-Type: application/json');

        $tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

        if ($_POST['LC_iptOrigenConfiguracion'] != 'SA_') {
            $tblUsuarioRegistry->setRegistry('CL_' . $_POST['LC_iptTipoConfiguracion'] . '_FILTRO_ESTADO', $_POST['LC_iptFiltroEstado']);
            $tblUsuarioRegistry->setRegistry('CL_' . $_POST['LC_iptTipoConfiguracion'] . '_FILTRO_SITUACION', $_POST['LC_iptFiltroCituacion']);
        }

        $listaTipoTrabajador = '';

        if (count($_POST['LC_iptFiltroTipoTrabajador']) > 0) {
            $listaTipoTrabajador = implode(',', $_POST['LC_iptFiltroTipoTrabajador']);
        }

        $tblUsuarioRegistry->setRegistry('CL_' . $_POST['LC_iptTipoConfiguracion'] . '_FILTRO_TIPO_TRABAJADOR', $listaTipoTrabajador);

        if ($_POST['LC_iptIncluirEmpresas'] != '') {
            $incluirEmpresas = 1;
        } else {
            $incluirEmpresas = 0;
        }

        $tblUsuarioRegistry->setRegistry('CL_' . $_POST['LC_iptTipoConfiguracion'] . '_FILTRO_INCLUIR_EMPRESAS', $incluirEmpresas);

        $response = array('status' => 2);
        echo json_encode($response);
        exit();
    }

    public function listaTipoAtencion()
    {
        $callback = $_GET['$callback'];

        $listaTipo[0] = array('tipoId' => 1, 'tipoNombre' => 'Normal');
        $listaTipo[1] = array('tipoId' => 2, 'tipoNombre' => 'Urgencia');
        $listaTipo[2] = array('tipoId' => 3, 'tipoNombre' => 'Emergencia');


        $response['d'] = array('results' => $listaTipo, '__count' => count($listaTipo));

        //echo $callback . '(' . json_encode($listaTipo) . ')';
        //$response = arraY('data' => $listaTipo);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function cambiarTipoPedido()
    {
        $idPedido = $_POST['idPedido'];
        $idTipo = $_POST['idTipo'];

        $tblPedido = new Pedidos_Ds_Pedido();

        $tblPedido->updateTipoPedido($idPedido, $idTipo);
    }

    public function listaCentroCostos()
    {
        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        $valor = $_GET['valor'];
        $idEmpresa = $_GET['empresa'];
        $idEmpresaOrganizacion = $_GET['organizacion'];

        if (strlen($valor) > 2) // empezando de 3
        {
            $tblCentroCostos = new Empresas_Ds_EmpresaCentroCosto();

            $rsCentroCostos = $tblCentroCostos->getListaCentroCostos($valor, $idEmpresa, $idEmpresaOrganizacion);

            echo $callback . '(' . json_encode($rsCentroCostos) . ')';
        } else {
            echo $callback . '(' . json_encode(array()) . ')';
        }
    }

    public function impresionCargoPedido()
    {
        header('Content-Type: application/json');

        $idPedido = $_POST['idPedido'];

        $status = 1;

        if ($idPedido !== FALSE) {

            $nombrePdf = Pedidos_Fe_Wgt_PdfDocumentoCargoPedido::render($idPedido);

            if ($nombrePdf !== FALSE) {
                $status = 2;

                $datos['file'] = $nombrePdf;
            }
        }

        $response = array('status' => $status, 'error' => $error, 'datos' => $datos);
        echo json_encode($response);
        exit();
    }
}
