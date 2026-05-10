function checkCartAmount(formId) {
    let box = document.querySelector("#" + formId + " input[name='amount']");
    let num = parseInt(box.value);

    if (isNaN(num) || num < 1 || num > 9) {
        alert("Quantity should be between 1 and 9.");
        return false;
    }

    return true;
}

function askBeforeOrder() {
    return confirm("Place this order now?");
}
