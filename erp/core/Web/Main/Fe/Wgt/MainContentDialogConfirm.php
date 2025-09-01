<?php

class Main_Fe_Wgt_MainContentDialogConfirm
{
	public function render()
	{
		//var_dump($_POST['data']);
		$volt = new Volt();

      $volt->titulo = $_POST['titulo'];
      $volt->mensaje = $_POST['mensaje'];

      $volt->test_the_if = true;

      echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_main_content_dialog_confirm.tpl');

	}
}