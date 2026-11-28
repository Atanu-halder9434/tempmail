<?php

namespace App\Services;

/**
 * Minimal mail.tm client.
 *
 * Used when MAIL_DRIVER=mailtm. It replaces the IMAP mailbox with the public
 * mail.tm API, so the site can receive mail without owning a mail server.
 * Every call is guarded so a network problem can never take the site down.
 */
class MailTmService
{
    protected $base;

    public function __construct()
    {
        $base = env('MAILTM_BASE_URL', 'https://api.mail.tm');
        $this->base = rtrim($base ?: 'https://api.mail.tm', '/');
    }

    protected function request($path, $method = 'GET', $token = null, $body = null)
    {
        $headers = "Accept: application/json\r\n";
        if ($token) {
            $headers .= "Authorization: Bearer " . $token . "\r\n";
        }
        if ($body !== null) {
            $headers .= "Content-Type: application/json\r\n";
        }

        $options = [
            'http' => [
                'method' => $method,
                'header' => $headers,
                'timeout' => 20,
                'ignore_errors' => true,
            ],
        ];
        if ($body !== null) {
            $options['http']['content'] = json_encode($body);
        }

        $raw = @file_get_contents($this->base . $path, false, stream_context_create($options));

        $status = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $line) {
                if (preg_match('#HTTP/\S+\s+(\d{3})#', $line, $m)) {
                    $status = (int) $m[1];
                }
            }
        }

        if ($raw === false || $raw === '') {
            return [$status, null];
        }

        return [$status, json_decode($raw, true)];
    }

    /** Raw (non-JSON) GET, used for message bodies. */
    protected function requestRaw($path, $token = null)
    {
        $headers = "Accept: */*\r\n";
        if ($token) {
            $headers .= "Authorization: Bearer " . $token . "\r\n";
        }

        $options = [
            'http' => [
                'method' => 'GET',
                'header' => $headers,
                'timeout' => 20,
                'ignore_errors' => true,
            ],
        ];

        $raw = @file_get_contents($this->base . $path, false, stream_context_create($options));

        return $raw === false ? '' : $raw;
    }

    /** First usable public domain, e.g. "mail.tm". */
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

        return $this->requestRaw($path, $token);
    }
}
