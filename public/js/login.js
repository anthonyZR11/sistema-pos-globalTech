document.addEventListener("DOMContentLoaded", function () {
  const loginForm = $("#loginForm");
  const ingressButton = $("#ingressButton");
  const emailInput = $("#email");
  const passwordInput = $("#password");



    loginForm.validate({
      rules: {
        email: {
          required: true,
          email: true,
        },
        password: {
          required: true,
          minlength: 5
        }
      },
      messages: {
        email: {
          required: "Please enter a email address",
          email: "Please enter a valid email address"
        },
        password: {
          required: "Please provide a password",
          minlength: "Your password must be at least 5 characters long"
        }
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.input-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      },

      submitHandler: function (event) {
        console.log(event);
        
        // If the form is valid, submit it via AJAX
        console.log("Form is valid, submitting via AJAX");
        
        $.ajax({
          type: "POST",
          url: "api/login",
          dataType: "json",
          data: {
            email: emailInput.val(),
            password: passwordInput.val()
          },
          success: function (response) {
            // console.log(response);
            if (response.status === "success") {
              // Redirect to the dashboard or another page
              console.log("Login successful!");
              
              window.location.href = "/home";
            } else {
              // Show an error message
              alert(response.message);
            }
            
          },
          error: function (xhr, status, error) {
            console.error("Error during login:", xhr.responseJSON);
            alert(xhr.responseJSON.error);
            console.error("Error during login:", error);
            
          }
        });
      }
    });

     // Ejecutar la validación del formulario
    //  loginForm.submit(); 
  })