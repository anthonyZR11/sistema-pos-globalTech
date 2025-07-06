export const DEFAULT_IMAGE_USER_URL = 'https://res.cloudinary.com/djiqe93ak/image/upload/v1747278061/234243224242.avif' 

export const redeirectToLogin = () => {
  $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
    if (jqxhr.status === 401) {
      // Token expirado o no válido
      window.location.href = "/login";
    }
  });
}

export const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});
