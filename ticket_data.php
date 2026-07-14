<?php
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . DIRECTORY_SEPARATOR . 'events_lib.php';

$event_id = $_GET['event_id'] ?? '';
$event = getEventOrDefault($event_id);
$event_id = $event['id'] ?? getDefaultEventId();

echo "window.TICKETJAM_EVENT_ID=" . json_encode($event_id, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";";
echo "window.TICKETJAM_TICKET=" . json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";";
?>
