<form>
  <div class="row">
    <div class="form-group col-6">
      <label for="exampleInputEmail1">Nombre de la empresa:</label>
      <input type="text" class="form-control" id="name" aria-describedby="emailHelp">
    </div>
    <div class="form-group col-6">
      <label for="exampleInputEmail1">Ruc:</label>
      <input type="text" class="form-control" id="name" aria-describedby="emailHelp">
    </div>
  </div>
  <div class="row">
    <div class="form-group col-6">
      <label for="exampleInputPassword1">Celular:</label>
      <input type="password" class="form-control" id="exampleInputPassword1">
    </div>
    <div class="form-group col-6">
      <label for="exampleInputPassword1">Telefono fijo:</label>
      <input type="password" class="form-control" id="exampleInputPassword1">
    </div>
  </div>
  <div class="row">
    <div class="form-group col-12">
      <label for="exampleInputPassword1">Dirección:</label>
      <input type="password" class="form-control" id="exampleInputPassword1">
    </div>
  </div>
  <div class="text-center">
    <button type="submit" class="btn btn-primary">Guardar Empresa</button>
  </div>
</form>




    <!-- Lista de productos -->
    <div class="col-md-5 border rounded p-3">
      <h5>Productos</h5>
      <input
        type="text"
        id="searchProduct"
        class="form-control mb-3"
        placeholder="Buscar producto..."
      />
      <div class="product-list list-group" id="productList" style="min-height: 250px;">
        <!-- Aquí se cargan los productos dinámicamente -->
        <button class="list-group-item list-group-item-action" data-id="1" data-name="Camiseta" data-price="25.00">
          Camiseta - S/ 25.00
        </button>
        <button class="list-group-item list-group-item-action" data-id="2" data-name="Pantalón" data-price="50.00">
          Pantalón - S/ 50.00
        </button>
        <button class="list-group-item list-group-item-action" data-id="3" data-name="Zapatos" data-price="100.00">
          Zapatos - S/ 100.00
        </button>
        <!-- Más productos -->
      </div>
    </div>

    <!-- Carrito de compras -->
    <div class="col-md-7 border rounded p-3 d-flex flex-column">
      <h5>Carrito</h5>
      <div class="cart-table table-responsive mb-3" style="flex: 1 1 auto;">
        <table class="table table-sm table-hover" id="cartTable">
          <thead class="thead-light">
            <tr>
              <th>Producto</th>
              <th>Cantidad</th>
              <th>Precio Unitario</th>
              <th>Subtotal</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <!-- Productos agregados -->
          </tbody>
        </table>
      </div>

      <!-- Totales -->
      <div class="d-flex justify-content-between align-items-center border-top pt-3">
        <h5>Total: S/ <span id="totalAmount">0.00</span></h5>
        <button class="btn btn-success btn-lg" id="btnCheckout">Finalizar Venta</button>
      </div>
    </div>
  </div>