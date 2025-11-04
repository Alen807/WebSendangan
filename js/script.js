// ============================
// Website Kelurahan - script.js
// ============================

console.log("Website Kelurahan aktif!");

// Jalankan SEMUA kode hanya setelah DOM selesai dimuat
document.addEventListener("DOMContentLoaded", () => {

  // === SLIDER (aman & opsional) ===
  const slider = document.querySelector(".slider");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");

  if (slider && prevBtn && nextBtn) {
    console.log("Slider ditemukan, mengaktifkan fitur slider...");
    let counter = 0;
    const totalSlides = document.querySelectorAll(".slider .card").length || 3;

    const updateSlider = () => {
      const card = document.querySelector(".card");
      if (!card) return;
      const slideWidth = card.clientWidth + 20;
      slider.style.transform = `translateX(-${counter * slideWidth}px)`;
    };

    nextBtn.addEventListener("click", () => {
      counter++;
      if (counter >= totalSlides) counter = 0;
      updateSlider();
    });

    prevBtn.addEventListener("click", () => {
      counter--;
      if (counter < 0) counter = totalSlides - 1;
      updateSlider();
    });

    setInterval(() => nextBtn.click(), 5000);
  } else {
    console.log("Slider tidak ditemukan, melewati bagian slider.");
  }

  // === BURGER MENU RESPONSIVE ===
  console.log("Memulai inisialisasi burger menu...");

  const burger = document.getElementById("burger") || document.querySelector(".burger");
  const sidebar = document.getElementById("sidebar") || document.querySelector(".sidebar-menu");
  const overlay = document.getElementById("overlay") || document.querySelector(".overlay");

  if (!burger || !sidebar || !overlay) {
    console.warn("Elemen burger/sidebar/overlay tidak lengkap, periksa header.php!");
    return;
  }

  const openMenu = () => {
    burger.classList.add("open");
    sidebar.classList.add("open");
    overlay.classList.add("show");
    document.documentElement.style.overflow = "hidden";
  };

  const closeMenu = () => {
    burger.classList.remove("open");
    sidebar.classList.remove("open");
    overlay.classList.remove("show");
    document.documentElement.style.overflow = "";
  };

  burger.addEventListener("click", (e) => {
    e.stopPropagation();
    sidebar.classList.contains("open") ? closeMenu() : openMenu();
  });

  overlay.addEventListener("click", closeMenu);

  sidebar.addEventListener("click", (e) => {
    const el = e.target;
    if (el && (el.tagName === "A" || el.closest("a"))) closeMenu();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && sidebar.classList.contains("open")) closeMenu();
  });

  console.log("Burger menu siap!");
});
