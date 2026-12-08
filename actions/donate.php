<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('donate.php'), true, 303);
    exit;
}
$back = url('donate.php');

if (!csrf_valid()) {
    flash('danger', 'Your session expired. Please try again.');
    redirect_back($back, '#donate');
}
if (too_fast_or_spam()) {
    flash('danger', 'That was a little too quick. Please wait a few seconds and try again.');
    redirect_back($back, '#donate');
}

$data = [
    'name'    => clean_line($_POST['name'] ?? '', 100),
    'email'   => clean_line($_POST['email'] ?? '', 150),
    'phone'   => clean_line($_POST['phone'] ?? '', 30),
    'type'    => 'Donation',
    'subject' => clean_line($_POST['recipient'] ?? '', 120),
    'message' => clean_text($_POST['message'] ?? '', 2000),
    'metadata' => [
        'recipient' => clean_line($_POST['recipient'] ?? '', 120),
        'purpose'   => clean_line($_POST['purpose'] ?? '', 120),
        'amount'    => clean_line($_POST['amount'] ?? '', 60),
    ],
];

$errors = [];
if (mb_strlen($data['name']) < 2) $errors['name'] = 'Please enter your name.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if (empty($data['metadata']['recipient'])) $errors['recipient'] = 'Please choose who you are giving to.';
if (empty($data['metadata']['purpose'])) $errors['purpose'] = 'Please choose a purpose for your giving.';

if ($errors) {
    flash('danger', 'Please check the highlighted fields and try again.', $data, $errors);
    redirect_back($back, '#donate');
}

$_SESSION['last_submit'] = time();
$saved = save_submission('donation', $data);
send_notification(
    '[Donation] ' . $data['metadata']['recipient'] . ' — ' . $data['metadata']['purpose'],
    "Name: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\nRecipient: {$data['metadata']['recipient']}\nPurpose: {$data['metadata']['purpose']}\nAmount: {$data['metadata']['amount']}\n\n{$data['message']}",
    $data['email']
);

if ($saved) {
    flash('success', 'Thank you, ' . strtok($data['name'], ' ') . '. Your giving intent has been received; our office will acknowledge it shortly.');
} else {
    flash('danger', 'We could not save your submission just now. Please call ' . SITE['phones'][0] . ' instead.', $data);
}
redirect_back($back, '#donate');
