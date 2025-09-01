<?php

// Función que se conecta a la base de datos de blue media para obtener datos de proveedores
function ruc($ruc)
{
    $AUTH_UID = '8mjTy4Y522t7f3U';
    $AUTH_PWD = 'FJjnrkHyn9uysGG';

    $client = new GuzzleHttp\Client(['timeout'  => 60]);

    $response = $client->request('POST', 'http://sunat.hostper.com', ['form_params' => ['ruc' => $ruc], 'auth' => [$AUTH_UID, $AUTH_PWD]]);
    //$response = $client->request('POST', 'http://sunat.hostper.com', ['form_params' => ['tc' => 'Y-m-d'], 'auth' => [$AUTH_UID, $AUTH_PWD]]);

    if ($response->getStatusCode() == 200) {
        $json = json_decode($response->getBody());

        if ($json->status == STATUS_OK) {
            return $json;
        }

        return false;
    }
}
//validar fecha 
function validateDate($date, $format = 'Y-m-d')
{
    $d = DateTime::createFromFormat($format, $date);
    if ($d && $d->format($format) == $date) {
        return $d;
    }

    return false;
}
//funciones en reemplazo de bmgEncrypt
function ftnEncrypt($str, $key = APP_ENCRYPT_KEY, $safe = false)
{

    $crypt = new Phalcon\Crypt();
    //$crypt->setCipher('blowfish');

    return $crypt->encryptBase64($str, $key, $safe);
}

//funciones en reemplazo de bmgDecrypt
function ftnDecrypt($code, $key = APP_ENCRYPT_KEY, $safe = false)
{

    $crypt = new Phalcon\Crypt();
    //$crypt->setCipher('blowfish');

    return trim($crypt->decryptBase64($code, $key, $safe));
}

function get_client_ip_server()
{
    $ipaddress = '';
    if ($_SERVER['HTTP_CLIENT_IP'])
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if ($_SERVER['HTTP_X_FORWARDED_FOR'])
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if ($_SERVER['HTTP_X_FORWARDED'])
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if ($_SERVER['HTTP_FORWARDED_FOR'])
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if ($_SERVER['HTTP_FORWARDED'])
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if ($_SERVER['REMOTE_ADDR'])
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function ftnLogin($userField = '', $passField = '', $objUser = '',  $strError = [], $key = 'usr', $strUser = '', $strPass = '', $isFunction = false)
{

    $logged = 0;

    if ($strUser != '' && $strPass != '') {
        $userValue = $strUser;
        $passValue = $strPass;
    } else {
        $userValue = bmgPost('user');
        $passValue = bmgPost('pass');
    }

    if ($isFunction === false) {
        $isService = true;
    } else {
        $isService = false;
    }

    $error = array();

    if ($userValue == '') {
        $logged = 4; // usuario en blanco
        $error['user'] = $strError['user'];
    }

    if ($passValue == '') {
        $logged = 5; // Contraseña en blanco
        $error['pass'] = $strError['pass'];
    }

    if (count($error) > 0) {
        $_SESSION['postuser'] = $_POST;
        $_SESSION['erroruser'] = $error;


        //ini mofigicado por Gerson
        if ($isService) {
            bmgGoBack();
        }

        return $logged;
        //fin modificado por Gerson
    }

    if ($objUser != '') {
        global $db;

        $sql = 'select * from ' . $objUser . ' where ' . $userField . ' =?';

        if (current(explode('.', Phalcon\Version::get())) >= 4) {
            $fechMode = \Phalcon\Db\Enum::FETCH_OBJ;
        } else {
            $fechMode = \Phalcon\Db::FETCH_OBJ;
        }

        $row = $db->fetchOne($sql, $fechMode, array($userValue));
    }

    if ($row) {
        //$dpwd = bmgDecrypt($row->$passField);
        //cambiado por deprecación de la funcion bmgDecrypt()
        $dpwd = ftnDecrypt($row->$passField);

        if (defined('USE_SECUR_PWD')) {
            if (USE_SECUR_PWD == false) {
                $dpwd = $row->$passField;
            }
        }

        if ($passValue == $dpwd) {
            $data = bmgToArray($row);
            // no almacenar en la sesión la clave del usuario
            unset($data[$passField]);

            $data['loginkey'] = 'W6PTO22V897WTZOEZG9SPK2EN2GU7ADU';

            $sesion = new Zend_Session_Namespace($key);

            $_SESSION[$key] = $data;

            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

            $_SESSION['usuario_actividad'] = 1;
            $_SESSION[FE_USER_SESSION]['__ip_local'] = get_client_ip_server();

            // 24 horas de duración para la Sesión
            //$sesion->setExpirationSeconds(1209600);

            if (!isset($sesion->initialized)) {
                Zend_Session::regenerateId();
                $sesion->initialized = true;
            }

            $_SESSION['sessionid'] = session_id();

            $_SESSION[$key]['usu_session_key'] = session_id();

            //actualizar session id
            $db->updateAsDict($objUser, ['usu_session_key' => session_id()], ['conditions' => 'usu_id = ?', 'bind' => [$data['usu_id']]]);

            $logged = 1;
        } else {
            if ($isFunction) {
                $logged = 2; // No coinciden las contraseñas
            } else {
                $error['pass'] = $strError['error'];
            }
        }
    } else {
        if ($isFunction) {
            $logged = 3; // no se encontro el registro
        } else {
            $error['error'] = $strError['error'];
        }
    }

    if (count($error) > 0) {
        $_SESSION['erroruser'] = $error;
    }

    if ($isService) {
        bmgGoBack();
    }

    return $logged;
}

function ftnFormatDecimal($valor = 0, $decimal = 2) // extendido de bmgToDecimal()
{
    $nValor = rtrim($valor, '0');

    $strPosPoint = strpos($nValor, '.');

    $strLen = strlen($nValor);

    if ($strPosPoint !== FALSE) {
        if (($strLen - $strPosPoint) <= 2) {
            return bmgToDecimal($nValor, $decimal);
        } else {
            return $nValor;
        }
    } else {
        return bmgToDecimal($valor, $decimal);
    }
}
