<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'auth_persistence.php';

$event_id = isset($_GET['event_id']) ? trim($_GET['event_id']) : '';
$entry = isDeviceAuthenticated($event_id);

if ($entry) {
  $_SESSION['user_email'] = $entry['email'];
  $_SESSION['user_logged_in'] = true;
  $params = ['event_id' => $event_id];
  $redirect = 'ticketjam_payment.html?' . http_build_query($params);
  echo json_encode([
    'authenticated' => true,
    'email'         => $entry['email'],
    'redirect'      => $redirect
  ]);
} else {
  echo json_encode(['authenticated' => false]);
}
