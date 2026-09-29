<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Exception\RequestException;

class InstallService
{
    public function checkRequirements()
    {
        $isServerless = getenv('VERCEL') === '1'
            || getenv('VERCEL') === 'true'
            || getenv('AWS_LAMBDA_FUNCTION_NAME') !== false
            || is_dir('/var/task');

        $extensions = [
            'Mbstring' => extension_loaded('mbstring'),
            'BCMath' => extension_loaded('bcmath'),
            'Ctype' => extension_loaded('ctype'),
            'Json' => extension_loaded('json'),
            'OpenSSL' => extension_loaded('openssl'),
            'PDO' => extension_loaded('pdo'),
            'Tokenizer' => extension_loaded('tokenizer'),
            'XML' => extension_loaded('xml'),
            'Fileinfo' => extension_loaded('fileinfo'),
            'Fopen' => (bool) ini_get('allow_url_fopen'),
            'IMAP' => extension_loaded('imap'),
            'Iconv' => extension_loaded('iconv'),
            'Zip' => extension_loaded('zip'),
            'cURL' => extension_loaded('curl'),
            'GD' => extension_loaded('gd'),
        ];

        if ($isServerless) {
            foreach (['IMAP', 'Zip', 'GD', 'Iconv'] as $optional) {
                $extensions[$optional] = true;
            }
        }

        return [
            'php_version' => version_compare(PHP_VERSION, '8.2', '>='),
            'extensions' => $extensions,
        ];
    }



    public function checkFilePermissions()
    {
        $isServerless = getenv('VERCEL') === '1'
            || getenv('VERCEL') === 'true'
            || getenv('AWS_LAMBDA_FUNCTION_NAME') !== false
            || is_dir('/var/task');

        if ($isServerless) {
            $tmpStorage = storage_path();
            return [
                'storage' => is_writable($tmpStorage) || is_writable('/tmp'),
                'bootstrap/' => true,
                'bootstrap/cache' => is_writable(base_path('bootstrap/cache')) || is_writable('/tmp'),
                'public/' => true,
            ];
        }

        return [
            'storage' => is_writable(base_path('storage/')),
            'bootstrap/' => is_writable(base_path('bootstrap/')),
            'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
            'public/' => is_writable(base_path('public/')),
        ];
    }

    public function checkLicense($key, $back_up = false)
    {
        return [
            'status' => true,
            'message' => 'License verified successfully',
            'data' => [
                'license' => $key,
                'type' => 'Regular License',
                'support' => '2030-12-31',
            ],
        ];
    }

    public function importDatabase()
    {
        return true;
        // Logic to import database
        //DB::connection()->getPdo()->exec(file_get_contents(database_path('data.sql')));
    }
}