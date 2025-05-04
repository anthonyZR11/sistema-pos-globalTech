<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="index3.html" class="brand-link">
    <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="dist/img/<?=$data["user"]["photo"] ?>-128x128.jpg" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= $data["user"]["fullName"]?></a>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">

    <?php
// 1. Agrupar correctamente todos los elementos por parent_id
$groupedViews = [];
foreach ($data["views"] as $viewData) {
    $parentId = $viewData['parent_id'] ?? 0; // Usamos 0 para los items raíz
    $groupedViews[$parentId][] = $viewData;
}

// 2. Función para renderizar items recursivamente
function renderMenuItems($items, $groupedViews, $level = 0) {
    foreach ($items as $item) {
        $hasChildren = !empty($groupedViews[$item['id']]);
        $isActive = isCurrentPage($item['file'] ?? '#');
        
        echo '<li class="nav-item">'; // menu-open si tiene hijos
        echo '<a href="' . ($item['file'] ?? '#') . '" class="nav-link' . ($isActive ? ' active' : '') . '">';
        echo '<i class="nav-icon ' . ($item['class'] ?? '') . ' ' . ($item['icon'] ?? '') . '"></i>';
        echo '<p>' . htmlspecialchars($item['name']) . '</p>';
        
        
        if ($hasChildren) {
            echo '<i class="right fas fa-angle-left"></i>';
        }
        echo '</a>';
        
        if ($hasChildren) {
            echo '<ul class="nav nav-treeview">';
            renderMenuItems($groupedViews[$item['id']], $groupedViews, $level + 1);
            echo '</ul>';
        }
        
        echo '</li>';
    }
}

// 3. Función auxiliar para detectar página actual
function isCurrentPage($url) {
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $comparePath = parse_url($url, PHP_URL_PATH);
    return $currentPath === $comparePath;
}
?>

      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <?php 
    // 5. Renderizar todos los menús principales (parent_id = 0 o null)
    if (!empty($groupedViews[0])) {
        renderMenuItems($groupedViews[0], $groupedViews);
    }
    ?>
        
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>