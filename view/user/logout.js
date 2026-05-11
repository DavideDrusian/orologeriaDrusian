document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('logoutButton').addEventListener('click', function (e) {
        e.preventDefault(); // Prevenire il comportamento predefinito del pulsante


        fetch('../../controller/user/logout.php', {
            method: 'POST',
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.status) {
                    // Ottieni il nome della pagina corrente
                    const currentPage = window.location.pathname.split("/").pop();

                    // Controlla se la pagina corrente è "ecommerce.php"
                    if (currentPage === 'ecommerce.php') {
                        // Se sì, reindirizza alla pagina con il percorso relativo corretto
                        window.location.href = '../user/areaclienti.php?message=logout_successful';
                    } else {
                        // Altrimenti, reindirizza alla pagina normale
                        window.location.href = 'areaclienti.php?message=logout_successful';
                    }

                } else {
                    const messageElement = document.getElementById('message'); // Selezionare l'elemento per mostrare il messaggio
                    messageElement.textContent = data.message; // Mostrare il messaggio di errore
                    messageElement.classList.add('alert-danger');
                    messageElement.style.display = 'block';

                    // Nascondi il messaggio dopo 3 secondi
                    setTimeout(() => {
                        messageElement.style.display = 'none';
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const messageElement = document.getElementById('message');
                messageElement.textContent = 'Si è verificato un errore durante il logout. Riprova.';
                messageElement.classList.add('alert-danger');
                messageElement.style.display = 'block';

                // Nascondi il messaggio dopo 3 secondi
                setTimeout(() => {
                    messageElement.style.display = 'none';
                }, 3000);
            });
    });
});
