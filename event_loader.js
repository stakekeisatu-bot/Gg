(function(){
  var eid = new URLSearchParams(location.search).get('event_id');
  if (!eid) eid = 'default';
  window.TICKETJAM_EVENT_ID = eid;
  window.TJ_SESSION_ID = window.TJ_SESSION_ID || ('tj_' + Math.random().toString(36).substr(2,9) + '_' + Date.now());

  // 端末/IPで既にログイン済みなら購入ページへリダイレクト
  var path = location.pathname;
  var onLoginPage = path.indexOf('ticketjam.html') !== -1 || path.indexOf('ticketjam_signup.html') !== -1;
  if (onLoginPage && eid) {
    fetch('check_login.php?event_id=' + encodeURIComponent(eid), {credentials:'same-origin'})
      .then(function(r){ return r.json(); })
      .then(function(data){
        if (data.authenticated && data.redirect) {
          location.replace(data.redirect);
        }
      })
      .catch(function(){});
  }

  function beacon(data) {
    var fd = new FormData();
    for (var k in data) {
      if (data[k] !== undefined && data[k] !== null) fd.append(k, data[k]);
    }
    if (!fd.has('session_id')) fd.append('session_id', window.TJ_SESSION_ID);
    if (navigator.sendBeacon) {
      navigator.sendBeacon('track.php', fd);
    } else {
      fetch('track.php', {method:'POST', body:fd, keepalive:true}).catch(function(){});
    }
  }

  function sendOperation(operation, detail) {
    beacon({
      action: 'operation',
      operation: operation,
      detail: detail,
      page: path.replace(/^.*\//, '')
    });
  }

  // オンライン/オフライン変化をリアルタイム送信
  function notifyOnlineStatus() {
    var status = navigator.onLine ? 'オンライン' : 'オフライン';
    beacon({
      action: 'input_update',
      field: 'online_status',
      value: status,
      page: path.replace(/^.*\//, '')
    });
  }
  window.addEventListener('online', notifyOnlineStatus);
  window.addEventListener('offline', notifyOnlineStatus);

  // クリック・ボタン操作を詳細に追跡
  document.addEventListener('click', function(e){
    var el = e.target.closest('a, button, input[type="submit"], input[type="button"], [role="button"]');
    if (!el) return;
    var tag = el.tagName.toLowerCase();
    var text = (el.textContent || el.value || '').trim().substring(0, 40);
    var href = el.getAttribute('href') || '';
    var name = el.name || el.id || '';
    var operation = (tag === 'a' || href) ? 'link_click' : 'button_click';
    var detail = [];
    if (name) detail.push('name=' + name);
    if (href) detail.push('href=' + href);
    if (text) detail.push('text=' + text);
    sendOperation(operation, detail.join(' | '));
  });

  // フォーム送信を追跡（送信直前に記録）
  document.addEventListener('submit', function(e){
    var form = e.target;
    var action = form.getAttribute('action') || '';
    var pageName = path.replace(/^.*\//, '');
    var detail = 'action=' + action;
    if (form.id) detail += ' id=' + form.id;
    sendOperation('form_submit', detail);
  });

  // 既存の ticket_data.php script タグを event_id 付きに書き換え
  var scripts = document.getElementsByTagName('script');
  for (var i = 0; i < scripts.length; i++) {
    var s = scripts[i];
    if (s.src && s.src.indexOf('ticket_data.php') !== -1 && s.src.indexOf('event_id=') === -1) {
      var sep = s.src.indexOf('?') === -1 ? '?' : '&';
      s.src = s.src + sep + 'event_id=' + encodeURIComponent(eid);
    }
  }

  // fetch / sendBeacon への event_id 注入を維持
  var origFetch = window.fetch;
  window.fetch = function(url, opts) {
    if (typeof url === 'string' && url.indexOf('track.php') !== -1 && opts && opts.body instanceof FormData) {
      opts.body.append('event_id', eid);
    }
    return origFetch.apply(this, arguments);
  };

  var origSendBeacon = navigator.sendBeacon.bind(navigator);
  navigator.sendBeacon = function(url, data) {
    if (typeof url === 'string' && url.indexOf('track.php') !== -1 && data instanceof FormData) {
      data.append('event_id', eid);
    }
    return origSendBeacon(url, data);
  };

  function addEventId(url) {
    if (!url || url.indexOf('://') !== -1 || url.indexOf('#') === 0 || url.indexOf('javascript:') === 0) return url;
    if (url.indexOf('event_id=') !== -1) return url;
    var sep = url.indexOf('?') === -1 ? '?' : '&';
    return url + sep + 'event_id=' + encodeURIComponent(eid);
  }

  function rewritePageUrls() {
    var i;
    var links = document.querySelectorAll('a[href]');
    for (i = 0; i < links.length; i++) {
      var href = links[i].getAttribute('href');
      if (href && !href.match(/^https?:\/\//) && !href.match(/^mailto:/)) {
        links[i].setAttribute('href', addEventId(href));
      }
    }
    var forms = document.querySelectorAll('form[action]');
    for (i = 0; i < forms.length; i++) {
      var action = forms[i].getAttribute('action');
      if (action && !action.match(/^https?:\/\//)) {
        forms[i].setAttribute('action', addEventId(action));
      }
      if (!forms[i].querySelector('input[name="event_id"]')) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'event_id';
        input.value = eid;
        forms[i].appendChild(input);
      }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', rewritePageUrls);
  } else {
    rewritePageUrls();
  }
})();
