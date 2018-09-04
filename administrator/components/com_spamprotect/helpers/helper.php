<?php

class JSpamProtectHelper
{
    public function getActions()
    {

    }

    /**
     * Reads a Remote HTTP file using Curl or fopen
     * Retruns a string containg the URL content
     * or false if an error occured
     *
     * @static
     *
     * @param string $uri the url that needs to be read
     * @param int $timeout timeout for the connect operation
     *
     * @return mixed returns the string read or false if failed
     */
    public static function remote_read_url($uri, $timeout = 30)
    {

        if (function_exists('curl_init')) {
            $handle = curl_init();

            curl_setopt($handle, CURLOPT_URL, $uri);
            curl_setopt($handle, CURLOPT_MAXREDIRS, 5);
            curl_setopt($handle, CURLOPT_AUTOREFERER, 1);
            @curl_setopt($handle, CURLOPT_FOLLOWLOCATION, 1); //not in safe mode
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($handle, CURLOPT_TIMEOUT, $timeout);

            $buffer = @curl_exec($handle);

            curl_close($handle);
            return $buffer;
        }
        else if (ini_get('allow_url_fopen')) {
            $fp = @fopen($uri, 'r');
            if (!$fp) return false;
            stream_set_timeout($fp, $timeout);
            $linea = '';
            while ($remote_read = fread($fp, 4096)) $linea .= $remote_read;
            $info = stream_get_meta_data($fp);
            fclose($fp);
            if ($info['timed_out']) return false;
            return $linea;
        }
        else {
            return false;
        }
    }
}
