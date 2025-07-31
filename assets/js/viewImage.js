    function displayImage() {
    var selectBox = document.getElementById("imageSelector");
    var selectedValue = selectBox.options[selectBox.selectedIndex].value;
    var imageElement = document.getElementById("selectedImage");
    // Send selectedValue to PHP to fetch image path from database
    fetch('../assets/img/stationary/' + selectedValue + '.JPG')
    .then(response => response.text())
    .then(data => {
        imageElement.src = '../assets/img/stationary/' + selectedValue + '.JPG'; // Set the image source returned by PHP
    })
    .catch(error => {
        // imageElement.src = '../assets/img/stationeries/' 
        console.error('Error:', error);
    });
}
function displayImage2() {
    var selectBox = document.getElementById("imageSelector");
    var selectedValue = selectBox.options[selectBox.selectedIndex].value;
    var imageElement = document.getElementById("selectedImage");
    // Send selectedValue to PHP to fetch image path from database
    fetch('../assets/img/snacks/' + selectedValue + '.JPG')
    .then(response => response.text())
    .then(data => {
        imageElement.src = '../assets/img/snacks/' + selectedValue + '.JPG'; // Set the image source returned by PHP
    })
    .catch(error => {
        // imageElement.src = '../assets/img/stationeries/' 
        console.error('Error:', error);
    });
}