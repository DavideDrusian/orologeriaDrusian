document.querySelector('form[name="form-registrazione"]').addEventListener('submit', function(event) {
    let isValid = true; // Flag per tracciare lo stato del form

    // Recupera i campi
    const name = document.querySelector('input[name="name"]');
    const surname = document.querySelector('input[name="surname"]');
    const address = document.querySelector('input[name="address"]');
    const phone = document.querySelector('input[name="phone"]');
    const email = document.querySelector('input[name="mail"]');
    const password = document.querySelector('input[name="password"]');

    // Funzione per mostrare errore
    function showError(input, message) {
        const invalidFeedback = document.createElement('div');
        invalidFeedback.classList.add('invalid-feedback');
        invalidFeedback.textContent = message;
        input.classList.add('is-invalid');
        input.parentNode.appendChild(invalidFeedback);
    }

    // Funzione per rimuovere errori
    function removeErrors(input) {
        input.classList.remove('is-invalid');
        const feedbackElements = input.parentNode.querySelectorAll('.invalid-feedback');
        feedbackElements.forEach(feedback => feedback.remove());
    }

    // Rimuovi gli errori da tutti i campi prima di iniziare la validazione
    removeErrors(name);
    removeErrors(surname);
    removeErrors(address);
    removeErrors(phone);
    removeErrors(email);
    removeErrors(password);

    // Validazione nome
    if (name.value.trim() === "") {
        showError(name, "Inserisci il tuo nome.");
        isValid = false;
    }

    // Validazione cognome
    if (surname.value.trim() === "") {
        showError(surname, "Inserisci il tuo cognome.");
        isValid = false;
    }

    // Validazione indirizzo (opzionale)
    if (address.value.trim() !== "") {
        removeErrors(address);
    }

    // Validazione telefono (opzionale e deve essere numerico)
    if (phone.value.trim() !== "") {
        const phoneRegex = /^\d+$/;
        if (!phoneRegex.test(phone.value)) {
            showError(phone, "Inserire numero di telefono valido.");
            isValid = false;
        } else {
            removeErrors(phone);
        }
    }

    // Validazione email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        showError(email, "Inserisci un indirizzo email valido.");
        isValid = false;
    }

    // Validazione password (almeno 8 caratteri)
    if (password.value.length < 8) {
        showError(password, "La password deve contenere almeno 8 caratteri.");
        isValid = false;
    }

    // Se non è valido, blocca l'invio del form
    if (!isValid) {
        event.preventDefault(); // Impedisce l'invio del form
        return; // Esce dalla funzione
    }

    // Se il form è valido, effettua la chiamata AJAX
    event.preventDefault(); // Impedisce l'invio del form normale
    const formData = new FormData(this); // Crea un oggetto FormData con i dati del form
    formData.append('action', 'register'); // Aggiungi l'azione 'register'

    // Chiamata AJAX
    fetch('../../controller/user/register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const flashDiv = document.getElementById('flash');
        if (!data.status) {
           
            // Mostra un messaggio di errore
            flashDiv.classList.add('alert-danger');
            flashDiv.innerHTML = `<p class="lead">${data.message}</p>`;
            flashDiv.style.display = 'block'; // Assicurati che il messaggio sia visibile
    
            // Nascondi il messaggio dopo 3 secondi
            setTimeout(() => {
                flashDiv.style.display = 'none';
            }, 3000);
        } else {
            // Gestisci il caso di successo e reindirizza l'utente
            flashDiv.classList.remove('alert-danger');
            flashDiv.classList.add('alert-success');
            flashDiv.innerHTML = `<p class="lead">${data.message}</p>`;
            flashDiv.style.display = 'block'; // Assicurati che il messaggio sia visibile
    
            // Nascondi il messaggio dopo 3 secondi e poi reindirizza
            setTimeout(() => {
                flashDiv.style.display = 'none';
                window.location.href = 'areaClienti.php'; 
            }, 2000);
        }
    })
    .catch(error => {
        console.error('Errore:', error);
        const flashDiv = document.getElementById('flash');
        flashDiv.classList.remove('alert-success');
        flashDiv.classList.add('alert-danger');
        flashDiv.innerHTML = `<p class="lead">Errore durante la registrazione. Riprova più tardi.</p>`;
        flashDiv.style.display = 'block';
    
        // Nascondi il messaggio dopo 3 secondi
        setTimeout(() => {
            flashDiv.style.display = 'none';
        }, 3000);
    });
    
});
