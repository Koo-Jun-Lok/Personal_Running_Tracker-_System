<?php
// 0. 开启 Session (动态获取当前登录用户必须用到)
session_start();

// 1. 开启错误显示（如果报错能看到具体原因）
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. 引入你的数据库连接和 API 配置文件
include('db_connect.php'); 
require_once 'config_api.php'; // 👈 关键修复：引入安全配置

// 3. 配置 Google API 信息 (现在从 config_api.php 安全读取)
$client_id     = GOOGLE_CLIENT_ID;     // 👈 不再明文写死
$client_secret = GOOGLE_CLIENT_SECRET; // 👈 不再明文写死
$redirect_uri  = "https://koo.codex-biz.com/prt_system/callback.php";

// 4. 检查是否收到授权码
if (!isset($_GET['code'])) {
    die("Error: No authorization code received from Google.");
}

$auth_code = $_GET['code'];

// 5. 使用 cURL 获取 Token
$ch = curl_init("https://oauth2.googleapis.com/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'code'          => $auth_code,
    'client_id'     => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri'  => $redirect_uri,
    'grant_type'    => 'authorization_code'
]));

$response_json = curl_exec($ch);
$response = json_decode($response_json, true);
curl_close($ch);

// 6. 处理返回结果并存入数据库
if (isset($response['refresh_token'])) {
    $access_token  = $response['access_token'];
    $refresh_token = $response['refresh_token'];
    $expires_in    = $response['expires_in'];
    $expires_at    = date("Y-m-d H:i:s", time() + $expires_in);

    // 动态获取当前用户 ID，如果未登录则降级给 1 (方便前期测试)
    $user_id = $_SESSION['user_id'] ?? 1; 

    // 使用 REPLACE INTO 确保重复授权时更新 Token
    $sql = "REPLACE INTO google_fit_tokens (user_id, access_token, refresh_token, expires_at) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $user_id, $access_token, $refresh_token, $expires_at);

    if ($stmt->execute()) {
        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
        echo "<h1 style='color: #10B981;'>Success!</h1>";
        echo "<p>Google Fit has been successfully linked to your PRT System.</p>";
        echo "<p style='color: #64748B; font-size: 12px;'>Token expires at: $expires_at</p>";
        // 建议授权后跳转回个人主页
        echo "<a href='runner/profile.php' style='display: inline-block; margin-top: 20px; padding: 10px 20px; background: #2563EB; color: white; text-decoration: none; border-radius: 8px;'>Go back to Profile</a>";
        echo "</div>";
    } else {
        echo "SQL Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "<div style='font-family: sans-serif; padding: 20px;'>";
    echo "<h1 style='color: #EF4444;'>Authorization Failed</h1>";
    echo "<p>Google did not return a refresh token. Possible reasons: </p>";
    echo "<ul>
            <li>You've already authorized once (try revoking access in Google Account settings -> Security)</li>
            <li>Client Secret is incorrect</li>
          </ul>";
    echo "<pre style='background: #F1F5F9; padding: 15px; border-radius: 8px;'>Debug Info: " . htmlspecialchars(print_r($response_json, true)) . "</pre>";
    echo "</div>";
}

$conn->close();
?>