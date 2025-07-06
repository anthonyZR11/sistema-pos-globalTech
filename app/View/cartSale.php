<div class="row">

  <!-- Productos -->
  <div class="col-md-5 border rounded p-3">
    <input
      type="search"
      id="searchProduct"
      class="form-control mb-4"
      placeholder="Buscar producto..."
      aria-label="Buscar producto" />
    <div class="product-list" id="productList" style="height: 270px; overflow-y: auto;">
      <!-- Más productos -->
    </div>
  </div>

  <!-- Carrito -->
  <div class="col-md-7 border rounded p-3 d-flex flex-column">
    <div class="cart-table table-responsive mb-3 flex-grow-1 shadow-sm border rounded"
      style="height: 270px;">
      <table
        class="table table-bordered table-striped"
        id="tableCart"
        aria-label="Tabla de productos en carrito">
        <thead class="thead-light">
          <tr>
            <th>id</th>
            <th>Producto</th>
            <th style="width: 100px;">Cantidad</th>
            <th>Precio Unitario</th>
            <th>Subtotal</th>
            <th>stock</th>
            <th style="width: 70px;">Acción</th>
          </tr>
        </thead>
        <tbody>
          <!-- Productos agregados -->
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center">
  <!-- Totales -->
  <div class="d-flex flex-column gap-2">
    <div class="d-flex justify-content-between">
      <strong class="pr-2">Subtotal: </strong> 
      <span> S/ <span id="subtotalAmount">0.00</span></span>
    </div>
    <div class="d-flex justify-content-between">
      <strong class="pr-2">IGV (18%):</strong> 
      <span> S/ <span id="igvAmount">0.00</span></span>
    </div>
    <div class="d-flex justify-content-between border-top pt-2 mt-2">
      <strong class="pr-2 fs-5">Total:</strong> 
      <h5> S/ <span id="totalAmount">0.00</span></h5>
    </div>
  </div>

  <!-- Botón -->
  <div>
    <button
      class="btn btn-success btn-lg shadow"
      id="btnCheckout"
      aria-label="Finalizar Venta">
      Finalizar Venta
    </button>
  </div>
</div>

  </div>
</div>