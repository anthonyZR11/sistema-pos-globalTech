import { redeirectToLogin } from "./utils/utils.js";

$(function () {
  const navSidebar = document.querySelector('.nav-sidebar');
  const iconsArrows = navSidebar.querySelectorAll('.nav-item a > i:nth-of-type(2)');

  redeirectToLogin();

  $("#logout").click(function () {
    console.log("logout clicked");
    $.ajax({
      url: "/logout",
      type: "POST",
      dataType: "json",
      headers: {
        'Content-Type': 'application/json',  // Si usas CSRF en Laravel
      },
      success: function (response) {
        if (response.status === "success") {
          console.log("Logout successful!");
          // Redirect to the login page or another page
          window.location.href = "/login"; // Redirect to login page
        }
      },
      error: function (xhr, status, error) {
        console.error("Error signing out:", error);
      }
    });

  })
  
  // 2. Función para chequear altura y aplicar clase o lo que necesites
  function hideIconsArrowsInRezise(w) {
    if (w < 200) {
      // 3. Itera y alterna la clase 'fade-out'
      iconsArrows.forEach(icon => {
        icon.classList.add('fade-out');
      });
    } else {
      iconsArrows.forEach(icon => {
        icon.classList.remove('fade-out');
      });
    }
  }

  // 3. Crea el observer y observa solo ese elemento
  if ('ResizeObserver' in window) {
    const ro = new ResizeObserver(entries => {
      for (let entry of entries) {
        hideIconsArrowsInRezise(entry.contentRect.width);
      }
    });
    ro.observe(navSidebar);
  } else {
    // Fallback mínimo: comprueba cada 300ms
    let últimaAlt = miDiv.getBoundingClientRect().width;
    setInterval(() => {
      const w = navSidebar.getBoundingClientRect().width;
      if (w !== últimaAlt) {
        últimaAlt = w;
        hideIconsArrowsInRezise(w);
      }
    }, 100);
  }

  $.ajax({
    url: "/api/summary",
    type: "GET",
    dataType: "json",
    success: function (response) {
      if (response.status === "success") {
        console.log("Summary data:", response.data);
        $('#total-sells').text(" S/. " + response.data.total_sells);
        $('#new-orders').text(response.data.total_orders);
        $('#user-registrations').text(response.data.total_users);
        $('#total-products').text(response.data.total_products);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error fetching summary data:", error);
    }
  });
});