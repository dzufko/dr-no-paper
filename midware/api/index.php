<?php


function api($method, $url, $data = "", $complete = null) {
    $ch = curl_init();

    // Set HTTP method
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($ch, CURLOPT_URL, $url);

    // If data is provided, attach it
    if (!empty($data)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    }

    // Return the response instead of outputting it
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Close the connection
    curl_close($ch);

    // Call the completion callback if provided
    if (is_callable($complete)) {
        call_user_func($complete, $response, $httpCode);
    }

    return $response;
}



?>