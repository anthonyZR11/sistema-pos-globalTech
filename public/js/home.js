$(function() { 
  $("#logout").click(function() {
    console.log("logout clicked");
    $.ajax({
      url: "/logout",
      type: "POST",
      dataType: "json",
      headers: {
        'Content-Type': 'application/json',  // Si usas CSRF en Laravel
    },
      success: function(response) {
        if(response.status === "success") {
          console.log("Logout successful!");
          // Redirect to the login page or another page
          window.location.href = "/login"; // Redirect to login page
        }
      },
      error: function(xhr, status, error) {
        console.error("Error signing out:", error);
      }
    });
    
  })
})