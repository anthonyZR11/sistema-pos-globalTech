$.validator.addMethod("validName", function (value, element) {
  return this.optional(element) || /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/.test(value);
}, "Solo se permiten letras y espacios.");

export const validateUser = {
  rules: {
    firstName: {
      required: true,
      validName: true,
      minlength: 2
    },
    lastName: {
      required: true,
      validName: true,
      minlength: 2
    },
    email: {
      required: true,
      email: true
    },
    filePhoto: {
      required: false,
      extension: "jpg|jpeg|png"
    }
  },
  messages: {
    firstName: {
      required: "Por favor, ingresa tu nombre.",
      validName: "Solo se permiten letras y espacios.",
      minlength: "El nombre debe tener al menos 2 caracteres."
    },
    lastName: {
      required: "Por favor, ingresa tu apellido.",
      validName: "Solo se permiten letras y espacios.",
      minlength: "El apellido debe tener al menos 2 caracteres."
    },
    email: {
      required: "Por favor, ingresa tu correo electrónico.",
      email: "Por favor, ingresa un correo válido."
    },
    filePhoto: {
      required: "Por favor, sube una foto.",
      accept: "Solo se permiten imagenes (jpg, png).",
      extension: "Solo se permiten imagenes (jpg, png)."
    }
  },
  errorElement: 'span',
  errorPlacement: function (error, element) {
    error.addClass('invalid-feedback');
    element.closest('.form-group').append(error);
  },
  highlight: function (element, errorClass, validClass) {
    $(element).addClass('is-invalid');
  },
  unhighlight: function (element, errorClass, validClass) {
    $(element).removeClass('is-invalid');
  }
}

export const validatePassword = {
  rules: {
    password: {
      required: true,
      minlength: 2
    },
    confirmPassword: {
      required: true,
      minlength: 2
    }
  },
  messages: {
    password: {
      required: "Por favor, ingresa tu contraseña.",
      minlength: "La contraseña debe tener al menos 2 caracteres."
    },
    confirmPassword: {
      required: "Por favor, confirma tu contraseña.",
      minlength: "La contraseña debe tener al menos 2 caracteres."
    }
  },
  errorElement: 'span',
  errorPlacement: function (error, element) {
    error.addClass('invalid-feedback');
    element.closest('.form-group').append(error);
  },
  highlight: function (element, errorClass, validClass) {
    $(element).addClass('is-invalid');
  },
  unhighlight: function (element, errorClass, validClass) {
    $(element).removeClass('is-invalid');
  }
}