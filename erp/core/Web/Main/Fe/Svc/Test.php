<?php

  //use BigFish\PDF417\PDF417;
 	//use BigFish\PDF417\Renderers\ImageRenderer;
  //use BigFish\PDF417\Renderers\SvgRenderer;	

	/*use Endroid\QrCode\ErrorCorrectionLevel;
	use Endroid\QrCode\LabelAlignment;
	use Endroid\QrCode\QrCode;
	use Endroid\QrCode\Response\QrCodeResponse;*/

class Main_Fe_Svc_Test
{  

  public function doIt()
  {
  	/*$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

		$rsPersonaLocalidad = $tblPersonaLocalidad->getPersonaLocalidad(160);

		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

		$rsPersonas = $tblUsuarioModulo->getUsuariosPersonaModuloLocalidad(25, $rsPersonaLocalidad['prl_loc_id']);

		var_dump($rsPersonas);*/

		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

		$rsPersonas = $tblUsuarioModulo->getUsuarioPersonaTipoModulo(25, 3); //MOD_SUB_LISTADO_PERMISOS : 25

		var_dump($rsPersonas);

		exit();

  	$response =['tipo' => 2000,
								'accion' => 2001,
								'usuario' => $_SESSION['app']['usu_id']];
						
		$ntf = new Fw_Ds_Notificacion();

		$ntf->enviarNotificacion($response);

		exit();

  	//var_dump($_SESSION);
  	$tblLocalidad = new Main_Ds_Localidad();

  	echo $tblLocalidad->getLocalidadSesion();

  	exit();

  	$dnis = [];
		
		
		foreach ($dnis as $dni)
		{
			echo $dni . "\n";
		}


  	exit();
  	$sql = new Fw_Ds_Select();

  	$sql->select()
  			->from(['ta' => 'ws_persona_ws_tarjeta_asistencia'])
  			->where('pta_taa_codigo is not NULL', [], TRUE);

  	$sql->prepare();

  	$rs = $sql->fetchAll();

  	$tblPersona = new Personas_Ds_Persona();
  	

  	foreach ($rs as $item)
  	{
  		//$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_doi_numero = ?', 'bind' => [$item['pta_prs_doi_numero']]]);

  		$sql->select()
  				->from(['ps' => 'ws_persona'])
  				->where('prs_doi_numero = ?', $item['pta_prs_doi_numero']);

  		$sql->prepare();

  		$rsPersona = $sql->fetchRow();

  		echo $rsPersona['prs_nombre'] .' ' . $rsPersona['prs_apellido_paterno']. ' '. $rsPersona['prs_apellido_materno']. ' - ' . $rsPersona['prs_ingreso'] . '<br />';
  	}

  	exit();

  	// Create a basic QR code
		$qrCode = new QrCode('Life is too short to be generating QR codes');
		$qrCode->setSize(300);

		// Set advanced options
		$qrCode->setWriterByName('png');
		$qrCode->setMargin(10);
		$qrCode->setEncoding('UTF-8');
		$qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH);
		$qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
		$qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
		//$qrCode->setLabel('Scan the code', 16, __DIR__.'/../assets/fonts/noto_sans.otf', LabelAlignment::CENTER);
		//$qrCode->setLogoPath(__DIR__.'/../assets/images/symfony.png');
		//$qrCode->setLogoWidth(150);
		//$qrCode->setRoundBlockSize(true);
		$qrCode->setValidateResult(false);

		// Directly output the QR code
		header('Content-Type: '.$qrCode->getContentType());
		echo $qrCode->writeString();

		// Save it to a file
		$qrCode->writeFile(PUBLIC_DIR.DS.'facturacion'.DS.'qrcode.png');


  	exit();


  	$htmlContenido = Facturacion_Fe_Wgt_PdfDocumento::render(60);
  	echo ($htmlContenido); exit();
  	$pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
			// set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor('gerson');
			$pdf->SetTitle('gerson');
			$pdf->SetSubject('Comprobante de Retención N°: '.$rsPedido['cre_serie_codigo']);
			$pdf->SetKeywords($rsEmpresa['emp_empresa'].'. Comprobante de Retención N°: '. $rsRetencion['cre_serie_codigo']);
        
			// set header and footer fonts
				
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
				
			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// set margins
			//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetMargins('10', '10', '10');
			$pdf->SetHeaderMargin('10');
			$pdf->SetFooterMargin('10');

			// set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, '10');

			// set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			// set some language-dependent strings (optional)
			if (@file_exists(dirname(__FILE__).'/lang/spa.php'))
			{
			  require_once(dirname(__FILE__).'/lang/spa.php');
			  $pdf->setLanguageArray($l);
			}

			// set font
			//$pdf->SetFont('helvetica', 'B', 20);				
			$pdf->SetFont('helvetica', '', 8, '', 'default', false);
						
			// add a page
			$pdf->AddPage('P', 'A4');

			$html = <<<EOD
			$htmlContenido
EOD;
				
			// force print dialog
			//$js = 'print(true);';

			// set javascript
			//$pdf->IncludeJS($js);

			$pdf->writeHTML($html, true, false, false, false, '');

			// -----------------------------------------------------------------------------
			ob_end_clean();

			$fileOutput = 'pdf_test_fe';
			//Close and output PDF document
			//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
			$pdf->Output(DATA_DIR.DS.'facturacion'.DS.$fileOutput.'.pdf', 'F');

  	exit();

  	$fecha = DateTime::createFromFormat('d/m/Y', '18/01/2018');

  	$nroDia = $fecha->format('w');


  	echo $nroDia - 1;

  	echo '<br />';

  	$fecha->sub(new DateInterval('P' . ($nroDia - 1) . 'D'));

  	echo $fecha->format('d/m/Y');

  	echo '<br />';

  	$fecha->add(new DateInterval('P6D'));

  	echo $fecha->format('d/m/Y');

  	exit();


    $fecha = validarFecha('7/1/16', 'm/d/y');

    var_dump($fecha);

    exit();



    $tblPersona = new Personas_Ds_Persona();

    $rsPersonas = $tblPersona->getAll(['prs_invisible' => 0]);

    foreach($rsPersonas as $item)
    {
      if($item['prs_codigo_unico'] == '')
      {
        $codigoUnico = $tblPersona->generarCodigoUnicoPersona();

        $tblPersona->update(['prs_codigo_unico' => $codigoUnico], ['conditions' => 'prs_id = ?', 'bind' => [$item['prs_id']]]);
      }
    }

    exit();


    $tblEmpresa = new Empresas_Ds_Empresa();

    $idEmpresa = 20;
    $codigoArticulo = "26072802000006";

    $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $idEmpresa]);

    if($rsEmpresa !== FALSE)
    {
      //$rsSqlArticulosFamilias = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'FAMILIA');
      //var_dump($rsSqlArticulosFamilias);
      $rsSqlArticulo = Fw_Ds_MsSqlPivot::getMainSelectWhere('_MAIN_SELECT_WHERE', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART', 'ACODIGO', $codigoArticulo);
      var_dump($rsSqlArticulo);
      //echo($rsSqlArticulo);
    }


    exit();

    //echo strtolower('KI1Y3K1FRFETTCDDWQCR'); exit();
    echo '<link rel="stylesheet" href="/fotocheck/css/fotocheck.css?'.bmgRandomString(4).'" />';

    $tblPersona = new Personas_Ds_Persona();

    echo $tblPersona->generarFotoCheckHtml(234);

    exit();


    $idPersonaPermiso = 18;

    /*exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailPermisosVacacionesViajeComisionAsistente.php ".$idPersonaPermiso." >/dev/null 2>&1 &");

    exit();*/

    $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

    $rsPermiso = $tblPersonaPermiso->getInformacionGeneralAdministrador($idPersonaPermiso);

    if($rsPermiso['pep_estado'] == 2)
        {
          $color = '#546e7a';
        }
        elseif($rsPermiso['pep_estado'] == 3)
        {
          $color = '#00bfa5';
        }
        else
        {
          $color = '#9575cd';
        }

        $volt = new Volt();
        $volt->test_the_if = true;
        $volt->rsPermiso = $rsPermiso;
        $volt->color = $color;
        $volt->titulo = 'Viaje por comision: ' . $rsPermiso['pep_estado_format'];
        $volt->para = $rsPersona['prs_nombres'];
        $volt->prologo = 'Te notificamos sobre la solicitud de un <strong>viaje por comisión: ' . $rsPermiso['pep_estado_format'] . '</strong>, generado en el <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuación te detallamos los datos de la solicitud.';
        $volt->link = BASE_WEB_ROOT . '/#asistencia/listado-permisos/accion-permiso/'.$idPersonaPermiso;

    //$htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_permisos_vacaciones_viaje_comision.tpl');
    $htmlMail = $volt->render(DOC_ROOT . DS . 'crud' . DS . 'tpl'.DS.'mail_contenido_permisos_vacaciones_viaje_comision_asistente.tpl');
    echo($htmlMail); exit();

    exit();

    //echo DOC_ROOT;
    
    //exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskEnviado.php 10 >/dev/null 2>&1 &");
    //echo('sudo -u php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskEnviado.php 10 2>&1");
    
    //exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskAsignado.php 11 2>&1", $output);

    //enviar correo al que se le asigno la incidencia
    exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMail.php 15 2>&1", $output);

    foreach ($output as $value)
    {
      echo $value . '<br />';
    }

    exit();

    //Fw_Fe_Svc_Ws::testLast();

    $mailer = new Fw_Fe_Svc_Mailer();

    $mailer->setAddress([['email' => 'gerson@hostper.com', 'alias' => 'Gerson']]);
    $mailer->setSubject('Mensaje de prueba');
    $mailer->setBodyHtml('Contenido del mensaje de prueba');

    $mailer->sendMail();

    echo $mailer->getDebug();

    exit();

    $mail = new PHPMailer;

    $mail->isSMTP();
    $mail->Host = "smtp.bizmail.yahoo.com";
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';

    $mail->SMTPAuth = true;
    $mail->Username = "notificaciones@pacificfreezing.com";
    $mail->Password = "26fMXuBJW";

    $mail->setFrom('notificaciones@pacificfreezing.com', 'notificaciones@pacificfreezing.com');
    
    $mail->addAddress('gerson@hostper.com', 'First Last');
    
    //$mail->addAddress('whoto@example.com', 'John Doe');
    
    $mail->Subject = 'PHPMailer SMTP test';

    $mail->msgHTML(Fw_Fe_Wgt_MailTemplateHelpdeskMain::render());
    $mail->AltBody = 'This is a plain-text message body';
    
    if (!$mail->send()) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    } else {
        echo "Message sent!";
    }


    exit();

    Fw_Fe_Wgt_MailTemplateHelpdeskMain::render();

    exit();

    /*
    $tblPersona = new Personas_Ds_Persona();

    $rsPersonas = $tblPersona->getAll(['prs_invisible' => 0]);

    foreach($rsPersonas as $item)
    {
      if($item['prs_codigo_unico'] == '')
      {
        $codigoUnico = $tblPersona->generarCodigoUnicoPersona();

        $tblPersona->update(['prs_codigo_unico' => $codigoUnico], ['conditions' => 'prs_id = ?', 'bind' => [$item['prs_id']]]);
      }
    }

    exit();*/

    //echo bmgEncrypt('qw3rt1@3rp');


    /*$cambio  = 3.423000;
    $monto = 37.01;
    $retencion = 0.03;

    echo 'retencion: ' . ($monto * $retencion);
    echo '<br>';
    echo 'retencion: ' . round(($monto * $retencion),2);
    echo '<br>';
    echo 'retencion cambio: ' . (($monto * $retencion) * $cambio);
		echo '<br>';
    echo 'retencion cambio: ' . round((($monto * $retencion) * $cambio),2);
		echo '<br>';
    echo 'monto cambio: '. ($monto * $cambio);
    echo '<br>';
    echo 'monto cambio: '. round(($monto * $cambio),2);
    echo '<br>';
    echo 'monto sin retencion: ' . ($monto - ($monto * $retencion));
    echo '<br>';
    echo 'monto sin retencion: ' . round(($monto - ($monto * $retencion)), 2);
    echo '<br>';
    echo 'monto cambio sin retencion: ' . (($monto - ($monto * $retencion)) * $cambio);
    echo '<br>';
    echo 'monto cambio sin retencion: ' . round((($monto - ($monto * $retencion)) * $cambio),2);
    echo '<br>';*/

    $nombre = 'GLORIA DE LOS MILAGROS';

    var_dump(bmgEliminarArticulos(strtolower($nombre)));


    exit();


    $imagine = new Imagine\Gd\Imagine();
    $palette = new Imagine\Image\Palette\RGB();
    $size = new Imagine\Image\Box(325, 204);

    $color = $palette->color('#FFF', 100);
    $image = $imagine->create($size, $color);

    $image->draw()->polygon(
      [
        new Imagine\Image\Point(113, 0),
        new Imagine\Image\Point(325, 0),
        new Imagine\Image\Point(325, 204),
        new Imagine\Image\Point(113, 204)
      ],
      $image->palette()->color('#f9f9f9'),
      true
    );

    $logo = $imagine->open(DATA_DIR.DS.'img'.DS.'empresa_logo'.DS.'31.png');

    $sizeLogo = $logo->getSize();

    $newLogoHeight = ceil((105 * $sizeLogo->getHeight())/$sizeLogo->getWidth());

    $logo->resize(new Imagine\Image\Box(105, $newLogoHeight), Imagine\Image\ImageInterface::FILTER_UNDEFINED);

    $image->paste($logo, new Imagine\Image\Point(3, (102 - ceil($newLogoHeight/2))));

    $image->draw()->text(
      "Apellidos", 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')), 
      new Imagine\Image\Point(200, 23)
      //new Imagine\Image\Point(219, 34)
    );

    $image->draw()->text(
      "Nombres", 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')), 
      new Imagine\Image\Point(201, 67)
      //new Imagine\Image\Point(219, 34)
    );

    $image->draw()->text(
      "DNI", 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')), 
      new Imagine\Image\Point(211, 108)
      //new Imagine\Image\Point(219, 34)
    );

    // caracter 10px
    $image->draw()->text(
      "VARGAS MACHUCA R.", 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 14, $image->palette()->color('#000')), 
      new Imagine\Image\Point(133, 38)
      //new Imagine\Image\Point(219, 34)
    );

    //caracter 8px
    $image->draw()->text(
      'MILAGROS DEL PILAR', 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 12, $image->palette()->color('#000')), 
      new Imagine\Image\Point(146, 82)
      //new Imagine\Image\Point(218, 34)
    );

    //caracter 7px
    $image->draw()->text(
      '42459824', 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 10, $image->palette()->color('#000')), 
      new Imagine\Image\Point(190, 122)
      //new Imagine\Image\Point(218, 34)
    );

    //caracter 11px
    $image->draw()->text(
      '4245982442459824', 
      new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'code_128'.DS.'code128.ttf', 30, $image->palette()->color('#000')), 
      new Imagine\Image\Point(130, 150)
      //new Imagine\Image\Point(218, 34)
    );

    //$image->draw()->text('Gerson',new Point(20, 20));



    $image->save(DATA_DIR.DS.'img'.DS.'fotocheck'.DS.'x3.png');


    exit();



    $imagine = new Imagine\Gd\Imagine();
    // or
    //$imagine = new Imagine\Imagick\Imagine();

    $image = $imagine->open(DATA_DIR.DS.'img'.DS.'fotocheck'.DS.'_base_20.png');

    $palette = new Imagine\Image\Palette\RGB();

    //cuando es mayor que 20 caracteres hay que formatear los textos

    //punto centro 218


    // caracter 10px
    $image->draw()->text(
        "VARGAS MACHUCA R.", 
        new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 14, $image->palette()->color('#000')), 
        new Imagine\Image\Point(133, 38)
        //new Imagine\Image\Point(219, 34)
    );

    //caracter 8px
    $image->draw()->text(
        'MILAGROS DEL PILAR', 
        new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 12, $image->palette()->color('#000')), 
        new Imagine\Image\Point(146, 82)
        //new Imagine\Image\Point(218, 34)
    );

    //caracter 6px
    $image->draw()->text(
        '42459824', 
        new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'pt_sans'.DS.'PT_Sans-Web-Regular.ttf', 10, $image->palette()->color('#000')), 
        new Imagine\Image\Point(194, 122)
        //new Imagine\Image\Point(218, 34)
    );

    //caracter 11px
    $image->draw()->text(
        '4245982442459824', 
        new Imagine\Gd\Font(DATA_DIR.DS.'fonts'.DS.'code_128'.DS.'code128.ttf', 30, $image->palette()->color('#000')), 
        new Imagine\Image\Point(130, 150)
        //new Imagine\Image\Point(218, 34)
    );

    //$image->draw()->text('Gerson',new Point(20, 20));



    $image->save(DATA_DIR.DS.'img'.DS.'fotocheck'.DS.'x1.png');


    /*header("Content-type: image/png");

    $imanee = new Imanee\Imanee(DATA_DIR.DS.'img'.DS.'fotocheck'.DS.'_base_20.png');
    echo $imanee->thumbnail(400, 400)->output();*/
    //var_dump($imanee);

    //header("Content-type: image/png");

    /*$im = imagecreatetruecolor(300, 100);
    $rojo = imagecolorallocate($im, 0xFF, 0x00, 0x00);
    $negro = imagecolorallocate($im, 0x00, 0x00, 0x00);

    // Hacer el fondo rojo
    imagefilledrectangle($im, 0, 0, 299, 99, $rojo);

    // Ruta a nuestro archivo de fuente ttf
    $archivo_fuente = DATA_DIR.DS.'fonts'.DS.'open_sans'.DS.'OpenSans-Regular.ttf';

    // Dibuja el texto 'PHP Manual' usando un tamaño de fuente de 13
    imagefttext($im, 13, 0, 105, 55, $negro, $archivo_fuente, 'PHP Manual');

    // Imprimir la imagen al navegador
    //header('Content-Type: image/png');

    imagepng($im, DATA_DIR.DS.'img'.DS.'fotocheck'.DS.'x1.png');
    imagedestroy($im);*/

  }
}