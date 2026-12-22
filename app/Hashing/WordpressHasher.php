<?php

namespace App\Hashing;

use Illuminate\Contracts\Hashing\Hasher;

class WordpressHasher implements Hasher
{
    private $itoa64 = './0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    private $iteration_count_log2 = 8;

    public function info($hashedValue)
    {
        return [
            'algo' => 'wordpress',
            'algoName' => 'WordPress PHPass',
            'options' => [],
        ];
    }

    public function make($value, array $options = [])
    {
        $random = $this->getRandomBytes(6);
        $salt = $this->gensaltPrivate($random);
        $hash = $this->cryptPrivate($value, $salt);
        
        if (strlen($hash) === 34) {
            return $hash;
        }

        return bcrypt($value);
    }

    public function check($value, $hashedValue, array $options = [])
    {
        if (empty($hashedValue)) {
            return false;
        }

        // If bcrypt hash
        if (str_starts_with($hashedValue, '$2y$') || str_starts_with($hashedValue, '$2a$')) {
            return password_verify($value, $hashedValue);
        }

        // Check if WP phpass hash ($P$ or $H$)
        if (str_starts_with($hashedValue, '$P$') || str_starts_with($hashedValue, '$H$')) {
            $hash = $this->cryptPrivate($value, $hashedValue);
            return hash_equals($hashedValue, $hash);
        }

        // Check legacy MD5 hash (some old systems use simple MD5)
        if (strlen($hashedValue) === 32) {
            return hash_equals($hashedValue, md5($value));
        }

        return false;
    }

    public function needsRehash($hashedValue, array $options = [])
    {
        return false;
    }

    private function getRandomBytes($count)
    {
        try {
            return random_bytes($count);
        } catch (\Exception $e) {
            // fallback
            $output = '';
            for ($i = 0; $i < $count; $i++) {
                $output .= chr(rand(0, 255));
            }
            return $output;
        }
    }

    private function encode64($input, $count)
    {
        $output = '';
        $i = 0;
        do {
            $value = ord($input[$i++]);
            $output .= $this->itoa64[$value & 0x3f];
            if ($i < $count) {
                $value |= ord($input[$i]) << 8;
            }
            $output .= $this->itoa64[($value >> 6) & 0x3f];
            if ($i++ >= $count) {
                break;
            }
            if ($i < $count) {
                $value |= ord($input[$i]) << 16;
            }
            $output .= $this->itoa64[($value >> 12) & 0x3f];
            if ($i++ >= $count) {
                break;
            }
            $output .= $this->itoa64[($value >> 18) & 0x3f];
        } while ($i < $count);

        return $output;
    }

    private function gensaltPrivate($input)
    {
        $output = '$P$';
        $output .= $this->itoa64[min($this->iteration_count_log2 + 5, 30)];
        $output .= $this->encode64($input, 6);

        return $output;
    }

    private function cryptPrivate($password, $setting)
    {
        $output = '*0';
        if (substr($setting, 0, 2) === $output) {
            $output = '*1';
        }

        $id = substr($setting, 0, 3);
        if ($id !== '$P$' && $id !== '$H$') {
            return $output;
        }

        $count_log2 = strpos($this->itoa64, $setting[3]);
        if ($count_log2 < 7 || $count_log2 > 30) {
            return $output;
        }

        $count = 1 << $count_log2;
        $salt = substr($setting, 4, 8);
        if (strlen($salt) !== 8) {
            return $output;
        }

        $hash = md5($salt . $password, true);
        do {
            $hash = md5($hash . $password, true);
        } while (--$count);

        $output = substr($setting, 0, 12);
        $output .= $this->encode64($hash, 16);

        return $output;
    }
}
