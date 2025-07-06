import { validateUser, validatePassword } from "./utils/formUserValidation.js";
import { dismissModal, hideModal } from "./utils/modalUtil.js";
import { DEFAULT_IMAGE_USER_URL } from "./utils/utils.js";

$(function () {


  $('[data-toggle="tooltip"]').tooltip()


  const formUser = $("#formUser");
  const formPassword = $("#formPassword");
  const filePhoto = $("#filePhoto");
  const imagePreview = $("#imagePreview");
  const saveUser = $("#saveUser");
  const savePassword = $("#savePassword");
  const modalUser = $("#modalUser");
  
  const tableUser = $("#tableUser").DataTable({
    response: false,
    autoWidth: false,
    scrollX: true,
    // B = buttons, f = filtering, r = processing, t = table, i = information, p = pagination
    dom: '<"row"<"col"B><"col"f>>rt<"row"<"col"i><"col"p>>',
    ajax: {
      url: "/api/users",
      type: "GET",
      dataSrc: ""
    },
    columns: [
      { "data": "id" },
      { "data": "firstName" },
      { "data": "lastName" },
      { "data": "email" },
      {
        data: "roles",
        render: function (data, type, row) {
          if (!data || data.length === 0) {
            return "Sin rol asignado";
          }
          return data.name

        }
      },
      {
        "data": "photo",
        render: function (data, type, row) {
          return `<img 
            src=${data || "https://res.cloudinary.com/djiqe93ak/image/upload/v1747278061/234243224242.avif"}
            alt="User Photo"
            class="img-circle img-size-32 mr-2">`;
        }
      },
      {
        "data": "status",
        render: function (data, type, row) {
          return data
            ? '<span class="badge badge-success">Activo</span>'
            : '<span class="badge badge-danger">Inactivo</span>';
        }
      },
      { "data": "created_at"},
      {
        "data": null,
        render: function (data, type, row) {
          const backgrounColorStatus = row.status ? "bg-success" : "bg-danger";
          const iconStatus = row.status ? "fa-toggle-on" : "fa-toggle-off";
          const titleStatus = row.status ? "Desactivar" : "Activar";

          return `
          <div class="d-flex align-items-center button-group-table-style">
            <button type="button" class="btn btn-sm btn-warning d-flex button-table-style btnEditar" data-toggle="modal" data-target="#modalUser" title="Editar">
                <i class="fas fa-edit"></i>
            </button>
            <button type="button" class="btn btn-sm ${backgrounColorStatus} d-flex button-table-style btnChangeStatus" data-toggle="tooltip" title="${titleStatus}">
                <i class="fas ${iconStatus}"></i>
            </button>
            <button type="button" class="btn btn-sm btn-info d-flex button-table-style btnChangePassword" data-toggle="modal" data-target="#modalChangePassword" data-toggle="tooltip" title="Cambiar contraseña">
                <i class="fas fa-key"></i>
            </button>
            <button type="button" class="btn btn-sm btn-danger d-flex button-table-style btnDeleteUser" data-toggle="tooltip" title="Eliminar">
                <i class="far fa-trash-alt"></i>
            </button>
            
          </div>
          `;
        }
      }
    ],
    columnDefs: [
      {
        targets: '_all',
        className: 'text-center align-middle'
      },
      {
        targets: 7,
        width: '150px',
      }
    ],
    buttons: [
      {
        text: "Nuevo",
        className: "btn btn-primary",
        id: "newUser",
        action: function () {
          formUser[0].reset();
          imagePreview.attr("src", "https://res.cloudinary.com/djiqe93ak/image/upload/v1747278061/234243224242.avif");
          saveUser.data("userId", null);
        },
        attr: {
          'data-toggle': 'modal',
          'data-target': '#modalUser'
        }
      }
    ],
    drawCallback: function () {
      // Inicializa tooltips para los elementos renderizados
      $('[data-toggle="tooltip"]').tooltip();
      $('[title]').tooltip();
    }
  });

  formUser.validate(validateUser);
  formPassword.validate(validatePassword);

  filePhoto.change(function (e) {
    const file = e.target.files[0];
    const reader = new FileReader();

    reader.onload = function (event) {
      imagePreview.attr("src", event.target.result);
    };

    (file)
      ? reader.readAsDataURL(file)
      : imagePreview.attr("src", DEFAULT_IMAGE_USER_URL);
  }
  );

  saveUser.click(function () {
    const formData = new FormData(formUser[0]);
    const userId = $(this).data("userId") ?? null;
    const url = !userId ? "/api/users" : `/api/users/${userId}`;

    userId ? formData.append("userId", userId) : null

    if (formUser.valid()) {
      $.ajax({
        type: "POST",
        url,
        dataType: "json",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
          if (response.status === "success") {
            tableUser.ajax.reload();
            alert(response.message);
            modalUser.modal("hide");
          } else {
            alert(response.message);
          }
        },
        error: function (error) {
          console.error("Ocurrió un error al crear el usuario.");
        }
      });
    }
  });

  savePassword.click(function () {
    const userId = $(this).data("userId") ?? null;

    if (formPassword.valid()) {
      $.ajax({
        type: "PUT",
        url: `/api/users/${userId}/change-password`,
        dataType: "json",
        contentType: "application/json",
        data: JSON.stringify({
          password: $('#password').val(),
          confirmPassword: $('#confirmPassword').val()
        }),
        processData: false,
        contentType: false,
        success: function (response) {
          if (response.status === "success") {
            tableUser.ajax.reload();
            alert(response.message);
            modalUser.modal("hide");
          } else {
            alert(response.message);
          }
        },
        error: function (error) {
          console.error("Ocurrió un error al crear el usuario.");
        }
      });
    }
  });

  $(document).on("click", ".btnEditar", function () {
    let tr = $(this).closest('tr')
    let row = tableUser.row(tr);

    if (!row.data()) {
      tr = tr.prev(); // fila anterior, que debería ser la fila padre
      row = tableUser.row(tr);
    }

    const data = row.data();

    saveUser.data("userId", data.id);
    imagePreview.attr("src", data.photo || DEFAULT_IMAGE_USER_URL);

    $('#firstName').val(data.firstName);
    $('#lastName').val(data.lastName);
    $('#email').val(data.email);
  });

  $(document).on("click", ".btnChangeStatus", function () {
    let tr = $(this).closest('tr')
    let row = tableUser.row(tr);

    if (!row.data()) {
      tr = tr.prev(); // fila anterior, que debería ser la fila padre
      row = tableUser.row(tr);
    }

    const data = row.data();
    const status = data.status ? 0 : 1;

    confirm(`¿Estás seguro de que deseas cambiar el estado del usuario ${data.id}?`) && $.ajax({
      type: "PATCH",
      url: `/api/users/${row.data().id}/change-status`,
      dataType: "json",
      data: JSON.stringify({
        status
      }),
      success: function (response) {
        if (response.status === "success") {
          tableUser.ajax.reload();
          alert(response.message);
        } else {
          alert(response.message);
        }
      },
      error: function (error) {
        console.error("Ocurrió un error al eliminar el usuario.");
      }
    });
  });

  $(document).on("click", ".btnDeleteUser", function () {
    let tr = $(this).closest('tr')
    let row = tableUser.row(tr);

    if (!row.data()) {
      tr = tr.prev(); // fila anterior, que debería ser la fila padre
      row = tableUser.row(tr);
    }

    const data = row.data();

    confirm(`¿Estás seguro de que deseas eliminar el usuario ${data.id}?`) && $.ajax({
      type: "DELETE",
      url: `/api/users/${row.data().id}`,
      dataType: "json",
      success: function (response) {
        if (response.status === "success") {
          tableUser.ajax.reload();
          alert(response.message);
        } else {
          alert(response.message);
        }
      },
      error: function (error) {
        console.error("Ocurrió un error al eliminar el usuario.");
      }
    });
  });

  $(document).on("click", ".btnChangePassword", function () {
    let tr = $(this).closest('tr')
    let row = tableUser.row(tr);

    if (!row.data()) {
      tr = tr.prev(); // fila anterior, que debería ser la fila padre
      row = tableUser.row(tr);
    }

    const data = row.data();
    savePassword.data("userId", data.id);
  });

  dismissModal()
  hideModal(modalUser)
});