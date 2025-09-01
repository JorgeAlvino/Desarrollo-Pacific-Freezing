<?php

namespace App\Pool;

use EasySwoole\Pool\Config;
use EasySwoole\Pool\AbstractPool;
use EasySwoole\Mysqli\Config as Mysqlconfig;
use EasySwoole\Mysqli\Client as Mysqlclient;

class MysqlPool extends AbstractPool
{
    protected $mysqlConfig;

    /**
     * Override the constructor in order to pass in the redis configuration
     * RedisPool constructor.
     * @param Config      $conf
     * @param RedisConfig $redisConfig
     * @throws \EasySwoole\Pool\Exception\Exception
     */
    public function __construct(Config $conf, Mysqlconfig $mysqlConfig)
    {
        parent::__construct($conf);
        $this->mysqlConfig = $mysqlConfig;
    }

    protected function createObject()
    {
        //New redis based on the incoming redis configuration
        $redis = new Mysqlclient($this->mysqlConfig);
        return $redis;
    }
}
