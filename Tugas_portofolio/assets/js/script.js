/**
 * ============================================
 * AIMAN PORTFOLIO - CORE INTERACTIVE JS
 * Fitur: Dark Mode, Notifikasi, Search, Auto Hide Alert, Delete Confirmation
 * ============================================
 */

// ====== MENUNGGU DOM FULLY LOADED ======
document.addEventListener("DOMContentLoaded", function () {
  console.log("✅ Aiman Portfolio - Script berhasil dimuat!");

  // ==============================================
  // 1. THEME TOGGLE (Mode Gelap/Terang)
  // ==============================================
  function initThemeToggle() {
    const themeToggle = document.getElementById("themeToggle");
    if (!themeToggle) {
      console.log("Tombol themeToggle tidak ditemukan");
      return;
    }
    
    console.log("Tombol themeToggle ditemukan");

    // Cek tema yang tersimpan di localStorage
    const savedTheme = localStorage.getItem("theme_mode");

    if (savedTheme === "light") {
      document.body.classList.add("light-theme");
      themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else {
      document.body.classList.remove("light-theme");
      themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }

    // Event klik toggle
    themeToggle.addEventListener("click", function () {
      if (document.body.classList.contains("light-theme")) {
        document.body.classList.remove("light-theme");
        localStorage.setItem("theme_mode", "dark");
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        showNotification("info", "Mode Gelap diaktifkan 🌙");
      } else {
        document.body.classList.add("light-theme");
        localStorage.setItem("theme_mode", "light");
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        showNotification("info", "Mode Terang diaktifkan 🌞");
      }
    });
  }

  // Panggil fungsi theme toggle
  initThemeToggle();

  // ==============================================
  // 2. NOTIFICATION SYSTEM (Sistem Notifikasi Popup)
  // ==============================================
  window.showNotification = function (type, message) {
    // Buat container untuk notifikasi jika belum ada
    let container = document.querySelector(".notification-container");
    if (!container) {
      container = document.createElement("div");
      container.className = "notification-container";
      container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
      `;
      document.body.appendChild(container);
    }

    // Warna berdasarkan tipe notifikasi
    const colors = {
      success: "#10b981",
      error: "#ef4444",
      warning: "#f59e0b",
      info: "#4f46e5",
    };

    // Icon berdasarkan tipe notifikasi
    const icons = {
      success: "fa-check-circle",
      error: "fa-exclamation-circle",
      warning: "fa-exclamation-triangle",
      info: "fa-info-circle",
    };

    // Buat elemen notifikasi
    const notif = document.createElement("div");
    notif.className = "notification-toast";
    notif.style.cssText = `
      background: white;
      border-radius: 12px;
      padding: 12px 20px;
      margin-bottom: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 280px;
      animation: slideInRight 0.3s ease;
      border-left: 4px solid ${colors[type]};
    `;

    notif.innerHTML = `
      <i class="fas ${icons[type]}" style="color: ${colors[type]}; font-size: 20px;"></i>
      <span style="flex: 1; color: #333;">${message}</span>
      <button class="btn-close" style="font-size: 12px;"></button>
    `;

    container.appendChild(notif);

    // Tombol tutup notifikasi
    notif.querySelector(".btn-close").addEventListener("click", function () {
      notif.remove();
    });

    // Notifikasi otomatis hilang setelah 4 detik
    setTimeout(function () {
      notif.style.animation = "slideOutRight 0.3s ease";
      setTimeout(function () {
        if (notif.parentNode) notif.remove();
      }, 300);
    }, 4000);
  };

  // ==============================================
  // 3. SEARCH DATA (Pencarian data di tabel)
  // ==============================================
  function initSearchData() {
    const searchInput = document.getElementById("searchData");
    if (!searchInput) return;

    searchInput.addEventListener("keyup", function () {
      const searchTerm = this.value.toLowerCase().trim();
      const table = document.querySelector(".table");
      if (!table) return;

      const rows = table.querySelectorAll("tbody tr");
      let hasResult = false;

      rows.forEach(function (row) {
        if (!row.classList.contains("no-result-message")) {
          const text = row.textContent.toLowerCase();
          if (text.includes(searchTerm)) {
            row.style.display = "";
            hasResult = true;
          } else {
            row.style.display = "none";
          }
        }
      });

      let noResultMsg = document.querySelector(".no-result-message");
      if (noResultMsg) noResultMsg.remove();

      if (!hasResult && rows.length > 0) {
        const tbody = table.querySelector("tbody");
        const msgRow = document.createElement("tr");
        msgRow.className = "no-result-message";
        const colCount = table.querySelector("thead tr")?.children.length || 5;
        msgRow.innerHTML = `
          <td colspan="${colCount}" class="text-center text-muted py-4">
            <i class="fas fa-search fa-2x mb-2 d-block"></i>
            Tidak ada data yang ditemukan untuk "${searchTerm}"
          </td>
        `;
        tbody.appendChild(msgRow);
      }
    });
  }
  initSearchData();

  // ==============================================
  // 4. AUTO HIDE ALERT (Alert hilang otomatis 5 detik)
  // ==============================================
  function initAutoHideAlerts() {
    const alerts = document.querySelectorAll(".alert:not(.alert-permanent)");
    alerts.forEach(function (alert) {
      setTimeout(function () {
        alert.style.transition = "opacity 0.5s ease";
        alert.style.opacity = "0";
        setTimeout(function () {
          if (alert.parentNode) alert.remove();
        }, 500);
      }, 5000);
    });
  }
  initAutoHideAlerts();

  // ==============================================
  // 5. DELETE CONFIRMATION (Konfirmasi sebelum hapus data)
  // ==============================================
  function initDeleteConfirmation() {
    const deleteLinks = document.querySelectorAll('a[href*="hapus"]');
    
    function handleDeleteClick(e) {
      const confirmation = confirm("⚠️ Apakah Anda yakin ingin menghapus data ini?\n\nData yang dihapus tidak dapat dikembalikan!");
      if (!confirmation) {
        e.preventDefault();
        return false;
      }
    }
    
    deleteLinks.forEach(function (link) {
      link.removeEventListener("click", handleDeleteClick);
      link.addEventListener("click", handleDeleteClick);
    });
  }
  initDeleteConfirmation();

  // MutationObserver untuk elemen dinamis
  const observer = new MutationObserver(function () {
    initDeleteConfirmation();
    initSearchData();
    initAutoHideAlerts();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true,
  });
});

// ====== TIDAK PERLU DARK MODE CSS LAGI KARENA SUDAH ADA DI style.css ======
// Hanya menambahkan animasi notifikasi jika belum ada
if (!document.querySelector("#notification-animation-style")) {
  const notifAnimStyle = document.createElement("style");
  notifAnimStyle.id = "notification-animation-style";
  notifAnimStyle.textContent = `
    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
      from { transform: translateX(0); opacity: 1; }
      to { transform: translateX(100%); opacity: 0; }
    }
  `;
  document.head.appendChild(notifAnimStyle);
}