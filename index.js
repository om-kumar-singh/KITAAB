

// Get the update button
var updateBtn = document.getElementById("updateBtn");

// Get the modal
var modal = document.getElementById("myModal");

// Get the close button for the modal
var closeBtn = document.getElementsByClassName("close")[0];

// When the user clicks the update button, open the modal
updateBtn.onclick = function() {
    modal.style.display = "block";
}

// When the user clicks on the close button, close the modal
closeBtn.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Get the modal
var deleteModal = document.getElementById("deleteModal");

// Get the button that opens the modal
var deleteBtn = document.getElementById("deleteBtn");

// Get the <span> element that closes the modal
var closeModal = document.getElementsByClassName("close-modal")[0];

// When the user clicks the delete button, open the modal 
deleteBtn.onclick = function() {
    deleteModal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
closeModal.onclick = function() {
    deleteModal.style.display = "none";
}

// When the user clicks on the cancel button, close the modal
var cancelDeleteBtn = document.getElementById("cancelDeleteBtn");
cancelDeleteBtn.onclick = function() {
    deleteModal.style.display = "none";
}

// When the user clicks on the confirm delete button, redirect to the same page with confirmation
var confirmDeleteBtn = document.getElementById("confirmDeleteBtn");
confirmDeleteBtn.onclick = function() {
    window.location.href = "success.php?confirmDelete=true";
}






