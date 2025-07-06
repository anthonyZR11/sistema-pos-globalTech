$(function () {

  let viewSelected = [];
  $.ajax({
    url: "/api/roles",
    type: "GET",
    dataType: "json",
    success: function (response) {
      if (response.status === "success") {
        $('#selectRole').each(function () {
          $(this).empty();
          $(this).append('<option value="">Selecciona un rol</option>');
          $.each(response.data, function (index, role) {
            $(this).append('<option value="' + role.id + '">' + role.name + '</option>');
          }.bind(this));
        });
      } else {
        console.error("Error fetching roles:", response.message);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error fetching roles:", error);
    }
  });

  function loadTreeData(selectedRole, callback) {
    if (!selectedRole) {
      viewSelected = [];
      callback([]);
      return;
    }
    $.ajax({
      url: "/api/roles/views",
      dataType: "json",
      success: function (data) {
        if (data.status === "success") {
          let allViews = [];
          const rolesData = data.data;

          rolesData.forEach(role => {
            if (role.id == selectedRole) {
              viewSelected = role.views || [];
            }
            allViews = allViews.concat(role.views || []);
          });

          // Filtrar vistas únicas
          const uniqueViewsMap = new Map();
          allViews.forEach(view => {
            if (!uniqueViewsMap.has(view.id)) {
              uniqueViewsMap.set(view.id, view);
            }
          });

          const uniqueViews = Array.from(uniqueViewsMap.values());

          const views = uniqueViews.map(view => ({
            id: view.id,
            text: view.name,
            parent: view.parent_id ?? "#",
            state: {
              opened: false              // 👈 esto lo mantiene cerrado al iniciar
            }
          }));

          callback(views);
        } else {
          viewSelected = [];
          callback([]);
        }
      },
      error: function () {
        viewSelected = [];
        callback([]);
      }
    });
  }



  // 6 create an instance when the DOM is ready
  $('#jstree').jstree({
    'core': {
      'check_callback': true,
      'data': function (obj, callback) {
        const selectedRole = $('#selectRole').val();

        loadTreeData(selectedRole, callback);
      }
    },
    "plugins": ["dnd", "checkbox"],
    "checkbox": {
      "three_state": false,
      // "cascade": "none"
    }
  });

  // 8 interact with the tree - either way is OK
  $('button').on('click', function () {
    var tree = $('#jstree').jstree(true);
    var selectedNodes = tree.get_selected();

    const fullNodeList = []
    selectedNodes.forEach(function (id) {
      const views = tree.get_node(id);
      fullNodeList.push(views.id);
      if (views.parent !== "#" && fullNodeList.indexOf(tree.get_node(views.parent).id) === -1) {
        fullNodeList.push(tree.get_node(views.parent).id);
      }
    });

    $.ajax({
      url: "/api/roles/views",
      type: "POST",
      data: JSON.stringify({
        role_id: $('#selectRole').val(),
        views: fullNodeList
      }),
      contentType: "application/json",
      success: function (response) {
        if (response.status === "success") {
          alert("Vistas asignadas correctamente al rol.");
        }
      },
      error: function (xhr, status, error) {
        console.error("Error assigning views:", error);
      }
    });
  });

  // Marca las vistas asignadas al rol después del refresh
  $('#jstree').on('loaded.jstree refresh.jstree', function () {
    const tree = $('#jstree').jstree(true);
    const nodes = tree.get_json('#', { flat: true });

    const idsToSelect = (viewSelected || []).map(view => view.id);
    tree.deselect_all();        // Limpia selección previa
    tree.select_node(idsToSelect);

    if (nodes.length === 0) {
      $('#jstree').hide();
      $('#emptyMessage').show();
    } else {
      $('#jstree').show();
      $('#emptyMessage').hide();
    }
    tree.close_all();
  });

  $('#selectRole').on('change', function () {
    $('#jstree').jstree(true).refresh();
  });
});