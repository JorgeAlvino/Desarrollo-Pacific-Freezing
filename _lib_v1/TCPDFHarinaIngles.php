<?php

//include_once(LIB_ROOT . DS . 'tcpdf' . DS . 'tcpdf.php');
include_once(__DIR__ . DIRECTORY_SEPARATOR . 'tcpdf' . DIRECTORY_SEPARATOR . 'tcpdf.php');

class TCPDFHarinaIngles extends TCPDF
{
    public $empresa;
    public $titulo;

    public function Header(){

        $this->SetY(5);

        $this->setFont($font_family='constantia',$font_variant='B',$font_size=18); // Fuente agregada manualmente
    	
    	$this->writeHTMLCell(134, 15, '', '', '<div style="letter-spacing: 5px;"><br> '. (($this->titulo) ? strtoupper($this->titulo) : '---- ----') .' MEAL CONTRACT</div>',0, 0, false, true, 'L', true);
    	
    	
    	$this->Cell(40, 25, '', 0, 1 ,'C', 0, 0);

        ($this->empresa == 19) ? $this->Image('img/empresas/new_maishi.png', 163, 5, 30, 25, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false) : '';
    	($this->empresa == 20) ? $this->Image('img/empresas/new_freezing.png', 163, 5, 30, 20, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false) : '';

    }
	
	public function Footer() {
        $this->SetY(-15);
        
        $this->setFont($font_family='cambria',$font_variant='',$font_size=8); // fuente agregada manualmente
        $this->SetTextColor(0, 0, 0);
        
        $this->Cell(190, 0, 'PAGE '. $this->getAliasNumPage(). ' OF '. $this->getAliasNbPages(), 0, 1, 'R');
        
        ($this->empresa == 19) ?  $this->SetTextColor(255, 0, 0) : '';
        ($this->empresa == 20) ?  $this->SetTextColor(26, 59, 112) : '';
        
        $this->writeHTMLCell(0, 10, '', '', 'AV. JAVIER PRADO ESTE NO. 4065 URB. SANTA CONSTANZA SANTIAGO DE SURCO, LIMA 15023, PERU <br> TEL : (51-1) 437-0614 / 437-0615 / 437-0616 FAX : (51-1) 358-8784',0, 0, false, true, 'C', true);
        
    }

}