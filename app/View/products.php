<div class="row">

  <div class="col-12">
    <div class="text-right mb-2">
      <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalProduct" id="btnAddProduct">
        + Nuevo producto
      </button>
    </div>
    <div class="card shadow">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tableProduct" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Sub categoría</th>
                <th>Marca</th>
                <th>Precio (S/)</th>
                <th>Stock</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalProduct" tabindex="-1" role="dialog" aria-labelledby="modalCreateLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <form id="formProduct">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalCreateLabel">Nuevo Producto</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-12">
              <label for="name">Nombre</label>
              <input type="text" name="name" id="name" class="form-control" autocomplete="name" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="selectCategory">Categoría</label>
              <select name="category_id" id="selectCategory" class="form-control" required>
                <option value="">Seleccione categoría</option>
                <!-- Opciones dinámicas -->
              </select>
            </div>
            <div class="form-group col-md-4">
              <label for="selectSubcategory">Subcategoría</label>
              <select name="sub_category_id" id="selectSubcategory" class="form-control" required disabled>
                <option value="">Seleccione subcategoría</option>
                <!-- Opciones dinámicas -->
              </select>
            </div>
            <div class="form-group col-md-4">
              <label for="selectBrand">Marca</label>
              <select name="brand_id" id="selectBrand" class="form-control" required disabled>
                <option value="">Seleccione marca</option>
                <!-- Opciones dinámicas -->
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-3">
              <label for="price_base">Precio</label>
              <input type="number" name="price_base" id="price_base" class="form-control" min="0.01" step="0.01" required>
            </div>
            <div class="form-group col-md-3">
              <label for="stock">Stock</label>
              <input type="number" name="stock" id="stock" min="1" max="100" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancelar</button>
          <button class="btn btn-primary" type="submit" id="saveProduct">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>