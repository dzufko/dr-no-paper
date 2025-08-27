<?php

class JWT {
	private $privateKey = '';
	public $validDuration; // in seconds

	public function __construct($privateKey, $validDuration = 600) // 10 mins default
	{
		$this->privateKey = $privateKey;
		$this->validDuration = $validDuration;
	}

	public function create($data,$unlimited = false)
	{
		$header = ['alg' => 'HS256', 'typ' => 'JWT'];

		$issuedAt = time();
		$expirationTime = $issuedAt + $this->validDuration;

		// Add standard claims
		$payload = array_merge($data, [
			'iat' => $issuedAt,
			"exp" => $expirationTime + ($unlimited?666666:0)
		]);
		
		if(!$unlimited){
		    
		}

		$base64UrlHeader = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
		$base64UrlPayload = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');

		$signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->privateKey, true);
		$base64UrlSignature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

		return "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
	}

	public function validate($jwtString)
	{
		$parts = explode('.', $jwtString);
		if (count($parts) !== 3) {
			return null;
		}

		list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = $parts;

		$payloadJson = base64_decode(strtr($base64UrlPayload, '-_', '+/'));
		$payload = json_decode($payloadJson, true);

		if (!$payload || !isset($payload['exp'])) {
			return null;
		}

		// Check expiration
		if ($payload['exp'] < time()) {
			return null;
		}

		// Validate signature
		$signatureProvided = base64_decode(strtr($base64UrlSignature, '-_', '+/'));
		$expectedSignature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->privateKey, true);

		if (!hash_equals($expectedSignature, $signatureProvided)) {
			return null;
		}

		return $payload;
	}
	
	public function createFromSession(){
	    return $this->create($_SESSION["factoryflow"]["user"],true);
	}
}

?>