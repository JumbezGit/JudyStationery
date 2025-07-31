// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
  'use strict'
  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')
  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()

function restrictInput(event) {
  const input = event.target;
  input.value = input.value.replace(/\D/g, '');
}

const input = document.getElementById('myInput');
const error = document.getElementById('error');

input.addEventListener('input', function () {
  if (isNaN(input.value) || input.value < 1) {
    input.value = "";
    error.style.display = 'block';
  } else {
    error.style.display = 'none';
  }

});

const input2 = document.getElementById('myInput2');
const error2 = document.getElementById('error2');

input2.addEventListener('input', function () {
  if (isNaN(input2.value) || input2.value < 1) {
    input2.value = "";
    error2.style.display = 'block';
  } else {
    error2.style.display = 'none';
  }

});

const input3 = document.getElementById('myInput3');
const error3 = document.getElementById('error3');

input3.addEventListener('input', function () {
  if (isNaN(input3.value) || input3.value < 1) {
    input3.value = "";
    error3.style.display = 'block';
  } else {
    error3.style.display = 'none';
  }

});


