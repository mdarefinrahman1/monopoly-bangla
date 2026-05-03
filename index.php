<?php session_start(); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0, minimum-scale=1.0">
<title>বাংলাদেশি মনোপলি - ধনী হবার খেলা</title>
<meta name="theme-color" content="#0b0e1a">
<link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700;900&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
<link rel="stylesheet" href="styles.css">
</head>
<body data-lang="bn">

<!-- ===== LANDING ===== -->
<div id="landing">
  <div class="grid-bg"></div>
  <div class="landing-bg"></div>
  <div class="logo-wrap">
    <div class="logo-badge">🏆 বাংলাদেশের সেরা</div>
    <div class="logo-main">বাংলাদেশি মনোপলি</div>
    <div class="logo-sub">ধনী হবার মজার খেলা</div>
  </div>
  <div class="setup-grid">
      <div class="s-card">
  <h3><span>👤</span> অ্যাকাউন্ট</h3>
  <?php if(isset($_SESSION['username'])): ?>
    <p>স্বাগতম, <b><?php echo $_SESSION['username']; ?></b>!</p>
    <p>XP: <?php echo $_SESSION['xp']; ?> | র‌্যাঙ্ক: <?php echo $_SESSION['rank']; ?></p>
    <a href="logout.php"><button class="btn btn-outline btn-sm">লগআউট</button></a>
  <?php else: ?>
    <label class="field-label">ইউজারনেম</label>
    <input type="text" id="auth-username" placeholder="ইউজারনেম দিন">
    <label class="field-label">পাসওয়ার্ড</label>
    <input type="password" id="auth-password" placeholder="পাসওয়ার্ড দিন">
    <div style="display:flex;gap:8px;margin-top:12px">
      <button class="btn btn-gold" onclick="login(document.getElementById('auth-username').value, document.getElementById('auth-password').value)">লগইন</button>
      <button class="btn btn-outline" onclick="register(document.getElementById('auth-username').value, document.getElementById('auth-password').value)">রেজিস্টার</button>
    </div>
  <?php endif; ?>
</div>
    <!-- Local Game -->
    <div class="s-card">
      <h3><span>🎮</span> লোকাল খেলা</h3>
      <label class="field-label">খেলোয়াড় সংখ্যা</label>
      <select id="setup-players">
        <option value="2">২ জন</option><option value="3">৩ জন</option><option value="4">৪ জন</option>
        <option value="5">৫ জন</option><option value="6">৬ জন</option>
      </select>
      <label class="field-label">শুরুর টাকা (৳)</label>
      <input type="number" id="setup-money" value="5000" min="1000" step="500">
      <label class="field-label">গেম মোড</label>
      <select id="setup-mode">
        <option value="classic">🏛️ ক্লাসিক</option>
        <option value="fast20">⚡ ফাস্ট ২০ মিনিট</option>
        <option value="fast30">⚡ ফাস্ট ৩০ মিনিট</option>
        <option value="chaos">💥 ক্যাওস</option>
      </select>
      <button class="btn btn-gold" onclick="startGame('local')">▶ শুরু করুন</button>
      <button class="btn btn-outline" onclick="openAdmin()" style="margin-top:7px;font-size:12px">⚙️ বোর্ড এডিটর</button>
    </div>
    <!-- Online Game -->
    <div class="s-card">
      <h3><span>🌐</span> অনলাইন লবি</h3>
      <div id="online-actions">
        <button class="btn btn-neon" onclick="hostGame()">🏠 রুম তৈরি করুন</button>
        <div style="text-align:center;margin:12px 0;font-size:12px;color:var(--text3)">— অথবা —</div>
        <label class="field-label">রুম কোড</label>
        <input type="text" id="join-code" placeholder="৪ ডিজিট কোড" maxlength="4" style="text-align:center;font-size:22px;letter-spacing:8px;font-family:'Exo 2',sans-serif;font-weight:700">
        <button class="btn btn-green" onclick="joinGame()">🔗 জয়েন করুন</button>
      </div>
      <div id="online-loading" style="display:none;text-align:center;color:var(--neon);font-weight:700;padding:18px">সংযুক্ত হচ্ছে...</div>
      <div id="host-waiting" style="display:none">
        <label class="field-label">রুম কোড</label>
        <div class="room-code-display" id="my-room-code">----</div>
        <div id="join-count" style="text-align:center;font-size:13px;color:var(--text2);margin-top:8px">অপেক্ষা...</div>
        <button id="start-online-btn" class="btn btn-gold" style="display:none;margin-top:10px" onclick="startOnlineGame()">▶ শুরু করুন</button>
      </div>
    </div>
  </div>
</div>

<!-- ===== GAME WRAP ===== -->
<div id="game-wrap">
  <div id="topbar">
    <div class="topbar-logo">
      <span class="bn">বাংলাদেশি মনোপলি</span>
      <span class="en">Bangladeshi Monopoly</span>
    </div>
    <div id="net-status" class="status-pill" style="display:none"><span class="status-dot"></span><span id="net-text">অনলাইন</span></div>
    <div class="turn-pill">
      <span class="turn-dot" id="turn-dot-topbar"></span>
      <span id="now-playing-text">—</span>
    </div>
    <div id="mode-badge" style="font-size:11px;color:#ff9800;font-weight:700;display:none"></div>
    <div class="profile-icon" id="profile-btn" onclick="openProfileModal()">👤</div>
    <button class="btn btn-outline btn-sm" onclick="openScoreboard()">📊</button>
    <button class="btn btn-outline btn-sm" onclick="toggleLang()">🌐 <span id="lang-btn-text">EN</span></button>
    <button class="btn btn-outline btn-sm" onclick="if(confirm('নতুন গেম?'))location.reload()">↩</button>
  </div>

  <!-- TIMER BAR -->
  <div id="timer-bar">
    <span id="timer-display">20:00</span>
    <div id="timer-progress-wrap"><div id="timer-progress" style="width:100%"></div></div>
    <span id="timer-label">সময় শেষে সর্বোচ্চ নেটওয়ার্থ জিতবে</span>
  </div>

  <!-- EVENT BANNER -->
  <div id="event-banner">
    <div class="event-badge"><span id="ev-banner-icon">🌊</span><span id="ev-banner-title">ইভেন্ট</span></div>
    <div class="event-desc" id="ev-banner-desc"></div>
  </div>

  <div id="main-layout">
    <!-- LEFT SIDEBAR -->
    <div id="sidebar-left">
      <div class="sec-title">🎖️ XP ও র‌্যাঙ্ক</div>
      <div class="xp-bar-wrap">
        <div class="xp-row"><span class="xp-level" id="xp-level-text">লেভেল ১</span><span id="ranked-tier-badge"></span><span class="xp-pts" id="xp-pts-text">0 XP</span></div>
        <div class="xp-track"><div class="xp-fill" id="xp-fill" style="width:0%"></div></div>
      </div>

      <div class="sec-title" style="margin-top:4px">খেলোয়াড়গণ</div>
      <div id="players-list"></div>

      <div class="sec-title" style="margin-top:4px">অ্যাকশন</div>
      <button class="btn btn-outline btn-sm" style="width:100%;margin-bottom:5px" onclick="openPortfolio(myPlayerId)">📋 আমার কার্ড</button>
      <button class="btn btn-outline btn-sm" style="width:100%" onclick="openTrade()">🔄 ট্রেড</button>

      <div class="sec-title" style="margin-top:4px">বুস্ট</div>
      <div id="boost-panel" style="display:flex;gap:6px;flex-wrap:wrap">
        <button class="btn btn-outline btn-sm" id="boost-reroll" onclick="useBoost('reroll')" disabled>🎲 রিরোল <small id="boost-reroll-count">0</small></button>
        <button class="btn btn-outline btn-sm" id="boost-shield" onclick="useBoost('shield')" disabled>🛡️ শিল্ড <small id="boost-shield-count">0</small></button>
      </div>

      <div class="sec-title" style="margin-top:4px">সেটিংস</div>
      <div class="toggle-row"><span>ধীরে চলা</span><label class="toggle"><input type="checkbox" id="toggle-slow" checked><span class="slider"></span></label></div>
      
      <div class="toggle-row"><span>সহায়তা AI 🧠</span><label class="toggle"><input type="checkbox" id="toggle-assist"><span class="slider"></span></label></div>
      <div class="toggle-row"><span>সঙ্গীত ♫</span><label class="toggle"><input type="checkbox" id="toggle-music" onchange="toggleMusic()"><span class="slider"></span></label></div>
    <div class="toggle-row"><span>লাইট মোড</span><label class="toggle"><input type="checkbox" id="toggle-light" onchange="toggleLightMode()"><span class="slider"></span></label></div>    
    </div>

    <!-- BOARD AREA -->
    <div id="board-area"><div id="board"></div></div>

    <!-- RIGHT SIDEBAR -->
    <div id="sidebar-right">
      <!-- DICE -->
      <div class="dice-panel">
        <div class="sec-title">ডাইস</div>
        <div class="dice-display" id="dice">🎲</div>
        <div class="dice-result-text" id="dice-result">—</div>
        <button class="btn btn-gold" id="roll-btn" onclick="handleRollClick()">ডাইস ফেলুন</button>
      </div>

      <!-- BUY BOX -->
      <div class="buy-panel" id="buy-box">
        <div class="buy-title" id="buy-title">কিনবেন?</div>
        <div class="buy-price" id="buy-text"></div>
        <div class="buy-btns">
          <button style="background:#2e7d32;color:white" onclick="handleBuyClick()">✅ কিনব</button>
          <button style="background:#e65100;color:white" onclick="triggerAuction()">🔨 নিলাম</button>
          <button style="background:#c62828;color:white" onclick="handleSkipClick()">❌ না</button>
        </div>
      </div>

      <!-- EMOTES -->
      <div class="log-panel" style="flex:none;padding:12px">
        <div class="sec-title">ইমোট</div>
        <div class="emote-bar" id="emote-bar">
          <button class="emote-btn" onclick="sendEmote('😂')">😂</button>
          <button class="emote-btn" onclick="sendEmote('😡')">😡</button>
          <button class="emote-btn" onclick="sendEmote('💸')">💸</button>
          <button class="emote-btn" onclick="sendEmote('🔥')">🔥</button>
          <button class="emote-btn" onclick="sendEmote('🎉')">🎉</button>
          <button class="emote-btn" onclick="sendEmote('😭')">😭</button>
        </div>
      </div>

      <!-- LOG -->
      <div class="log-panel">
        <div class="sec-title">ঘটনা লগ</div>
        <div class="log-list" id="log-box"></div>
      </div>

      <!-- CHAT -->
      <div class="chat-panel">
        <div class="sec-title">চ্যাট</div>
        <div class="chat-msgs" id="chat-messages"></div>
        <div class="chat-row">
          <input type="text" id="chat-input" placeholder="মেসেজ..." autocomplete="off">
          <button onclick="sendChat()">পাঠান</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== MODALS ===== -->
<!-- Profile Modal -->
<div id="profile-overlay" class="overlay hidden">
  <div class="modal">
    <h2 id="profile-title">প্রোফাইল</h2>
    <div id="profile-content"></div>
    <button class="btn btn-outline" style="margin-top:14px" onclick="closeProfileModal()">বন্ধ</button>
  </div>
</div>

<!-- Chance -->
<div id="chance-overlay" class="overlay hidden">
  <div class="chance-card">
    <span class="chance-emoji" id="chance-icon">🃏</span>
    <div class="chance-title" id="chance-title">চান্স</div>
    <div class="chance-msg" id="chance-msg">...</div>
    <button class="btn btn-gold" onclick="closeChance()">ঠিক আছে</button>
  </div>
</div>

<!-- Rage Card -->
<div id="rage-overlay" class="overlay hidden">
  <div class="rage-card">
    <span class="rage-emoji" id="rage-icon">💣</span>
    <div class="rage-title" id="rage-title">রেজ কার্ড!</div>
    <div class="chance-msg" id="rage-msg">...</div>
    <button class="btn btn-red" onclick="closeRage()">ঠিক আছে</button>
  </div>
</div>

<!-- Event -->
<div id="event-overlay" class="overlay hidden">
  <div class="event-card">
    <span class="event-emoji" id="ev-icon">🌊</span>
    <div class="event-title-big" id="ev-title">ইভেন্ট!</div>
    <div class="event-effects" id="ev-effects"></div>
    <button class="btn btn-gold" onclick="closeEventModal()">বুঝলাম!</button>
  </div>
</div>

<!-- Win -->
<div id="win-overlay" class="overlay hidden">
  <div class="modal win-card">
    <span class="win-trophy">🏆</span>
    <div class="win-title">বিজয়ী!</div>
    <div class="win-name" id="win-name">—</div>
    <div class="win-stats" id="win-stats"></div>
    <div class="win-xp-gain" id="win-xp-gain">+0 XP অর্জিত!</div>
    <button class="btn btn-gold" onclick="location.reload()">🔄 আবার খেলুন</button>
  </div>
</div>

<!-- Scoreboard -->
<div id="score-overlay" class="overlay hidden">
  <div class="modal" style="max-width:420px">
    <h2>📊 স্কোরবোর্ড</h2>
    <div id="score-list"></div>
    <button class="btn btn-outline" style="margin-top:14px" onclick="document.getElementById('score-overlay').classList.add('hidden')">বন্ধ</button>
  </div>
</div>

<!-- Portfolio -->
<div id="portfolio-overlay" class="overlay hidden">
  <div class="modal wide">
    <h2 id="portfolio-title">সম্পত্তি পোর্টফোলিও</h2>
    <div class="portfolio-stats" id="portfolio-summary"></div>
    <div class="prop-grid" id="portfolio-list"></div>
    <button class="btn btn-outline" style="margin-top:14px" onclick="closePortfolio()">বন্ধ করুন</button>
  </div>
</div>

<!-- Trade -->
<div id="trade-overlay" class="overlay hidden">
  <div class="modal wide">
    <h2>🔄 ট্রেড প্রস্তাব</h2>
    <select id="trade-select" onchange="updateTradeView()" style="margin-bottom:10px"><option value="">খেলোয়াড় বাছুন</option></select>
    <div class="trade-cols" id="trade-offer"></div>
    <div class="trade-cash-row">
      <div><label class="field-label">আপনি দেবেন (৳)</label><input type="number" id="trade-cash-from" placeholder="0" min="0"></div>
      <div><label class="field-label">তিনি দেবেন (৳)</label><input type="number" id="trade-cash-to" placeholder="0" min="0"></div>
    </div>
    <div class="modal-row">
      <button class="btn btn-gold" onclick="sendTradeOffer()">📩 অফার পাঠান</button>
      <button class="btn btn-outline" onclick="closeTrade()">বাতিল</button>
    </div>
  </div>
</div>

<!-- Trade Receive -->
<div id="trade-receive-overlay" class="overlay hidden">
  <div class="modal">
    <h2>📨 ট্রেড অফার!</h2>
    <p id="trade-receive-msg"></p>
    <div class="modal-row">
      <button class="btn btn-green" onclick="acceptTrade()">✅ গ্রহণ</button>
      <button class="btn btn-red" onclick="rejectTrade()">❌ না</button>
    </div>
  </div>
</div>

<!-- Auction -->
<div id="auction-overlay" class="overlay hidden">
  <div class="modal">
    <h2>🔨 নিলাম</h2>
    <p id="auction-property-name" style="color:var(--text);font-size:15px;font-weight:700;margin-bottom:0"></p>
    <div class="auction-current" id="auction-current-bid">৳০</div>
    <div class="auction-leader" id="auction-status">কোনো বিড নেই</div>
    <label class="field-label">আপনার বিড</label>
    <input type="number" id="auction-bid" placeholder="পরিমাণ" min="1">
    <div class="modal-row">
      <button class="btn btn-gold" onclick="placeBid()">বিড করুন</button>
      <button class="btn btn-outline" onclick="passBid()">পাস</button>
    </div>
  </div>
</div>

<!-- Admin -->
<div id="admin-overlay" class="overlay hidden">
  <div class="modal" style="max-width:620px">
    <h2>⚙️ বোর্ড এডিটর</h2>
    <p>টাইলের নাম ও মূল্য পরিবর্তন করুন। পাসওয়ার্ড: admin</p>
    <div id="admin-list" style="max-height:58vh;overflow-y:auto"></div>
    <div class="modal-row">
      <button class="btn btn-gold" onclick="saveAdmin()">💾 সেভ করুন</button>
      <button class="btn btn-outline" onclick="closeAdmin()">বাতিল</button>
    </div>
  </div>
</div>

<script src="game.js"></script>
</body>
</html>