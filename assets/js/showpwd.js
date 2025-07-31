function myFunction() {
    var x = document.getElementById("myInput0");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
function myFunction2() {
    var y = document.getElementById("myInput2");
    if (y.type === "password") {
        y.type = "text";
    } else {
        y.type = "password";
    }
}
function myFunctionOld() {
    var y = document.getElementById("old");
    if (y.type === "password") {
        y.type = "text";
    } else {
        y.type = "password";
    }
}
function myFunctionNew() {
    var y = document.getElementById("new");
    if (y.type === "password") {
        y.type = "text";
    } else {
        y.type = "password";
    }
}
function myFunctionNew2() {
    var y = document.getElementById("new2");
    if (y.type === "password") {
        y.type = "text";
    } else {
        y.type = "password";
    }
}

document.getElementById('inputField').addEventListener('input', function (event) {
    let value = event.target.value.replace(/\D/g, '');
    let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1-');
    event.target.value = formattedValue;
});