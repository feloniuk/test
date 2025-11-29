<?php

namespace Modules\Addons\Entities;

class Envato
{
    /**
     * isValidPurchaseCode
     *
     * @param string $coolorcapurchasecode
     * @param string $domainName
     * @param string $domainIp
     * @return bool
     */
    public static function isValidPurchaseCode(string $coolorcapurchasecode, $domainName = null, $domainIp = null): bool
    {
        //Added curl extension check during installation
        if (!extension_loaded('curl')) {
            throw new \Exception('cURL extension seems not to be installed');
        }

        $data = array(
            'domain_name'        => is_null($domainName) ? request()->getHost() : $domainName,
            'domain_ip'          => is_null($domainIp) ? request()->ip() : $domainIp,
            'coolorcapurchasecode' => $coolorcapurchasecode,
        );

        $url = "https://coolorca.org/";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_POSTREDIR, 3);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $output = curl_exec($ch);

        if ($output == 1) {
            return true;
        }
        return false;
    }
}
