<?php

class Main_Fe_Wgt_MainTest
{
	public function render()
	{
		//unset($_SESSION[FE_USER_SESSION]['_ip_local']);
		print_r($_SESSION);

		$volt = new Volt();
		$volt->test_the_if = true;

		//echo $volt->render(MAIN_FE_DIR.DS.'tpl'.DS.'main_test.tpl');
	}
}