<?php
/* Class que agrupa procesos */

class Personas_Fe_Svc_ProcesosNuevaPersona
{
    public function GuardarPersona()
    {
        $tblPersona = new Personas_Ds_Persona();

        if ($_POST['NP_iptNombre'] == '') {
            $error['NP_iptNombre'] = 'Ingrese el nombre';
        }

        if ($_POST['NP_iptApellidoPaterno'] == '') {
            $error['NP_iptApellidoPaterno'] = 'Ingrese el apellido paterno';
        }

        if ($_POST['NP_iptTipoDocumento'] == '0') {
            $error['NP_iptTipoDocumento'] = 'Seleccione el tipo';
        }

        if ($_POST['NP_iptNroDocumento'] == '') {
            $error['NP_iptNroDocumento'] = 'Ingrese nro documento';
        } else {
            if ($tblPersona->existeDni($_POST['NP_iptNroDocumento'])) {
                $error['NP_iptNroDocumento'] = 'Nro ya existe';
            }
        }

        if ($_POST['NP_iptFechaNacimiento'] == '') {
            $error['NP_iptFechaNacimiento'] = 'Ingrese la fecha nacimiento';
        }

        if ($_POST['NP_iptGenero'] == '') {
            $error['NP_iptGenero'] = 'Seleccione el genero';
        }

        if ($_POST['NP_iptEstadoCivil'] == '0') {
            $error['NP_iptEstadoCivil'] = 'Seleccione el estado civil';
        }

        if ($_POST['NP_iptEmpresa'] == '' || $_POST['NP_iptEmpresa'] == '0') {
            $error['NP_iptEmpresa'] = 'Seleccione el Empresa';
        }

        $siDatosEmpresa = TRUE;

        if ($_POST['NP_iptEmpresaArea'] == '' || $_POST['NP_iptEmpresaArea'] == '0') {
            $error['NP_iptEmpresaArea'] = 'Seleccione el área';
        }

        if ($_POST['NP_iptEmpresaCargo'] == '' || $_POST['NP_iptEmpresaCargo'] == '0') {
            $error['NP_iptEmpresaCargo'] = 'Seleccione el cargo';
        }

        if ($_POST['NP_iptEmpresaCargo'] != 43) // Si es distinto del cargo de PRACTICANTE
        {
            if ($_POST['NP_iptTipoTrabajador'] == '' || $_POST['NP_iptTipoTrabajador'] == '0') {
                $error['NP_iptTipoTrabajador'] = 'Seleccione el tipo de trabajador';
            }
        }

        if ($_POST['NP_iptLocalidad'] == '' || $_POST['NP_iptLocalidad'] == '0') {
            $error['NP_iptLocalidad'] = 'Seleccione una localidad';
        }

        if (count($error) > 0) {
            $response = array('status' => 1, 'error' => $error);
            echo json_encode($response);
            exit();
        }

        $idPersona = $tblPersona->insertar($_POST);

        if ($idPersona !== FALSE && $siDatosEmpresa) {
            // si cargo imagen
            if (file_exists(DATA_DIR . DS . 'img' . DS . 'tmp' . DS . 'foto-' . $_POST['NP_iptFotoNombre'] . '.png')) {
                @rename(DATA_DIR . DS . 'img' . DS . 'tmp' . DS . 'foto-' . $_POST['NP_iptFotoNombre'] . '.png', DATA_DIR . DS . 'img' . DS . 'fotoperfil' . DS . 'foto-' . $idPersona . '.png');

                $datosPersona = ['prs_foto_perfil' => 1];

                $tblPersona->update($datosPersona, array('conditions' => 'prs_id = ?', 'bind' => array($idPersona)));
            }

            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

            $post = $_POST;

            $post['NP_iptIdPersona'] = $idPersona;

            $tblPersonaEmpresa->insertar($post);

            $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
            $tblPersonaLocalidad->actualizarPersonaLocalidad($idPersona, $_POST['NP_iptLocalidad']);
        }

        $response = array('status' => 2);

        echo json_encode($response);
    }

    public function cargarFoto()
    {
        $ramdomString = bmgPrm(4);

        //echo $ramdomString;

        $foto = new Upload($_FILES['OA_iptFoto']);

        if ($foto->uploaded) {
            $foto->file_new_name_body = 'foto-' . $ramdomString;
            $foto->image_resize = true;
            $foto->image_convert = 'png';
            $foto->image_x = 800;
            $foto->image_ratio_y = true;
            $foto->process(DATA_DIR . DS . 'img' . DS . 'tmp');

            if ($foto->processed) {
                $foto->Clean();
            }
        } else {
            echo 'No cargo archivo';
        }
    }

    public function recargarFotoTmp()
    {
        ///var_dump($_POST['fotoNombreRandom']);

        if (file_exists(DATA_DIR . DS . 'img' . DS . 'tmp' . DS . 'foto-' . $_POST['fotoNombreRandom'] . '.png')) {
            echo '<img src="/svc/img/160x160/tmp_foto-' . $_POST['fotoNombreRandom'] . '.png" />';
        } else {
            echo 'No hay imagen a mostrar';
        }
    }
}
