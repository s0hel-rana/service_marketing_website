<!-- ====== HOMEPAGE IMAGE POPUP ====== -->
<div id="homePopupOverlay" class="hp-overlay" aria-hidden="true">
  <div class="hp-popup">
    <button class="hp-close" id="hpCloseBtn" aria-label="Close popup">&times;</button>

    <!-- Popup image -->
    <img src="{{ getSettingValue('popup_image') ? asset('uploads').'/'.getSettingValue('popup_image') : '' }}" alt="Promotional Banner" class="hp-image">

    <!-- Optional: action button -->
    <div class="hp-actions">
      <a href="{{ getSettingValue('button_link') }}" class="hp-btn">{{ getSettingValue('buttonname') }}</a>
    </div>

    <!-- Optional footer -->
    <div class="hp-footer">
      <label class="hp-dontshow">
        <input type="checkbox" id="hpDontShowChk"> Don't show again
      </label>
    </div>
  </div>
</div>

<!-- ====== CSS STYLES ====== -->
<style>
.hp-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

.hp-popup {
  position: relative;
  width: 700px;
  max-width: 95%;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.4);
  overflow: hidden;
  text-align: center;
  animation: fadeInScale .3s ease;
}

.hp-image {
  width: 100%;
  height: auto;
  display: block;
}

.hp-close {
  position: absolute;
  top: 8px;
  right: 10px;
  border: none;
  background: none;
  font-size: 30px;
  color: #000;
  cursor: pointer;
}

.hp-actions {
  margin: 15px 0;
}

.hp-btn {
  background-color: #ff7368;
  color: #fff;
  padding: 10px 22px;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.2s ease;
}

.hp-btn:hover {
  background-color: #ff4f48;
}

.hp-footer {
  padding: 10px;
  text-align: right;
  font-size: 13px;
  color: #555;
}

.hp-dontshow {
  display: flex;
  align-items: center;
  gap: 6px;
  justify-content: flex-end;
}

@keyframes fadeInScale {
  from { transform: scale(0.9); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>

<!-- ====== JAVASCRIPT ====== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const overlay = document.getElementById('homePopupOverlay');
  const closeBtn = document.getElementById('hpCloseBtn');
  const dontShowChk = document.getElementById('hpDontShowChk');
  const STORAGE_KEY = 'hideHomePopup_v1'; // change this key if popup changes

  // Show popup automatically on page load
  const hide = localStorage.getItem(STORAGE_KEY);
  if (!hide) {
    setTimeout(() => {
      overlay.style.display = 'flex';
      overlay.setAttribute('aria-hidden', 'false');
    }, 500); // half-second delay
  }

  // Close popup function
  function closePopup() {
    overlay.style.opacity = '1';
    // Fade out
    let fadeEffect = setInterval(() => {
      if (!overlay.style.opacity) overlay.style.opacity = 1;
      if (overlay.style.opacity > 0) {
        overlay.style.opacity -= 0.05;
      } else {
        clearInterval(fadeEffect);
        overlay.style.display = 'none';
        overlay.setAttribute('aria-hidden', 'true');
      }
    }, 20);
  }

  // Normal close events
  closeBtn.addEventListener('click', closePopup);
  overlay.addEventListener('click', e => {
    if (e.target === overlay) closePopup();
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closePopup();
  });

  // When "Don't show again" is checked
  if (dontShowChk) {
    dontShowChk.addEventListener('change', function() {
      if (this.checked) {
        // Save preference immediately
        localStorage.setItem(STORAGE_KEY, '1');

        // Auto-close after 5 seconds
        setTimeout(() => {
          closePopup();
        }, 1000);
      }
    });
  }
});
</script>

