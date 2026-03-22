document.getElementById('title').addEventListener('keyup', function() {
    let msg = document.getElementById('titleMsg');
    if (this.value.length >= 3) {
        msg.textContent = "Correct";
        msg.style.color = "green";
    } else {
        msg.textContent = "Le titre doit contenir au moins 3 caractères.";
        msg.style.color = "red";
    }
});

document.getElementById('author').addEventListener('blur', function() {
    let msg = document.getElementById('authorMsg');
    let regex = /^[A-Za-z\s]{3,}$/;
    if (regex.test(this.value)) {
        msg.textContent = "Correct";
        msg.style.color = "green";
    } else {
        msg.textContent = "L'auteur doit contenir uniquement des lettres/espaces (min 3).";
        msg.style.color = "red";
    }
});

document.getElementById('publicationDate').addEventListener('change', function() {
    let msg = document.getElementById('dateMsg');
    let selectedDate = new Date(this.value);
    let today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate > today) {
        msg.textContent = "Correct";
        msg.style.color = "green";
    } else {
        msg.textContent = "La date doit être ultérieure à la date du jour.";
        msg.style.color = "red";
    }
});

let langRadios = document.querySelectorAll('input[name="language"]');
langRadios.forEach(radio => {
    radio.addEventListener('change', function() {
        let msg = document.getElementById('langMsg');
        if (this.value === 'FR') {
            msg.innerHTML = "Français 🇫🇷";
            msg.style.color = "green";
        } else if (this.value === 'AN') {
            msg.innerHTML = "Anglais 🇬🇧";
            msg.style.color = "blue";
        }
    });
});


function validerFormulaire() {
    let title = document.getElementById('title').value;
    let author = document.getElementById('author').value;
    let copies = document.getElementById('copies').value;
    
    if (title.length < 3 || !/^[A-Za-z\s]{3,}$/.test(author) || copies < 1) {
        alert("Erreur de saisie : Veuillez vérifier les champs selon les critères.");
    }
}


document.getElementById('addBookForm').addEventListener('submit', function(e) {
    let isValid = true;

    let title = document.getElementById('title').value;
    if (title.length < 3) isValid = false;

    let author = document.getElementById('author').value;
    if (!/^[A-Za-z\s]{3,}$/.test(author)) isValid = false;

    let dateInput = document.getElementById('publicationDate').value;
    if (!dateInput || new Date(dateInput) <= new Date()) isValid = false;

    let copies = document.getElementById('copies').value;
    if (copies < 1) isValid = false;

    if (!isValid) {
        e.preventDefault(); 
    }
});