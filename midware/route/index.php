<?php

function on($method, $address, $callback,$exit = 1) {
    // Get the current HTTP method and request URI
    $currentMethod = $_SERVER['REQUEST_METHOD'];
    $currentUri = $_SERVER['REQUEST_URI'];
    
    $address = $_SERVER["SCRIPT_NAME"].$address;

    // Check if the HTTP method matches
    if (strtoupper($method) !== $currentMethod) {
        return;
    }

    // Parse the dynamic route
    $addressParts = explode('/', trim($address, '/'));
    $uriParts = explode('/', trim(parse_url($currentUri, PHP_URL_PATH), '/'));

    if (count($addressParts) !== count($uriParts)) {
        return; // Skip if the route structure doesn't match
    }

    $pathParams = [];
    foreach ($addressParts as $index => $part) {
        if (preg_match('/^{(\w+)}$/', $part, $matches)) {
            // Dynamic parameter
            $pathParams[$matches[1]] = $uriParts[$index];
        } elseif ($part !== $uriParts[$index]) {
            return; // Skip if a static part doesn't match
        }
    }

    // Get the request body
    $rawData = file_get_contents('php://input');


    $data = json_decode($rawData, true);
    if(isset($_POST) && !isset($data)){
        $data = $_POST;
    }
    
    

    // Build the request object
    $request = [
        'path' => $pathParams,
        'data' => $data,
        'para' => $_GET ?? [],
        'header' => getallheaders() ?? [],
        'jwt' => ''
    ];
    
    
    if ( isset($_SESSION["factoryflow"]["jwt"]) ){
        $request["jwt"] = $_SESSION["factoryflow"]["jwt"];
    }else{
        $request["jwt"] = isset(getallheaders()['Authorization']) ? preg_match('/Bearer\s(\S+)/', getallheaders()['Authorization'], $matches) ? $matches[1] : null : null;
    }

    // Execute the callback
    $return = call_user_func($callback, $request);
    
    if($exit == 1)
    {
        exit(0);
    }
    return $return;
}

?>