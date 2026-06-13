<?php

/*
 +-----------------------------------------------------------------------+
 | This file is part of the Roundcube Webmail client                     |
 |                                                                       |
 | Copyright (C) 2011-2013, Kolab Systems AG                             |
 | Copyright (C) 2008-2013, The Roundcube Dev Team                       |
 |                                                                       |
 | Licensed under the GNU General Public License version 3 or            |
 | any later version with exceptions for skins & plugins.                |
 | See the README file for a full license statement.                     |
 |                                                                       |
 | PURPOSE:                                                              |
 |   Interface class for a spell-checking backend                        |
 +-----------------------------------------------------------------------+
 | Author: Thomas Bruederli <roundcube@gmail.com>                        |
 +-----------------------------------------------------------------------+
*/

/**
 * Interface class for a spell-checking backend
 *
 * @package    Framework
 * @subpackage Utils
 */
abstract class rcube_spellcheck_engine
{
    const MAX_SUGGESTIONS = 10;

    protected $lang;
    protected $error;
    protected $dictionary;
    protected $matches = array();
    protected $content;
    protected $separator = '/[\s\r\n\t\(\)\/\[\]{}<>\\"]+|[:;?!,\.](?=\W|$)/';

    /**
     * Default constructor
     */
    public function __construct($dict, $lang)
    {
        $this->dictionary = $dict;
        $this->lang = $lang;
    }

    /**
     * Return a list of languages supported by this backend
     *
     * @return array Indexed list of language codes
     */
    abstract function languages();

    /**
     * Set content and check spelling
     *
     * @param string $text    Text content for spellchecking
     *
     * @return bool True when no mispelling found, otherwise false
     */
    abstract function check($text);

    /**
     * Returns suggestions for the specified word
     *
     * @param string $word The word
     *
     * @return array Suggestions list
     */
    abstract function get_suggestions($word);

    /**
     * Returns misspelled words
     *
     * @param string $text The content for spellchecking. If empty content
     *                     used for check() method will be used.
     *
     * @return array List of misspelled words
     */
    function get_words($text = null)
    {
        if ($text) {
            $matches = $this->check($text);
        }
        else {
            $matches = $this->matches;
            $text    = $this->content;
        }

        $result = array();

        foreach ($matches as $m) {
            $result[] = mb_substr($text, $m[1], $m[2], RCUBE_CHARSET);
        }

        return $result;
    }

    /**
     * Returns error message
     *
     * @return string Error message
     */
    public function error()
    {
        return $this->error;
    }

    /**
     * Resolve spellcheck service URL from configuration or use provided defaults.
     *
     * @param string $default_host Default host (e.g. 'ssl://spell.roundcube.net')
     * @param int    $default_port Default port (e.g. 443)
     * @param string $default_path Default request path (e.g. '/tbproxy/spell?lang=')
     *
     * @return array With keys: host, port, path
     */
    protected function resolve_service_url($default_host, $default_port, $default_path)
    {
        $rcube = rcube::get_instance();
        $url   = $rcube->config->get('spellcheck_uri');

        if ($url) {
            $a_uri = parse_url($url);
            $ssl   = ($a_uri['scheme'] == 'https' || $a_uri['scheme'] == 'ssl');
            $port  = $a_uri['port'] ? $a_uri['port'] : ($ssl ? 443 : 80);
            $host  = ($ssl ? 'ssl://' : '') . $a_uri['host'];
            $path  = $a_uri['path'] . ($a_uri['query'] ? '?' . $a_uri['query'] : '') . $this->lang;
        }
        else {
            $host = $default_host;
            $port = $default_port;
            $path = $default_path;
        }

        return array('host' => $host, 'port' => $port, 'path' => $path);
    }

    /**
     * Send an HTTP POST request via a raw socket and return the response body.
     *
     * @param string $host     Host (e.g. 'ssl://example.com')
     * @param int    $port     Port number
     * @param string $path     Request path
     * @param string $postdata POST body
     * @param array  $headers  Additional HTTP headers (key => value)
     *
     * @return string|false Response body on success, false on error
     */
    protected function http_post($host, $port, $path, $postdata, $headers = array())
    {
        $response = '';
        $in_header = true;

        if ($fp = fsockopen($host, $port, $errno, $errstr, 30)) {
            $out = "POST $path HTTP/1.0\r\n";
            $out .= "Host: " . str_replace('ssl://', '', $host) . "\r\n";
            foreach ($headers as $hname => $hvalue) {
                $out .= $hname . ": " . $hvalue . "\r\n";
            }
            $out .= "Content-Length: " . strlen($postdata) . "\r\n";
            $out .= "Connection: Close\r\n\r\n";
            $out .= $postdata;
            fwrite($fp, $out);

            while (!feof($fp)) {
                $line = fgets($fp, 1024);
                if ($in_header) {
                    if (trim($line) == '') {
                        $in_header = false;
                    }
                    else if (preg_match('!^HTTP/1.\d (\d+)(.+)!', $line, $m)) {
                        if ($m[1] != '200') {
                            $this->error = 'HTTP ' . $m[1] . $m[2];
                        }
                    }
                }
                else {
                    $response .= $line;
                }
            }
            fclose($fp);
        }

        if (!$response && !$this->error) {
            $this->error = "Empty result from spelling engine";
        }

        return $response;
    }

}
