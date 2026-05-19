<?php
require_once 'app_config.php';

$client_id = GOOGLE_CLIENT_ID;
$redirect_uri = "https://koo.codex-biz.com/prt_system/callback.php"; 
$scope = "https://www.googleapis.com/auth/fitness.activity.read";

$params = [
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => $scope,
    'access_type' => 'offline', 
    'prompt' => 'consent'       
];

$auth_url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query($params);
header("Location: $auth_url");
exit;
?>