<?php

class Main_Fe_Sandbox
{	
	public function render()
  {
    $x = get_client_ip_server();
    echo $x;
  }  
}