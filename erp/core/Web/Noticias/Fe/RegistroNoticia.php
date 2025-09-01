<?php

class Noticias_Fe_RegistroNoticia
{
	public function render()
	{
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');
		}

		$volt= new Volt();
		$volt->test_the_if = true;

		sendJson ($volt->render(NOTICIAS_FE_DIR . DS . 'tpl' . DS . 'registro_noticia.tpl'));
	}
}