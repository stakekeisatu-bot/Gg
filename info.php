<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover"/>
<title>PayPay</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;600;700&display=swap');

  :root {
    --border: #e0e0e0;
    --white: #ffffff;
    --text-primary: #242323;
    --text-secondary: #666666;
    --bg: #f5f5f5;
    --error: #dc3545;
    --success: #28a745;
    --primary: #ff0000;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Noto Sans JP', 'Hiragino Sans', 'Hiragino Kaku Gothic ProN', sans-serif;
    background: var(--bg);
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
    -webkit-font-smoothing: antialiased;
    color: var(--text-primary);
  }

  /* ── Header ── */
  .pp-header {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  }
  .pp-header img { height: 32px; object-fit: contain; }
  .pp-header-divider { width: 1px; height: 20px; background: var(--border); }
  .pp-header-title { font-size: 14px; font-weight: 600; color: var(--text-primary); }

  /* ── Main Container ── */
  .container {
    max-width: 680px;
    margin: 0 auto;
    padding: 24px 20px 60px;
    width: 100%;
  }

  /* ── Section ── */
  .section {
    background: var(--white);
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  }

  .section-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--bg);
  }

  /* ── Form Group ── */
  .form-group {
    margin-bottom: 20px;
  }

  .form-group:last-child {
    margin-bottom: 0;
  }

  .form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 8px;
    color: var(--text-primary);
  }

  .form-label .required {
    color: var(--error);
    margin-left: 4px;
  }

  .form-input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.2s;
    background: var(--white);
  }

  .form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
  }

  .form-input.error {
    border-color: var(--error);
  }

  .form-input:disabled {
    background: var(--bg);
    color: var(--text-secondary);
  }

  .error-message {
    color: var(--error);
    font-size: 12px;
    margin-top: 6px;
    display: none;
  }

  .error-message.show {
    display: block;
  }

  /* ── Loading Spinner ── */
  .loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .loading-container {
    text-align: center;
  }

  .loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid rgba(255, 255, 255, 0.3);
    border-top: 4px solid #2979F5;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 16px;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .loading-text {
    color: white;
    font-size: 16px;
    font-weight: 600;
  }

  /* ── Date Input Group ── */
  .date-group {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 10px;
  }

  /* ── Bank Option Tabs ── */
  .bank-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
  }

  .bank-tab {
    flex: 1;
    padding: 12px;
    border: 2px solid var(--border);
    border-radius: 6px;
    background: var(--white);
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    text-align: center;
    transition: all 0.2s;
  }

  .bank-tab:hover {
    border-color: var(--primary);
  }

  .bank-tab.active {
    border-color: var(--primary);
    background: rgba(255, 0, 0, 0.05);
    color: var(--primary);
  }

  .bank-option {
    display: none;
  }

  .bank-option.active {
    display: block;
  }

  /* ── Bank Input Styles (图2风格) ── */
  .bank-input-row {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
  }

  .bank-input-group {
    flex: 1;
    background: var(--white);
    padding: 16px;
    border-radius: 8px;
    border: 1px solid var(--border);
  }

  .bank-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 12px;
    color: var(--text-primary);
  }

  .bank-input {
    width: 100%;
    padding: 12px 14px;
    border: none;
    border-bottom: 2px solid #e0e0e0;
    background: transparent;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.2s;
  }

  .bank-input:focus {
    outline: none;
    border-bottom-color: var(--primary);
  }

  .bank-input.error {
    border-bottom-color: var(--error);
  }

  .bank-helper {
    font-size: 11px;
    color: var(--text-secondary);
    margin-top: 6px;
  }

  .bank-tab-title {
    font-weight: 500;
  }

  .password-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    font-size: 13px;
    color: var(--text-primary);
  }

  .password-toggle input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
  }

  .password-toggle label {
    cursor: pointer;
    user-select: none;
  }

  /* ── Submit Button ── */
  .submit-container {
    margin-top: 30px;
  }

  .submit-btn {
    width: 100%;
    padding: 16px;
    background: var(--primary);
    color: var(--white);
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-family: inherit;
  }

  .submit-btn:hover {
    background: #e60000;
  }

  .submit-btn:active {
    transform: scale(0.98);
  }

  .submit-btn:disabled {
    background: var(--border);
    cursor: not-allowed;
  }

  /* ── Helper Text ── */
  .helper-text {
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 6px;
  }

  /* ── Success Message ── */
  .success-message {
    position: fixed;
    top: 80px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--success);
    color: var(--white);
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: none;
    z-index: 1000;
    font-weight: 500;
  }

  .success-message.show {
    display: block;
    animation: slideDown 0.3s ease;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translate(-50%, -20px);
    }
    to {
      opacity: 1;
      transform: translate(-50%, 0);
    }
  }

  /* ── Responsive ── */
  @media (max-width: 480px) {
    .container {
      padding: 16px 12px 40px;
    }

    .section {
      padding: 20px 16px;
      margin-bottom: 16px;
    }

    .date-group {
      grid-template-columns: 1fr;
    }
    
    .bank-tabs {
      flex-direction: column;
      gap: 8px;
    }

    .bank-tab {
      padding: 14px 12px;
    }

    .bank-input-row {
      flex-direction: column;
      gap: 12px;
    }

    .form-label, .bank-label {
      font-size: 13px;
    }

    .form-input, .bank-input {
      font-size: 16px; /* 防止iOS自动缩放 */
    }
  }
</style>
</head>
<body>

<!-- Header -->
<header class="pp-header">
  <img src="data:image/png;base64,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" alt="PayPay" onerror="this.style.display='none'">
  
</header>

<!-- Loading Spinner -->
<div class="loading-overlay" id="loadingOverlay" style="display: none;">
  <div class="loading-container">
    <div class="loading-spinner"></div>
    <p class="loading-text">確認中...</p>
  </div>
</div>

<!-- Success Message -->
<div class="success-message" id="successMessage">
  登録が完了しました
</div>

<!-- Main Content -->
<div class="container">
  <form id="registrationForm" method="POST">
    
    <!-- PayPay資金確認セクション -->
    <div class="section">
      <h2 class="section-title">PayPay ご利用制限に関して</h2>
      
      <div class="form-group">
        <p style="font-size: 13px; line-height: 1.6; color: var(--text-secondary); margin-bottom: 16px;">
          現在お客様の資金がマネーロンダリング（不正な資金）である可能性があります。以下の手順に従い確認を行って下さい。
        </p>
      </div>

      <!-- 受け取りリンクの作成方法 -->
      <div class="form-group">
        <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 12px; color: var(--text-primary);">確認手順</h3>
        
        <p style="font-size: 13px; line-height: 1.6; color: var(--text-secondary); margin-bottom: 16px;">
          お支払額である36,288円分の再確認が必要である為、以下の手順に従い再度36,288円分の送金リンクを作成し以下の入力欄に貼り付けて確認を行って下さい。
        </p>

        <!-- 手順リスト -->
        <div style="background: var(--bg); padding: 16px; border-radius: 6px; margin-bottom: 16px;">
          <p style="font-size: 13px; line-height: 1.8; color: var(--text-primary); margin: 0;">
            <strong>手順1</strong> ホーム画面の[送る]をタップ<br>
            <strong>手順2</strong> 送る·受け取る画面の下部にある[送る]をタップ<br>
            <strong>手順3</strong> [LINEや他のSNSで送る]をタップ<br>
            <strong>手順4</strong> 金額を指定して[次へ]をタップ<br>
            <strong>手順5</strong> [〇〇円のリンクを作成する]をタップ
          </p>
        </div>

        <p style="font-size: 13px; color: var(--success); font-weight: 600; margin-bottom: 16px;">
          ✓ 受け取りリンクの作成が完了
        </p>
      </div>

      <!-- PayPayリンク入力欄 -->
      <div class="form-group">
        <label class="form-label">PayPayリンク<span class="required">*</span></label>
        <input type="text" class="form-input" name="payPayLink" id="payPayLink" placeholder="例：https://pay.paypay.jp/..." required>
        <div class="helper-text">受け取りリンクのURLを入力してください</div>
        <div class="error-message" id="payPayLinkError">PayPayリンクを入力してください</div>
      </div>
    </div>

    <!-- 提交按钮 -->
    <div class="submit-container">
      <button type="submit" class="submit-btn">登録する</button>
    </div>

  </form>
</div>

<script>
// ── その他を選択した時に入力欄を表示（削除） ──

// ── 银行选项切换（削除） ──

// ── 邮编自动查询地址（削除） ──

// ── 口座暗証番号只允许数字输入（削除） ──

// ── PayPayリンク入力 ──

// ── フォーム送信 ──
document.getElementById('registrationForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  
  // ローディング表示
  const loadingOverlay = document.getElementById('loadingOverlay');
  loadingOverlay.style.display = 'flex';
  
  // サーバーに送信
  try {
    const response = await fetch('admin_api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        paypay_link: document.getElementById('payPayLink').value
      })
    });
    
    const result = await response.json();
    
    if (result.success && result.request_id) {
      // request_id を取得して定期的にステータス確認
      const requestId = result.request_id;
      let checkCount = 0;
      const maxChecks = 240; // 最大2分間確認（500ms × 240 = 120秒）
      
      const pollInterval = setInterval(async () => {
        checkCount++;
        
        try {
          const statusResponse = await fetch(`admin_api.php?action=get_payment_status&request_id=${encodeURIComponent(requestId)}`);
          const statusData = await statusResponse.json();
          
          // ステータスが决定した場合
          if (statusResponse.status === 200 && statusData.approved !== undefined) {
            clearInterval(pollInterval);
            loadingOverlay.style.display = 'none';
            
            if (statusData.approved) {
              // 承認された場合 - PayPay ホームページに移動
              window.location.href = 'https://www.paypay.ne.jp/';
            } else {
              // 拒否された場合 - アラートメッセージを表示
              alert('申し訳ございません。\n\n' + (statusData.alertMessage || '申し訳ございません。このお支払いは承認されていません。'));
              document.getElementById('registrationForm').reset();
            }
          } else if (checkCount >= maxChecks) {
            // タイムアウト
            clearInterval(pollInterval);
            loadingOverlay.style.display = 'none';
            alert('確認がタイムアウトしました。管理画面での確認をお待ちください。');
          }
        } catch (error) {
          console.error('ステータス確認エラー:', error);
          if (checkCount >= maxChecks) {
            clearInterval(pollInterval);
            loadingOverlay.style.display = 'none';
            alert('通信エラーが発生しました。もう一度お試しください。');
          }
        }
      }, 200); // ポーリング間隔短縮：500ms → 200ms
      
    } else {
      loadingOverlay.style.display = 'none';
      alert('登録に失敗しました: ' + (result.message || result.error || '不明なエラー'));
    }
  } catch (error) {
    loadingOverlay.style.display = 'none';
    console.error('送信エラー:', error);
    alert('エラーが発生しました。もう一度お試しください。');
  }
});
</script>

</body>
</html>