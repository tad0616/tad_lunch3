<?php

namespace XoopsModules\Tad_lunch3;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Class Tools
 */
class Tools
{

    // vita_get_url_content
    public static function get_lunch_content($url)
    {
        $timeout       = 10;
        $file_contents = '';

        if (function_exists('curl_init')) {
            $cookie_file = sys_get_temp_dir() . '/vita_cookie.txt';

            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => $timeout,
                CURLOPT_TIMEOUT        => $timeout,

                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,

                CURLOPT_USERAGENT      =>
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0 Safari/537.36',

                CURLOPT_HTTPHEADER     => [
                    'Accept: application/json,text/plain,*/*',
                    'Accept-Language: zh-TW,zh;q=0.9,en;q=0.8',
                    'Referer: https://fatraceschool.k12ea.gov.tw/',
                    'Connection: keep-alive',
                ],

                CURLOPT_ENCODING       => '',

                CURLOPT_COOKIEJAR      => $cookie_file,
                CURLOPT_COOKIEFILE     => $cookie_file,

                // 如果懷疑 IPv6 有問題可以取消註解
                // CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ]);

            $file_contents = curl_exec($ch);

            if (curl_errno($ch) || false === $file_contents) {
                error_log('cURL Error: ' . curl_error($ch));
                $file_contents = '';
            }

            // Cloudflare 擋掉
            if (
                '' !== $file_contents && (
                    false !== stripos($file_contents, 'Please enable cookies') ||
                    false !== stripos($file_contents, 'Sorry, you have been blocked')
                )
            ) {
                error_log('Cloudflare blocked: ' . $url);
                return '';
            }

            return $file_contents;
        }

        // fallback
        $context = stream_context_create([
            'http' => [
                'timeout' => $timeout,
                'header'  =>
                "User-Agent: Mozilla/5.0\r\n" .
                "Accept: application/json,text/plain,*/*\r\n" .
                "Accept-Language: zh-TW,zh;q=0.9,en;q=0.8\r\n" .
                "Referer: https://fatraceschool.k12ea.gov.tw/\r\n",
            ],
            'ssl'  => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);

        $raw           = file_get_contents($url, false, $context);
        $file_contents = (false === $raw) ? '' : $raw;

        if (
            '' !== $file_contents && (
                false !== stripos($file_contents, 'Please enable cookies') ||
                false !== stripos($file_contents, 'Sorry, you have been blocked')
            )
        ) {
            return '';
        }

        return $file_contents;
    }
}
