<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

var_dump($argv);

$mailer = new Fw_Fe_Svc_Mailer();

$mailer->setAddress([['email' => 'gerson@hostper.com', 'alias' => 'Gerson']]);
$mailer->setSubject('Mensaje de prueba');
$mailer->setBodyHtml('Contenido del mensaje de prueba');

$mailer->sendMail();

echo $mailer->getDebug();

exit();