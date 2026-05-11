document.getElementById('loginForm').addEventListener('submit', function (e) {

    e.preventDefault(); // Prevenire il comportamento predefinito del modulo

    const formData = new FormData(this); // Creare un oggetto FormData con i dati del modulo
  //  formData.append('action', 'login'); // Aggiungere l'azione per il login

    fetch('../../controller/user/login.php', {
        method: 'POST',
        body: formData,
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok'); // Gestione degli errori di rete
            }
            return response.json(); // Convertire la risposta in formato JSON
        })
        .then(data => {
            const messageElement = document.getElementById('message'); // Selezionare l'elemento per mostrare il messaggio

            if (data.status) {
                window.location.href = 'areaclienti.php'; // Reindirizzare in caso di successo
            } else {
                messageElement.textContent = data.message; // Mostrare il messaggio di errore
                messageElement.classList.add('alert-danger');
                messageElement.style.display = 'block'; // Assicurati che il messaggio sia visibile

                // Nascondi il messaggio dopo 3 secondi
                setTimeout(() => {
                    messageElement.style.display = 'none';
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const messageElement = document.getElementById('message');
            messageElement.textContent = 'Si è verificato un errore durante il login. Riprova.';
            messageElement.classList.add('alert-danger');
            messageElement.style.display = 'block';

            // Nascondi il messaggio dopo 3 secondi
            setTimeout(() => {
                messageElement.style.display = 'none';
            }, 3000);
        });

    
});
