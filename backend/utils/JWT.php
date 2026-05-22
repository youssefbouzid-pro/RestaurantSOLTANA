<?php
class JWT {
    private $secret_key = "sultana_secret_2026";
    
    public function generateToken($user_id, $email, $role) {
        $payload = [
            'iat' => time(),
            'exp' => time() + 86400,
            'data' => ['user_id' => $user_id, 'email' => $email, 'role' => $role]
        ];
        return $this->encode($payload);
    }
    
    private function encode($payload) {
        $header = $this->base64Url(json_encode(['alg'=>'HS256','typ'=>'JWT']));
        $body = $this->base64Url(json_encode($payload));
        $sig = hash_hmac('sha256', "$header.$body", $this->secret_key, true);
        return "$header.$body." . $this->base64Url($sig);
    }
    
    public function decodeToken($jwt) {
        $tks = explode('.', $jwt);
        if (count($tks) != 3) return false;
        list($head, $body, $sig) = $tks;
        $expected = hash_hmac('sha256', "$head.$body", $this->secret_key, true);
        if ($this->base64UrlDecode($sig) !== $expected) return false;
        $payload = json_decode($this->base64UrlDecode($body), true);
        if (!$payload || $payload['exp'] < time()) return false;
        return $payload['data'];
    }
    
    private function base64Url($data) { return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); }
    private function base64UrlDecode($data) { return base64_decode(strtr($data, '-_', '+/')); }
}
?>