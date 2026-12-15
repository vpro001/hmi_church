<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/paystack.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('counseling.php'), true, 303);
    exit;
}
$back = url('counseling.php');

if (!customer_check()) {
    $_SESSION['redirect_after_login'] = 'counseling.php';
    flash('danger', 'You must be signed in to book a counseling session.');
    redirect('login.php?redirect=' . urlencode('counseling.php'));
}

if (!csrf_valid()) {
    flash('danger', 'Your session expired. Please try again.');
    redirect_back($back, '#request');
}
if (too_fast_or_spam()) {
    flash('danger', 'That was a little too quick. Please wait a few seconds and try again.');
    redirect_back($back, '#request');
}

$user = customer_user();

$clientType = clean_line($_POST['client_type'] ?? 'Single', 20);
$fee = ($clientType === 'Couple') ? 30000 : 17500;

$data = [
    'name'    => clean_line($_POST['name'] ?? '', 100),
    'partner' => clean_line($_POST['partner'] ?? '', 100),
    'email'   => clean_line($_POST['email'] ?? '', 150),
    'phone'   => clean_line($_POST['phone'] ?? '', 30),
    'status'  => clean_line($_POST['status'] ?? '', 60),
    'topic'   => clean_line($_POST['topic'] ?? '', 60),
    'mode'    => clean_line($_POST['mode'] ?? '', 30),
    'message' => clean_text($_POST['message'] ?? '', 1500),
    'metadata' => [
        'client_type' => $clientType,
        'fee' => $fee,
        'mode' => $data['mode'],
        'topic' => $data['topic'],
        'status' => $data['status']
    ],
];

$errors = [];
if (mb_strlen($data['name']) < 2) $errors['name'] = 'Please enter your name.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if (!preg_match('/^[+\d][\d\s().-]{6,}$/', $data['phone'])) $errors['phone'] = 'Please enter a phone number we can reach you on.';
if (empty($_POST['consent'])) $errors['consent'] = 'Please tick the box so we can contact you.';

if ($errors) {
    flash('danger', 'Please check the highlighted fields and try again.', $data, $errors);
    redirect_back($back, '#request');
}

// Create an order for the counseling fee
$orderData = [
    'user_id' => $user['id'],
    'name' => $data['name'],
    'email' => $data['email'],
    'phone' => $data['phone'],
    'address' => $user['address'] ?? '',
    'subtotal' => $fee,
    'total' => $fee,
    'notes' => json_encode($data),
    'items' => [
        [
            'title' => 'Counseling Session (' . $clientType . ')',
            'slug' => 'counseling-' . strtolower($clientType),
            'price' => $fee,
            'qty' => 1,
            'subtotal' => $fee
        ]
    ]
];

$order = create_order($orderData);
if (!$order) {
    flash('danger', 'Could not initiate counseling order. Please try again.');
    redirect_back($back, '#request');
}

// Initialize Payment
$callbackUrl = url('actions/paystack_callback.php');
$init = paystack_initialize_transaction([
    'id' => $order['id'],
    'order_ref' => $order['ref'],
    'user_id' => $user['id'],
    'customer_name' => $data['name'],
    'customer_email' => $data['email'],
    'customer_phone' => $data['phone'],
    'total' => $fee
], $callbackUrl);

if (!$init['status']) {
    flash('danger', 'Payment error: ' . $init['message']);
    redirect_back($back, '#request');
}

Database::execute("UPDATE orders SET payment_reference = ? WHERE id = ?", [$init['reference'], $order['id']]);

header('Location: ' . $init['authorization_url'], true, 303);
exit;
