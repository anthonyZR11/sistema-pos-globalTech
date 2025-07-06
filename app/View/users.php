<div class="row" bis_skin_checked="1">
  <div class="col-12" bis_skin_checked="1">
    <div class="card" bis_skin_checked="1">
      <!-- /.card-header -->
      <div class="card-body" bis_skin_checked="1">
        <div id="example1_wrapper" bis_skin_checked="1">
          <div class="row" bis_skin_checked="1">
            <div class="col-sm-12" bis_skin_checked="1">
              <table id="tableUser" class="table table-bordered table-striped" style="width:1100px">
                <thead>
                  <tr>
                    <th>Id</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Foto</th>
                    <th>Estado</th>
                    <th>Fecha de registro</th>
                    <th>Opciones</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>

<div class="modal fade" id="modalUser" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">Crear usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form id="formUser">
          <div class="card-body">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="firstName">Nombres</label>
                <input type="text" name="firstName" class="form-control" id="firstName" placeholder="Nombres">
              </div>
              <div class="form-group col-md-6">
                <label for="lastName">Apellidos</label>
                <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Apellidos">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-12">
                <label for="email">Correo</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Correo">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-7">
                <label for="filePhoto" class="form-label">Foto del usuario</label>
                <input class="form-control" type="file" name="filePhoto" id="filePhoto" multiple />
              </div>
              <div class="form-group col-5">
                <figure class="avatar">
                  <img src="https://res.cloudinary.com/djiqe93ak/image/upload/v1747278061/234243224242.avif" id="imagePreview" alt="image user">
                </figure>
              </div>

            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="saveUser">Guardar</button>
      </div>
    </div>
  </div>


  <!-- <div class="btn-group" bis_skin_checked="1">
              <button type="button" class="btn btn-sm btn-info dropdown-toggle dropdown-icon d-flex button-table-style" data-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-ellipsis-v"></i>
              </button>
              <div class="dropdown-menu" role="menu" bis_skin_checked="1" style="">
                <a class="dropdown-item btnEditar" href="#" data-toggle="modal" data-target="#modalUser">Editar</a>
                <a class="dropdown-item" href="#">Desactivar</a>
              </div>
            </div> -->
</div>
<div class="modal fade" id="modalChangePassword" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">Cambiar contraseña</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <form id="formPassword">
          <div class="card-body">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="firstName">Nueva contraseña</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="**********">
              </div>
              <div class="form-group col-md-12">
                <label for="firstName">Confirmar contraseña</label>
                <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" placeholder="**********">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="savePassword">Guardar</button>
      </div>
    </div>
  </div>
</div>