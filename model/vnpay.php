<?php
class VNPAY {
    const VNP_URL = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
    const VNP_TMNCODE = '0WEYCOKD';
    const VNP_HASHSECRET = 'YGTCOMIMSLOEMMFTDURCSLWIXJJZVQVI';
    const VNP_VERSION = '2.1.0';

    public function layIp() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if ($ip === '::1' || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            return '127.0.0.1';
        }
        return $ip;
    }

    public function layReturnUrl() {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
        $protocol = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($script));
        if ($dir === '.' || $dir === '/' || $dir === '') {
            $dir = '/Đồ án shop bán nước hoa/public';
        } elseif (substr($dir, -7) !== '/public') {
            $dir = rtrim($dir, '/') . '/public';
        }
        return $protocol . '://' . $host . $dir . '/index.php?action=vnpay_return';
    }

    public function taoUrlthanhtoan($madonhang, $sotien, $mota = '') {
        $tz = new DateTimeZone('Asia/Ho_Chi_Minh');
        $now = new DateTime('now', $tz);
        $vnp_CreateDate = $now->format('YmdHis');
        $expire = clone $now;
        $expire->modify('+15 minutes');
        $vnp_ExpireDate = $expire->format('YmdHis');

        if ($mota === '') {
            $mota = 'Thanh toan don hang #' . $madonhang;
        }

        $vnp_Data = [
            'vnp_Version' => self::VNP_VERSION,
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => self::VNP_TMNCODE,
            'vnp_Locale' => 'vn',
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => (string)$madonhang,
            'vnp_OrderInfo' => $mota,
            'vnp_OrderType' => 'other',
            'vnp_Amount' => (int)round($sotien) * 100,
            'vnp_ReturnUrl' => $this->layReturnUrl(),
            'vnp_IpAddr' => $this->layIp(),
            'vnp_CreateDate' => $vnp_CreateDate,
            'vnp_ExpireDate' => $vnp_ExpireDate
        ];

        ksort($vnp_Data);
        $query = '';
        $i = 0;
        $hashdata = '';
        foreach ($vnp_Data as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnp_SecureHash = hash_hmac('sha512', $hashdata, self::VNP_HASHSECRET);
        return self::VNP_URL . '?' . $query . 'vnp_SecureHash=' . $vnp_SecureHash;
    }

    public function kiemTrachuky($duLieu) {
        if (!isset($duLieu['vnp_SecureHash'])) {
            return false;
        }
        $vnp_SecureHash = $duLieu['vnp_SecureHash'];

        $inputData = [];
        foreach ($duLieu as $key => $value) {
            if (substr($key, 0, 4) === 'vnp_' && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
                $inputData[$key] = $value;
            }
        }

        ksort($inputData);
        $i = 0;
        $hashData = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashData .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, self::VNP_HASHSECRET);
        return hash_equals($secureHash, $vnp_SecureHash);
    }
}

