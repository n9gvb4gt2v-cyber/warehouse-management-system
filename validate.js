function validateForm() {

    var pname = document.getElementById("pname").value;
    var quantity = document.getElementById("quantity").value;

    if (pname == "") {
        alert("Product name required");
        return false;
    }

    if (quantity == "" || isNaN(quantity)) {
        alert("Enter valid quantity");
        return false;
    }

    return true;
}