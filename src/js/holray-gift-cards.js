if (document.querySelector(".holray-giftcard-voucher-form")) {
  document.querySelectorAll(".holray-giftcard-voucher-form").forEach((el) => {
    const $form = el;
    const $amountEl = $form.querySelector("#holray-gift-amount");
    const $options = $form.querySelectorAll(".holray-giftcard-voucher-amount-radio",);

    $options.forEach((e) => {
      e.addEventListener("change", (event) => {
        if (event.target.checked && $amountEl) {
          $amountEl.value = event.target.value;
        }
      });
    });

    if ($amountEl) {
      $amountEl.addEventListener('keyup', event => {
        $options.forEach(e => {
          if (e.value !== event.target.value) {
            e.checked = false;
          } else {
            e.checked = true;
          }
        })
      })
    }
  });
}
