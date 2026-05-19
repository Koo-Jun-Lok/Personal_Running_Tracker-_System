<?php
// checkout.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'db_connect.php';
require_once 'stripe-php/init.php';

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$user_id = intval($_SESSION['user_id'] ?? 0);
$event_id = intval($_GET['event_id'] ?? 0);

if ($user_id <= 0) {
    header("Location: login.php");
    exit();
}

if ($event_id <= 0) {
    die("Error: No event selected.");
}

$stmt = $conn->prepare("SELECT event_id, title, status FROM events WHERE event_id = ? AND status = 'active'");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Error: Event not found or not open for registration.");
}

$check = $conn->prepare("SELECT participation_id FROM participations WHERE user_id = ? AND event_id = ?");
$check->bind_param("ii", $user_id, $event_id);
$check->execute();
$already_joined = $check->get_result()->num_rows > 0;
$check->close();

if ($already_joined) {
    header("Location: runner/my_events.php?msg=" . urlencode("You have already joined this event."));
    exit();
}

try {
    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card', 'fpx'],
        'line_items' => [[
            'price_data' => [
                'currency' => STRIPE_CURRENCY,
                'product_data' => [
                    'name' => 'Event Registration Fee',
                    'description' => $event['title'],
                ],
                'unit_amount' => STRIPE_EVENT_FEE_AMOUNT,
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'client_reference_id' => (string)$user_id,
        'metadata' => [
            'user_id' => (string)$user_id,
            'event_id' => (string)$event_id,
        ],
        'success_url' => 'https://koo.codex-biz.com/prt_system/payment_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'https://koo.codex-biz.com/prt_system/runner/event_details.php?id=' . $event_id,
    ]);

    header("Location: " . $session->url);
    exit();
} catch (Exception $e) {
    echo "Stripe Error: " . htmlspecialchars($e->getMessage());
}
?>
