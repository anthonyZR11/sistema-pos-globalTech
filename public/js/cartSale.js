$(function () {
  const productList = $("#productList")
  const searchProduct = $("#searchProduct")
  const btnCheckout = $("#btnCheckout")
  const subtotalAmount = $("#subtotalAmount")
  const igvAmount = $("#igvAmount")
  const totalAmount = $("#totalAmount")

  const tableCart = $("#tableCart").DataTable({
    ordering: false,
    responsive: true,
    autoWidth: false,
    dom: "",
    columns: [
      { data: "id", visible: false },
      { data: 'name', title: 'Producto' },
      {
        data: 'quantity',
        title: 'Cantidad',
        render: function (data, type, row) {
          return `
          <div class="input-group quantity-control" style="max-width: 120px;">
            <div class="input-group-prepend">
              <button class="btn btn-outline-primary btn-decrement" type="button">−</button>
            </div>
            <input type="text" class="form-control text-center input-qty" value="${data}" readonly>
            <div class="input-group-append">
              <button class="btn btn-outline-primary btn-increment" type="button">+</button>
            </div>
          </div>
        `;
        }
      },
      { data: 'price', title: 'Precio' },
      { data: 'subtotal', title: 'Subtotal' },
      { data: 'stock', visible: false },
      {
        data: null,
        title: 'Acciones',
        render: function () {
          return '<button class="btn btn-danger btn-sm btn-remove">Eliminar</button>'
        }
      }
    ]
  })

  const getAllProducts = () => {
    $.ajax({
      url: "/api/products",
      type: "GET",
      dataType: "json",
      success: function (data) {
        let products = ""
        productList.empty()

        data.forEach((product) => {
          products += `<div class="card shadow-sm mb-3">
              <div class="d-flex justify-content-between align-items-center" style="padding: 1rem;">
              <div>
                <h6 class="card-title mb-1">${product.name}</h6>
                <p class="card-text text-muted mb-0">S/ ${product.price_base}</p>
              </div>
              <div class="d-flex align-items-center">
                <span class="badge badge-success mr-3">Stock: ${product.stock}</span>
                <button class="btn btn-primary btn-sm btn-add-product"
                  data-id="${product.id}"
                  data-name="${product.name}"
                  data-price="${product.price_base}"
                  data-stock="${product.stock}">Agregar</button>
              </div>
            </div>
          </div>`
        })

        productList.append(products)
      },
      error: function (error) {
        console.error("Error fetching products:", error)
      },
    })
  }

  function searchProducts() {
    const value = searchProduct.val().toLowerCase()
    let countProducts = 0

    productList.find(".card").filter(function () {
      $(this).toggle($(this).find(".card-title").text().toLowerCase().indexOf(value) > -1)

      if ($(this).css("display") === "none") {
        countProducts++
      }
    })

    if (countProducts === productList.find(".card").length && $(this).val() !== "") {
      if (productList.find(".alert").length === 0) {
        productList.append('<div class="alert alert-danger" role="alert">No se encontraron productos</div>')
      }
    } else {
      productList.find(".alert").remove()
    }
  }

  function updateQuantity(e) {
    let typeIncrement = $(e.currentTarget).hasClass("btn-increment")
    const row = tableCart.row($(e.currentTarget).closest("tr"))
    const data = row.data()
    const quantityInput = $(e.currentTarget).closest(".input-group").find(".input-qty")
    let currentQuantity = parseInt(quantityInput.val()) || 1

    typeIncrement ? currentQuantity++ : currentQuantity--

    if (currentQuantity < 1) currentQuantity = 1

    if (currentQuantity > data.stock) {
      alert("No hay suficiente stock")
      currentQuantity = data.stock
    }


    data.quantity = currentQuantity
    data.subtotal = parseFloat(data.price * data.quantity).toFixed(2)
    row.data(data).invalidate().draw(false);

    updateTotal()

  }

  function updateTotal() {
    const products = tableCart.rows().data().toArray();
    let subtotal = 0
    let igv = 0
    let total = 0

    products.forEach((product) => {
      console.log(product.subtotal);
      total = total + parseFloat(product.subtotal)
      console.log(total);
    })

    subtotal = total / 1.18
    igv = total - subtotal

    subtotalAmount.text(parseFloat(subtotal).toFixed(2))
    igvAmount.text(parseFloat(igv).toFixed(2))
    totalAmount.text(parseFloat(total).toFixed(2))
  }

  function removeProduct(e) {
    const row = tableCart.row($(e.currentTarget).closest("tr"))
    const confirmDelete = confirm("Estas seguro de borrar el prducto")

    if (confirmDelete) {
      row.remove().draw(false);
      updateTotal();
    }
  }



  $(document).on("click", ".btn-add-product", function (e) {
    e.preventDefault()


    const id = $(this).data("id")
    const name = $(this).data("name")
    const price = $(this).data("price")
    const stock = $(this).data("stock")

    if (tableCart.rows().data().toArray().some(row => row.id === id)) {
      alert("El producto ya fue agregado al carrito")
      return
    }

    tableCart.row.add({
      id: id,
      name,
      quantity: 1,
      price,
      subtotal: parseFloat(price * 1).toFixed(2),
      stock
    }).draw(false)
    updateTotal()
  })
  $(document).on("click", ".btn-increment", updateQuantity)
  $(document).on("click", ".btn-decrement", updateQuantity)
  $(document).on("click", ".btn-remove", removeProduct)

  btnCheckout.on("click", function () {
    const products = tableCart.rows().data().toArray();

    if (products.length <= 0) return alert("No se puede procesar la venta sin productos")

    $.ajax({
      url: "/api/orders",
      type: "POST",
      dataType: "json",
      contentType: "application/json",
      data: JSON.stringify({ products }),
      success: function (data) {
        alert(data.message)
        tableCart.clear().draw(false);
        subtotalAmount.text("0.00")
        igvAmount.text("0.00")
        totalAmount.text("0.00")
        getAllProducts()
      },
      error: function (error) {
        console.error("Error processing sale:", error)
      }
    })
  })
  searchProduct.on("keyup", searchProducts)
  searchProduct.on('search', searchProducts);

  getAllProducts()
})


