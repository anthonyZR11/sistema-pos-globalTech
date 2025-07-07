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

  $.when(
    $.ajax({
      url: "/api/summary",
      type: "GET",
      dataType: "json"
    }),
    $.ajax({
      url: "/api/summary-products",
      type: "GET",
      dataType: "json"
    }),
    $.ajax({
      url: "/api/summary-users",
      type: "GET",
      dataType: "json"
    })
  ).done(function (summaryResp, productsResp, usersResp) {
    // Las respuestas vienen en arrays: [data, textStatus, jqXHR]
    const summary = summaryResp[0];
    const products = productsResp[0];
    const users = usersResp[0];

    console.log(products);
    

    renderSummary(summary.data);
    renderProducts(products.data);
    renderUsers(users.data);

    console.log("Resumen:", summary);
    console.log("Productos:", products);
    console.log("Usuarios:", users);
  }).fail(function () {
    console.error("Alguna de las llamadas falló.");
  });

  const renderSummary = (data) => {
    $('#total-sells').text(" S/. " + data.total_sells);
    $('#new-orders').text(data.total_orders);
    $('#user-registrations').text(data.total_users);
    $('#total-products').text(data.total_products);
  }

  const renderProducts = (data) => {
    const tableSummaryProducts = $('#tableSummaryProducts tbody');
    tableSummaryProducts.empty(); // Limpiar tabla existente

    data.forEach(product => {
      const row = `
        <tr>
          <td>${product.name}</td>
          <td>S/. ${product.price_base}</td>
          <td>${product.quantity}</td>
          <td>S/. ${product.total}</td>
        </tr>
      `;
      tableSummaryProducts.append(row);
    });
  }
  const renderUsers = (data) => {
    const tableSummaryUsers = $('#tableSummaryUsers tbody');
    tableSummaryUsers.empty(); // Limpiar tabla existente

    data.forEach(user => {
      const row = `
        <tr>
          <td>${user.fullName}</td>
          <td>${user.quantity}</td>
          <td>S/. ${user.total}</td>
        </tr>
      `;
      tableSummaryUsers.append(row);
    });
  }
});