 //CONTROLADOR MENÚ DESPLEGABLE
 $(document).ready(function() {
    var dropdownBtn = $("#dropdown-btn");
    var dropdownMenu = $("#dropdown-menu");
  
    dropdownBtn.click(function() {
      dropdownMenu.toggle(); // Alternar la visibilidad del menú
    });
  
    // Cierra el menú si se hace clic fuera de él
    $(document).click(function(event) {
      if (!$(event.target).closest('.dropdown').length) {
        dropdownMenu.hide();
      }
    });
  });