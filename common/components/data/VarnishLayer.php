<?php
namespace common\components\data;

use yii\base\Component;

/**
 * Varnish Cache Layer
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package common\components\data
 * @version 1.0
 */
class VarnishLayer extends Component
{
    public $request_types = array('single_del' => 'BAN', 'multiple_del' => 'BAN');
    public $host = "127.0.0.1";
    public $enable = true;
    public $pageSlug = array('trang');
    public $detailSlug = array('tin');

    /**
     * @param $url
     * @param $req_type
     * @return mixed
     */
    public function deleteCache ($url, $req_type) {
        $c = curl_init($url);
        curl_setopt($c, CURLOPT_CUSTOMREQUEST, $req_type);
        curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
        curl_exec($c);
        $http_status = curl_getinfo($c, CURLINFO_HTTP_CODE);
        curl_close($c);
        return $http_status;
    }

    /**
     * invalidate code belongs to Host
     *
     * @param $url
     * @param string $domain
     * @return mixed
     */
    public function invalidateCache($url, $domain = '') {
        $c = curl_init($url);
        curl_setopt($c, CURLOPT_CUSTOMREQUEST, 'BAN');
        curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
        if (!empty($domain))
            curl_setopt($c, CURLOPT_HTTPHEADER, ['Host: ' . trim($domain)]);
        curl_exec($c);
        $http_status = curl_getinfo($c, CURLINFO_HTTP_CODE);
        curl_close($c);
        return $http_status;
    }
}