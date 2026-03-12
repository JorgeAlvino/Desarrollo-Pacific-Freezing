<?php

class MinMssql
{
    //	host 172.16.1.3
    //	user SOPORTE
    //	pass SOPORTE

    private $dsn = '';
    private $db = false;

    function __construct($config)
    {
        if (!is_array($config)) {
            throw new Exception('No hay datos de conexión para MSSQL');
        } else {
            //Producción
            $this->dsn = 'dblib:host=' . $config['server'] . ':' . $config['port'] . ';dbname=' . $config['dbname'] . ';charset=UTF-8';

            //Desarrollo
            //$this->dsn  = 'sqlsrv:server=' . $config['server'] . ';database=' . $config['dbname'] . ';';

            try {
                $this->db = new PDO($this->dsn, $config['username'], $config['password']);
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }
    }

    public function query($sql, $fechMode = PDO::FETCH_ASSOC)
    {
        $recordSet = array();

        if ($sql == '') {
            throw new Exception('No ha asignado una sentencia SQL');
        } else {
            if ($this->db) {
                $this->db->beginTransaction();

                foreach ($this->db->query($sql, $fechMode) as $row) {
                    $recordSet[] = $row;
                }

                $this->db->commit();
            }
        }

        return $recordSet;
    }

    public function execute($sql)
    {
        $count = 0;

        if ($sql == '') {
            throw new Exception('No ha asignado una sentencia SQL');
        } else {
            if ($this->db) {
                $count = $this->db->exec($sql);
            }
        }

        return $count;
    }
}
