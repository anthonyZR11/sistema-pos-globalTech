export const dismissModal = () => {
  $(document).on('click', '[data-dismiss="modal"]', function () {
    if (document.activeElement === this) {
      this.blur();
    }
  })
};

export const hideModal = (modal) => {
  modal.on('hide.bs.modal', function () {
    if (this.contains(document.activeElement)) {
      document.activeElement.blur();
    }
  })
};