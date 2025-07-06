import { Toast } from "./utils/utils.js";

$(function () {
  const modalProduct = $('#modalProduct');
  const formProduct = $('#formProduct');
  const saveProduct = $('#saveProduct');

  const tableProduct = $('#tableProduct').DataTable({
    ajax: {
      url: "/api/get-all-products",
      type: "GET",
      dataSrc: ""
    },
    ordering: false,
    responsive: true,
    autoWidth: false,

    dom: "ltp",
    columns: [
      { data: 'id', },
      { data: 'name' },
      {
        data: 'category',
        render: function (data) {
          return data ? data.name : 'Sin categoría';
        }
      },
      {
        data: 'category',
        render: function (data) {
          return data ? data.name : 'Sin categoría';
        }
      },
      {
        data: 'brand',
        render: function (data) {
          return data ? data.name : 'Sin marca';
        }
      },
      { data: 'price_base' },
      { data: 'stock' },
      {
        data: null,
        title: 'Acciones',
        render: function () {
          return `<button class="btn btn-warning btn-editar btn-sm" data-toggle="modal" data-target="#modalProduct"><i class="fas fa-edit"></i></button>
          <button class="btn btn-danger btn-eliminar btn-sm"><i class="far fa-trash-alt"></i></button>`;
        }
      }
    ]
  });

  formProduct.on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const productId = saveProduct.data("productId") ?? null;
    const url = !productId ? "/api/products" : `/api/products/${productId}`;

    productId ? formData.append("productId", productId) : null;

    $.ajax({
      url,
      type: 'POST',
      data: formData,
      processData: false,  // No proceses los datos (porque es FormData)
      contentType: false,
      dataType: 'json',
      success: function (response) {        
        if (response.status === 'success') {
          modalProduct.modal('hide');
          tableProduct.ajax.reload();
          formProduct[0].reset();
        }
        Toast.fire({
          icon: response.status,
          title: response.message
        });
      },
      error: function (xhr, status, error) {
        Toast.fire({
          icon: error.status,
          title: error.message
        });
      }
    });
  });

  $('#btnAddProduct').on('click', function () {
    modalProduct.modal('show');
    formProduct[0].reset();
    $('#selectBrand').prop('disabled', true);
    $('#selectSubcategory').prop('disabled', true);
  });

  tableProduct.on('click', '.btn-editar', async function () {
    const data = tableProduct.row($(this).parents('tr')).data();

    console.log(data.id);

    saveProduct.data("productId", data.id);

    formProduct.find('input[name="id"]').val(data.id);
    formProduct.find('input[name="name"]').val(data.name);
    formProduct.find('input[name="price_base"]').val(data.price_base);
    formProduct.find('input[name="stock"]').val(data.stock);


    await getAllSubCategories(data.category.id);
    await getAllBrands(data.sub_category_id);

    $('#selectSubcategory').prop('disabled', false);
    $('#selectBrand').prop('disabled', false);

    // Para selects
    formProduct.find('select[name="category_id"]').val(data.category_id);
    formProduct.find('select[name="sub_category_id"]').val(data.sub_category_id);
    formProduct.find('select[name="brand_id"]').val(data.brand?.id);
  });

  $('#selectCategory').on('change', function () {
    const categoryId = $(this).val();
    $('#selectSubcategory').prop('disabled', !categoryId);
    $('#selectSubcategory').empty();
    if (categoryId) {
      getAllSubCategories(categoryId);
    }
  });

  $('#selectSubcategory').on('change', function () {
    const categoryId = $(this).val();
    $('#selectBrand').prop('disabled', !categoryId);
    $('#selectBrand').empty();
    if (categoryId) {
      getAllBrands(categoryId);
    }
  })

  const getAllCategories = () => {
    $.ajax({
      url: "/api/categories",
      type: "GET",
      dataType: "json",
      success: function (data) {
        const selectCategory = $('#selectCategory');
        data.forEach(category => {
          selectCategory.append(new Option(category.name, category.id));
        });
      },
      error: function (xhr, status, error) {
        alert("Error al cargar las categorías: " + error);
      }
    });
  }

  const getAllSubCategories = (categoryId) => {
    return $.ajax({
      url: `/api/categories/${categoryId}/subcategories`,
      type: "GET",
      dataType: "json",
    }).then(function (data) {
      const selectSubcategory = $('#selectSubcategory');
      selectSubcategory.empty(); // Limpia antes de llenar
      selectSubcategory.append(new Option("Seleccione una subcategoría", ""));
      data.forEach(category => {
        selectSubcategory.append(new Option(category.name, category.id));
      });
    }).catch(function (xhr, status, error) {
      alert("Error al cargar las categorías: " + error);
    });
  };

  const getAllBrands = (categoryId) => {
    return $.ajax({
      url: `/api/brands/categories/${categoryId}`,
      type: "GET",
      dataType: "json",
    }).then(function (data) {
      const selectBrand = $('#selectBrand');
      selectBrand.append(new Option("Seleccione una marca", ""));
      data.forEach(brand => {
        selectBrand.append(new Option(brand.name, brand.id));
      });
    }).catch(function (xhr, status, error) {
      alert("Error al cargar las categorías: " + error);
    });
  };

  getAllCategories()
})