<?php

namespace App\Services;

/**
 * Minimal mail.tm client.
 *
 * Used when MAIL_DRIVER=mailtm. It replaces the IMAP mailbox with the public
 * mail.tm API, so the site can receive mail without owning a mail server.
 * Every call is guarded so a network problem can never take the site down.
 *
 * cURL is used when the extension is present, otherwise the stream wrapper.
 */
class MailTmService
{
    protected $base;

    public function __construct()
    {
        $base = env('MAILTM_BASE_URL', 'https://api.mail.tm');
        $this->base = rtrim($base ?: 'https://api.mail.tm', '/');
    }

    /**
     * @return array [int $status, string|null $body]
     */
    protected function send($path, $method = 'GET', $token = null, $body = null, $json = true)
    {
        $url = $this->base . $path;

        $headers = [];
        if ($json) {
            $headers[] = 'Accept: application/json';
        }
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
        }

        $payload = $body === null ? null : json_encode($body);

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_FOLLOWLOCATION => true,
            ]);
            if ($payload !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            }
            $raw = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return [$status, $raw === false ? null : $raw];
        }

        $headerLine = implode("\r\n", $headers) . "\r\n";
        $options = [
            'http' => [
                'method' => $method,
                'header' => $headerLine,
                'timeout' => 20,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ];
        if ($payload !== null) {
            $options['http']['content'] = $payload;
        }

        $raw = @file_get_contents($url, false, stream_context_create($options));

        $status = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $line) {
                if (preg_match('#HTTP/\S+\s+(\d{3})#', $line, $m)) {
                    $status = (int) $m[1];
                }
            }
        }

        return [$status, $raw === false ? null : $raw];
    }

    protected function request($path, $method = 'GET', $token = null, $body = null)
    {
        list($status, $raw) = $this->send($path, $method, $token, $body, true);
        if ($raw === null || $raw === '') {
            return [$status, null];
        }

        return [$status, json_decode($raw, true)];
    }

    /** First usable public domain, e.g. "euploading.com". */
    public function pickDomain()
    {
        list($status, $data) = $this->request('/domains');
        if ($status !== 200 || !is_array($data)) {
            return null;
        }

        $list = isset($data['hydra:member']) ? $data['hydra:member'] : $data;
        $usable = [];
        foreach ($list as $item) {
            if (!empty($item['domain']) && (!isset($item['isActive']) || $item['isActive'])
                && (!isset($item['isPrivate']) || !$item['isPrivate'])) {
                $usable[] = $item['domain'];
            }
        }

        return count($usable) ? $usable[array_rand($usable)] : null;
    }

    public function randomLocal()
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $out = '';
        for ($i = 0; $i < 8; $i++) {
            $out .= $letters[random_int(0, 25)];
        }
        return $out . random_int(10, 99);
    }

    /**
     * Create a mailbox. Returns ['address' => .., 'password' => .., 'token' => ..]
     * or null when the provider is unreachable.
     */
    public function create()
    {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $domain = $this->pickDomain();
            if (!$domain) {
                return null;
            }

            $address = $this->randomLocal() . '@' . $domain;
            $password = bin2hex(random_bytes(12));

            list($status) = $this->request('/accounts', 'POST', null, [
                'address' => $address,
                'password' => $password,
            ]);

            if ($status !== 201 && $status !== 200) {
                continue;
            }

            $token = $this->login($address, $password);
            if (!$token) {
                continue;
            }

            return ['address' => $address, 'password' => $password, 'token' => $token];
        }

        return null;
    }

    public function login($address, $password)
    {
        list($status, $data) = $this->request('/token', 'POST', null, [
            'address' => $address,
            'password' => $password,
        ]);

        if (($status === 200 || $status === 201) && !empty($data['token'])) {
            return $data['token'];
        }

        return null;
    }

    public function listMessages($token)
    {
        list($status, $data) = $this->request('/messages?page=1', 'GET', $token);
        if ($status !== 200 || !is_array($data)) {
            return [];
        }

        $list = isset($data['hydra:member']) ? $data['hydra:member'] : $data;
        $out = [];
        foreach ($list as $item) {
            if (!is_array($item) || empty($item['id']) || !empty($item['isDeleted'])) {
                continue;
            }
            $out[] = $item;
        }

        return $out;
    }

    public function getMessage($token, $id)
    {
        list($status, $data) = $this->request('/messages/' . rawurlencode($id), 'GET', $token);
        if ($status !== 200 || !is_array($data)) {
            return null;
        }

        return $data;
    }

    /** mail.tm returns body parts as URLs; fetch them with the same token. */
    public function fetchBody($token, $url)
    {
        if (!$url || !is_string($url)) {
            return '';
        }
        if (strpos($url, 'http') !== 0) {
            return $url;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) {
            return '';
        }

        list($status, $raw) = $this->send($path, 'GET', $token, null, false);

        return $raw === null ? '' : $raw;
    }

    /** Diagnostic: lets the site report why no mail is arriving. */
    public function diagnose()
    {
        $out = ['base' => $this->base, 'curl' => function_exists('curl_init'), 'domains' => null, 'status' => null];
        list($status, $data) = $this->request('/domains');
        $out['status'] = $status;
        if (is_array($data)) {
            $list = isset($data['hydra:member']) ? $data['hydra:member'] : $data;
            $out['domains'] = array_values(array_filter(array_map(function ($d) {
                return isset($d['domain']) ? $d['domain'] : null;
            }, (array) $list)));
        }

        return $out;
    }
}
