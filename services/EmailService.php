<?php
// services/EmailService.php

class EmailService {
    // ⚠️ IMPORTANTE: Regenera tu API Key en Brevo, la que subiste ya no es segura.
    private $apiKey;
    private $senderName = 'Soporte SIGEP';
    private $senderEmail = 'estadodeguerrerof@gmail.com'; 

    public function sendEmail($toEmail, $toName, $subject, $htmlContent) {
        $url = 'https://api.brevo.com/v3/smtp/email';

        $data = [
            'sender' => ['name' => $this->senderName, 'email' => $this->senderEmail],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => $subject,
            'htmlContent' => $htmlContent
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'accept: application/json',
            'api-key: ' . $this->apiKey,
            'content-type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // 👇 ESTAS LÍNEAS SON VITALES EN LOCALHOST
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            error_log('Error cURL Brevo: ' . curl_error($ch));
            return false;
        }
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Log para depurar si falla
        if ($httpCode !== 201) {
            error_log("Error API Brevo ($httpCode): " . $response);
        }

        return ($httpCode === 201);
    }
    public function __construct() {
    $this->apiKey = $_ENV['SENDINBLUE_API_KEY'] ?? getenv('SENDINBLUE_API_KEY');
}
}
?>