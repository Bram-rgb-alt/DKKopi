<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;


class Midtrans extends BaseConfig
{
    public $serverKey = '';
    public $clientKey = '';
    public $isProduction = false;
    
    public function __construct()
    {
        $this->serverKey = getenv('midtrans.serverKey');
        $this->clientKey = getenv('midtrans.clientKey');
        $this->isProduction = filter_var(getenv('midtrans.isProduction'), FILTER_VALIDATE_BOOLEAN);
    }
}