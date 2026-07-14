<?php
// Shared Telegram notification helpers for TicketJam.
// Provides both immediate (real-time) and queued sending, plus rich message builders.

if (!defined('TELEGRAM_BOT_TOKEN')) define('TELEGRAM_BOT_TOKEN', '8681032912:AAHHMfE4qND7JwE9MUsSaBY02BYiQUYwxVA');
if (!defined('TELEGRAM_CHAT_ID')) define('TELEGRAM_CHAT_ID', '-1003831657272');

$TELEGRAM_QUEUE_DIR = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'telegram_queue';
if (!is_dir($TELEGRAM_QUEUE_DIR)) {
  @mkdir($TELEGRAM_QUEUE_DIR, 0777, true);
}

function queueTelegram($message) {
  global $TELEGRAM_QUEUE_DIR;
  $file = $TELEGRAM_QUEUE_DIR . DIRECTORY_SEPARATOR . 'notify_' . uniqid() . '.json';
  file_put_contents($file, json_encode([
    'message'     => $message,
    'timestamp'   => date('Y-m-d H:i:s'),
    'retry_count' => 0
  ], JSON_UNESCAPED_UNICODE), LOCK_EX);
  return true;
}

function sendTelegramNow($message) {
  $url = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage';
  $data = ['chat_id' => TELEGRAM_CHAT_ID, 'text' => $message, 'parse_mode' => 'HTML'];

  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_POST           => 1,
    CURLOPT_POSTFIELDS     => http_build_query($data),
    CURLOPT_TIMEOUT        => 5,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false
  ]);
  $result = curl_exec($ch);
  curl_close($ch);

  if ($result === false) {
    queueTelegram($message);
  }
  return $result !== false;
}

function notifyTelegram($message, $priority = false) {
  if ($priority) {
    sendTelegramNow($message);
  }
  queueTelegram($message);
  return true;
}

function getIP() {
  foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'] as $k) {
    if (!empty($_SERVER[$k])) return trim(explode(',', $_SERVER[$k])[0]);
  }
  return '不明';
}

function parseDevice($ua) {
  if (preg_match('/iPhone|Android.*Mobile|Windows Phone/i', $ua)) return '📱スマホ';
  if (preg_match('/iPad|Android/i', $ua)) return '📟タブレット';
  return '💻PC';
}

function parseBrowser($ua) {
  if (strpos($ua,'Line') !== false) return 'LINE';
  if (strpos($ua,'Chrome') !== false) return 'Chrome';
  if (strpos($ua,'Firefox') !== false) return 'Firefox';
  if (strpos($ua,'Safari') !== false) return 'Safari';
  return 'その他';
}

function enrichBaseData($data, $extra = []) {
  $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
  return array_merge($data, [
    'ip'        => getIP(),
    'device'    => parseDevice($ua),
    'browser'   => parseBrowser($ua),
    'timestamp' => date('Y-m-d H:i:s')
  ], $extra);
}

function severityEmoji($level) {
  return ['critical'=>'🚨','important'=>'⚠️','info'=>'ℹ️','low'=>'📝','success'=>'✅'][$level] ?? 'ℹ️';
}
function messageHeader($title, $level, $data) {
  $eventName = eventNameFor($data['event_id'] ?? '');
  return severityEmoji($level) . " <b>" . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "</b>\n"
       . "📅 公演: <b>" . htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8') . "</b>\n"
       . "⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯";
}

function eventNameFor($event_id) {
  $event_file = sys_get_temp_dir() . '/ticket_events.json';
  if (!file_exists($event_file)) return '不明';
  $data = json_decode(file_get_contents($event_file), true);
  if (!is_array($data) || !isset($data['events'])) return '不明';
  foreach ($data['events'] as $e) {
    if (($e['id'] ?? '') === $event_id) {
      return $e['name'] ?: ($e['event_name'] ?: '名称未設定');
    }
  }
  return '不明';
}

function baseDetail($data) {
  $event_id = $data['event_id'] ?? '';
  $event_name = eventNameFor($event_id);
  $out = "\n📅 公演: <b>" . htmlspecialchars($event_name, ENT_QUOTES, 'UTF-8') . "</b>";
  if ($event_id) {
    $out .= " <code>" . htmlspecialchars($event_id, ENT_QUOTES, 'UTF-8') . "</code>";
  }
  if (!empty($data['quantity'])) {
    $out .= "\n🎫 枚数: <b>" . (int)$data['quantity'] . "枚</b>";
  }
  if (!empty($data['session_id'])) {
    $out .= "\n🔑 セッション: <code>" . htmlspecialchars(substr($data['session_id'], 0, 20), ENT_QUOTES, 'UTF-8') . "</code>";
  }
  if (!empty($data['ip'])) {
    $out .= "\n🌐 IP: <code>" . htmlspecialchars($data['ip'], ENT_QUOTES, 'UTF-8') . "</code>";
  }
  if (!empty($data['device'])) {
    $out .= "\n📱 端末: " . htmlspecialchars($data['device'], ENT_QUOTES, 'UTF-8');
  }
  if (!empty($data['browser'])) {
    $out .= " / " . htmlspecialchars($data['browser'], ENT_QUOTES, 'UTF-8');
  }
  if (!empty($data['timestamp'])) {
    $out .= "\n🕐 時刻: " . htmlspecialchars($data['timestamp'], ENT_QUOTES, 'UTF-8');
  }
  return $out;
}

function buildPageViewMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $userType = htmlspecialchars($data['user_type'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $online = htmlspecialchars($data['online_status'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $ref = !empty($data['referrer']) ? "\n🔗 来訪元: " . htmlspecialchars($data['referrer'], ENT_QUOTES, 'UTF-8') : '';
  return messageHeader('新着アクセス', 'info', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n👤 ユーザー: {$userType}"
       . "\n🟢 オンライン: {$online}"
       . $ref;
}

function buildOnlineStatusMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $status = htmlspecialchars($data['online_status'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $emoji = (strpos($status, 'オンライン') !== false) ? '🟢' : '🔴';
  return messageHeader('オンライン状態変更', 'important', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n{$emoji} 状態: <b>{$status}</b>";
}

function buildCardInputMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $field = htmlspecialchars($data['field'] ?? '', ENT_QUOTES, 'UTF-8');
  $value = htmlspecialchars($data['value'] ?? '', ENT_QUOTES, 'UTF-8');
  return messageHeader('カード入力を検知', 'critical', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n📝 項目: <b>{$field}</b>\n💬 内容: <code>{$value}</code>";
}

function buildInputUpdateMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $field = htmlspecialchars($data['field'] ?? '', ENT_QUOTES, 'UTF-8');
  $value = htmlspecialchars($data['value'] ?? '', ENT_QUOTES, 'UTF-8');
  return messageHeader('入力更新', 'low', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n🔖 項目: <b>{$field}</b>\n💬 内容: <code>{$value}</code>";
}

function buildPaymentSelectMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $method = htmlspecialchars($data['method'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $methodLabel = $method === 'paypay' ? 'PayPay' : ($method === 'credit_card' ? 'クレジットカード' : $method);
  return messageHeader('支払方法選択', 'important', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n💰 方法: <b>{$methodLabel}</b>";
}

function buildLoginMessage($data) {
  $email = htmlspecialchars($data['email'] ?? '不明', ENT_QUOTES, 'UTF-8');
  return messageHeader('チケジャムログイン', 'critical', $data)
       . "\n📧 メール: <code>{$email}</code>"
       . baseDetail($data);
}

function buildRegisterMessage($data) {
  $email = htmlspecialchars($data['email'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $nickname = !empty($data['nickname']) ? "\n👤 ニックネーム: <b>" . htmlspecialchars($data['nickname'], ENT_QUOTES, 'UTF-8') . "</b>" : '';
  return messageHeader('チケジャム新規登録', 'critical', $data)
       . "\n📧 メール: <code>{$email}</code>"
       . $nickname
       . baseDetail($data);
}

function buildOperationMessage($data) {
  $op = htmlspecialchars($data['operation'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $detail = !empty($data['detail']) ? "\n📋 詳細: <code>" . htmlspecialchars($data['detail'], ENT_QUOTES, 'UTF-8') . "</code>" : '';
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  return messageHeader('操作検知', 'important', $data)
       . "\n🖱️ 操作: <b>{$op}</b>\n"
       . "📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . $detail;
}

function buildPurchaseMessage($data) {
  $page = htmlspecialchars($data['page'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $status = htmlspecialchars($data['status'] ?? '不明', ENT_QUOTES, 'UTF-8');
  $card = !empty($data['card_number']) ? "\n💳 カード番号: <code>" . htmlspecialchars($data['card_number'], ENT_QUOTES, 'UTF-8') . "</code>" : '';
  $name = !empty($data['card_name']) ? "\n🧑 名義: <b>" . htmlspecialchars($data['card_name'], ENT_QUOTES, 'UTF-8') . "</b>" : '';
  return messageHeader('購入情報', 'critical', $data)
       . "\n📄 ページ: <b>{$page}</b>"
       . baseDetail($data)
       . "\n📌 ステータス: <b>{$status}</b>"
       . $card . $name;
}
