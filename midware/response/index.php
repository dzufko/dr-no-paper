<?php


/*
 * HTTP Status Codes
 *
 * 2xx Success Codes
 * ---------------
 * 200 OK - Standard response for a successful HTTP request.
 * 201 Created - The request has been fulfilled and resulted in the creation of a new resource.
 * 202 Accepted - The request has been accepted for processing, but the processing has not been completed.
 * 204 No Content - The request was successful, but there is no content to return (often used with DELETE).
 * 205 Reset Content - The request was successful, but the client should reset the document view.
 * 206 Partial Content - The server is delivering only part of the resource due to a range header sent by the client.
 *
 * 3xx Redirection Codes
 * --------------------
 * 300 Multiple Choices - The request has more than one possible response.
 * 301 Moved Permanently - The resource has been permanently moved to a new location.
 * 302 Found - The resource is temporarily available at a different URL (common for redirects).
 * 303 See Other - The response to the request can be found under a different URI using a GET method.
 * 304 Not Modified - The resource has not been modified since the last request (used for caching).
 * 305 Use Proxy - The requested resource must be accessed through a proxy.
 * 307 Temporary Redirect - The resource has temporarily moved to a different location, but the method and body should remain the same.
 * 308 Permanent Redirect - The resource has permanently moved, and the client should use the new URL in future requests.
 *
 * 4xx Client Error Codes
 * ---------------------
 * 400 Bad Request - The request could not be understood or was missing required parameters (e.g., invalid JSON).
 * 401 Unauthorized - Authentication is required, or the authentication credentials are invalid.
 * 402 Payment Required - Reserved for future use, could be used for a payment gateway.
 * 403 Forbidden - The server understands the request but refuses to authorize it (e.g., no permission).
 * 404 Not Found - The requested resource could not be found.
 * 405 Method Not Allowed - The HTTP method used is not allowed for the resource (e.g., using POST when only GET is allowed).
 * 406 Not Acceptable - The resource is capable of generating content that is not acceptable according to the `Accept` header.
 * 407 Proxy Authentication Required - Proxy authentication is required.
 * 408 Request Timeout - The server timed out waiting for the request.
 * 409 Conflict - The request could not be processed because of a conflict (e.g., trying to create a duplicate resource).
 * 410 Gone - The resource is no longer available and will not be available again (permanently deleted).
 * 411 Length Required - The server requires a `Content-Length` header for the request.
 * 412 Precondition Failed - One or more conditions in the request header fields were evaluated and failed.
 * 413 Payload Too Large - The request is larger than the server is willing or able to process.
 * 414 URI Too Long - The URI provided is too long for the server to process.
 * 415 Unsupported Media Type - The media type of the request is not supported by the server.
 * 416 Range Not Satisfiable - The client’s requested range is invalid for the resource.
 * 417 Expectation Failed - The server cannot meet the expectations set by the `Expect` request header.
 * 418 I'm a Teapot - A humorous status code from the Hyper Text Coffee Pot Control Protocol (HTCPCP/1.0).
 * 421 Misdirected Request - The request was directed to a server that is not able to produce a response.
 * 422 Unprocessable Entity - The request was well-formed, but the server was unable to process it (e.g., semantic errors).
 * 423 Locked - The resource that is being accessed is locked.
 * 424 Failed Dependency - The request failed because it depended on another request and that request failed.
 * 425 Too Early - The server is unwilling to risk processing a request that might be replayed.
 * 426 Upgrade Required - The client should switch to a different protocol (e.g., HTTP/2).
 * 429 Too Many Requests - The user has sent too many requests in a given amount of time (rate limiting).
 * 431 Request Header Fields Too Large - The server is refusing to process a request because its header fields are too large.
 * 451 Unavailable For Legal Reasons - The resource is unavailable due to legal reasons (e.g., censorship).
 *
 * 5xx Server Error Codes
 * ----------------------
 * 500 Internal Server Error - A generic error when the server encounters an unexpected condition.
 * 501 Not Implemented - The server does not support the functionality required to fulfill the request.
 * 502 Bad Gateway - The server received an invalid response from an upstream server.
 * 503 Service Unavailable - The server is currently unable to handle the request (e.g., overloading or maintenance).
 * 504 Gateway Timeout - The server did not receive a timely response from an upstream server.
 * 505 HTTP Version Not Supported - The server does not support the HTTP protocol version used in the request.
 * 506 Variant Also Negotiates - The server has an internal configuration error preventing the request from being fulfilled.
 * 507 Insufficient Storage - The server is unable to store the representation needed to complete the request.
 * 508 Loop Detected - The server detected an infinite loop while processing a request.
 * 510 Not Extended - The policy for accessing the resource has not been extended.
 * 511 Network Authentication Required - The client needs to authenticate to gain network access.
 */

function Response($statusCode = 200,$message = "",$data = [],$meta = []){

    $response = [];
    $response["success"] = false;
    if($statusCode >= 200 && $statusCode <300){
        $isSuccess = true;
        $response["success"] = true;
        $response["data"] = $data;
        if(count($meta) > 0){
            $response["meta"] = $meta;
        }
    }
    $response["message"] = $message;

    header("Content-Type: application/json");
    header("x-powered-by: The GOD");
    http_response_code($statusCode);
    echo json_encode($response);
    
    

}

?>