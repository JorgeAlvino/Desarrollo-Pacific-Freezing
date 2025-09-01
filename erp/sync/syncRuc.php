#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

regCronLog('Inició', 'syncRucSunat');

@unlink('/opt/padron_sunat.zip');
@unlink('/opt/padron_reducido_ruc.txt');
@unlink('/opt/padron_ruc_utf8.txt');


exec("wget -O /opt/padron_sunat.zip http://www2.sunat.gob.pe/padron_reducido_ruc.zip");


exec("unzip /opt/padron_sunat.zip -d /opt/");

@unlink('/opt/padron_sunat.zip');

exec("iconv -f iso-8859-1 -t utf8 /opt/padron_reducido_ruc.txt > /opt/padron_ruc_utf8.txt");

@unlink('/opt/padron_reducido_ruc.txt');

exec("rm -rf /opt/test/*");

//exec("mv /opt/padron_ruc_utf8.txt /opt/test/");

exec("split -l 300000 /opt/padron_ruc_utf8.txt /opt/test/");

if ($handle = opendir('/opt/test')) {

  while (false !== ($entry = readdir($handle))) {

    if ($entry != "." && $entry != "..") {

      $files[]=$entry;
    }
  }

  closedir($handle);
}

$truncate = "truncate table ws_ruc";

$dbCDN->query($truncate);

$count=1;

foreach($files as $file)
{
  if($count==1)
  {
    $sql="LOAD DATA INFILE '/opt/test/".$file."' INTO TABLE cdndb.ws_ruc FIELDS TERMINATED BY '|' LINES TERMINATED BY '\n' IGNORE 1 LINES";

  	echo $file . "\n";

  }else{
    $sql="LOAD DATA INFILE '/opt/test/".$file."' INTO TABLE cdndb.ws_ruc FIELDS TERMINATED BY '|' LINES TERMINATED BY '\n' IGNORE 0 LINES";

    echo $file . "\n";
  }

  $dbCDN->query($sql);
  
  $count++;
}


@unlink('/opt/padron_sunat.zip');
@unlink('/opt/padron_reducido_ruc.txt');
@unlink('/opt/padron_ruc_utf8.txt');
exec("rm -rf /opt/test/*");

regCronLog('Finalizó', 'syncRucSunat');