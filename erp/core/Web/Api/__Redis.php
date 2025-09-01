<?php

class Api_Redis
{
    const SERVER_SOCKET = '/tmp/redis.sock';

    public function getRedis()
    {
        $redis = new Redis();
        $redis->connect(self::SERVER_SOCKET);

        return $redis;
    }

    public function set($key, $value, $expire = 0)
    {
        $redis = new Redis();
        $redis->connect(self::SERVER_SOCKET);

        if ($expire > 0) {
            $redis->set($key, $value, ['ex' => $expire]);
        } else {

            $redis->set($key, $value);
        }
    }

    public function get($key)
    {
        $redis = new Redis();
        $redis->connect(self::SERVER_SOCKET);

        $value = $redis->get($key);

        return $value;
    }


    public function unlink($key)
    {
        $redis = new Redis();
        $redis->connect(self::SERVER_SOCKET);

        $redis->del($key);

        $redis->close();
    }

    public function getSerialized($key)
    {
        $dataSerialized = self::get($key);

        $arData = igbinary_unserialize($dataSerialized);

        if (boolval($arData)) {
            return $arData;
        }

        return false;
    }

    public function setSerialized($key, $data, $expire = 0)
    {
        self::set($key, igbinary_serialize($data), $expire);
    }
}
