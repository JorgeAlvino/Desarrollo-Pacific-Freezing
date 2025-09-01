<?php

class Fw_Fe_Svc_Mailer
{
	/* private $host = 'smtp.gmail.com';
	private $port = 587;
	private $username = 'notificaciones.weberp@gmail.com';
	private $password = 'S1st3m4s2018$';
	private $smtpSecure = 'tls'; */

	private $host = 'smtp.bizmail.yahoo.com';
	private $port = 465;
	private $username = 'notificaciones@pacificfreezing.com';
	private $password = 'jvcyjjrxkgjomeeh'; //App password weberp
	private $smtpSecure = 'ssl';

	private $from = []; //['email' => 'alias']
	private $address = []; //[]['email' => 'alias']
	private $replyTo = []; //[]['email' => 'alias']
	private $cc = []; //[]['email' => 'alias']
	private $bcc = []; //[]['email' => 'alias']
	private $attachment = []; //[]['dir_achivo' => 'nombre_alt']
	private $subject = '';
	private $bodyHtml = '';

	private $sendValid = true;
	private $debug = '';

	public function setFrom($from = [])
	{
		$this->from = $from;
	}

	public function setAddress($address = [])
	{
		$this->address = $address;
	}

	public function setReplyTo($replyTo = [])
	{
		$this->replyTo = $replyTo;
	}

	public function setCc($cc = [])
	{
		$this->cc = $cc;
	}

	public function setBcc($bcc = [])
	{
		$this->bcc = $bcc;
	}

	public function setAttachment($attachment = [])
	{
		$this->attachment = $attachment;
	}

	public function setSubject($subject = '')
	{
		$this->subject = $subject;
	}

	public function setBodyHtml($bodyHtml = '')
	{
		$this->bodyHtml = $bodyHtml;
	}

	public function sendMail()
	{
		$mail = new PHPMailer;

		$mail->isSMTP();
		$mail->Host = $this->host;
		$mail->Port = $this->port;
		$mail->SMTPSecure = $this->smtpSecure;
		$mail->SMTPAuth = true;

		$mail->Username = $this->username;
		$mail->Password = $this->password;

		if (is_array($this->from) && count($this->from) > 0) {
			$mail->setFrom($this->from['email'], $this->from['alias']);
		} else {
			$mail->setFrom('notificaciones@pacificfreezing.com', 'Notificaciones ' . APP_TITLE_HEADER);
		}

		if (is_array($this->address) && count($this->address) > 0) {
			foreach ($this->address as $address) {
				$mail->addAddress($address['email'], $address['alias']);
			}
		} else {
			$this->sendValid = false;
			$this->debug .= 'Error: Address no definido.<br />';
		}

		//falta replyTo
		//falta cc
		//falta Bcc
		//falta attachment

		if ($this->subject != '') {
			$mail->Subject = $this->subject;
		} else {
			$this->sendValid = false;
			$this->debug .= 'Error: Subject no definido.<br />';
		}

		if ($this->bodyHtml != '') {
			$mail->msgHTML($this->bodyHtml);
		} else {
			$this->sendValid = false;
			$this->debug .= 'Error: Body no definido.<br />';
		}

		if ($this->sendValid) {
			if (!$mail->send()) {
				$this->debug .= "Mailer Error: " . $mail->ErrorInfo;
			}
		} else {
			$this->debug .= "xMailer Error: " . $mail->ErrorInfo;
		}
	}

	public function getDebug()
	{
		echo $this->debug;
	}
}
