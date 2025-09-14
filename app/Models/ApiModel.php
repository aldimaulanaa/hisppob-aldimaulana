<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\HTTP\CURLRequest;

class ApiModel extends Model
{
    protected $curl;

    public function __construct()
    {
        parent::__construct();
        $this->curl = \Config\Services::curlrequest();
    }

    public function callApi($url, $method = 'GET', $data = [], $headers = [])
    {
        try {
            $options = [
                'timeout' => 30,
                'headers' => array_merge([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ], $headers)
            ];

            if ($method !== 'GET' && !empty($data)) {
                $options['body'] = json_encode($data);
            }

            $response = $this->curl->request($method, $url, $options);
            
            return [
                'status' => $response->getStatusCode(),
                'data' => json_decode($response->getBody(), true)
            ];
        } catch (\Exception $e) {
            log_message('error', 'API Call Failed: ' . $e->getMessage());
            return [
                'status' => 500,
                'data' => ['message' => 'API call failed: ' . $e->getMessage()]
            ];
        }
    }

    public function callApiWithAuth($url, $method = 'GET', $data = [], $token = '')
    {
        $headers = [];
        if (!empty($token)) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        return $this->callApi($url, $method, $data, $headers);
    }
}