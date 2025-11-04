document.addEventListener("DOMContentLoaded", () => {
    const burger = document.getElementById("adminBurger");
    const sidebar = document.getElementById("adminSidebar");
  
    if (!burger || !sidebar) return;
  
    burger.addEventListener("click", () => {
      burger.classList.toggle("open");
      sidebar.classList.toggle("open");
    });
  
    // Tutup sidebar jika klik menu (opsional)
    sidebar.addEventListener("click", (e) => {
      if (e.target.tagName === "A") {
        burger.classList.remove("open");
        sidebar.classList.remove("open");
      }
    });
  });
  