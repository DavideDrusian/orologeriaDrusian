$(document).ready(() => {
    const myOrders = $("#myOrders");
    const estimate = $("#estimate");
    const accountDetails = $("#accountDetails");
    const manageOrders = $("#manageOrders");
    const insertProduct = $("#insertProduct");
    const manageUsers = $("#manageUsers");
    const manageProducts = $("#manageProducts");

    // Controlla se l'elemento esiste prima di associargli un evento
    if (myOrders.length) {
        myOrders.on("click", getMyOrders);
    }
    if (estimate.length) {
        estimate.on("click", formEstimate);
    }
    if (accountDetails.length) {
        accountDetails.on("click", getAccountDetails);
    }
    if (manageOrders.length) {
        manageOrders.on("click", allOrders);
    }
    if (insertProduct.length) {
        insertProduct.on("click", formInsertProduct);
    }
    if (manageUsers.length) {
        manageUsers.on("click", allUsers);
    }
    if (manageProducts.length) {
        manageProducts.on("click", allProducts);
    }

    // Chiama getDettagliAccount all'avvio
    getAccountDetails();
});




// Richiesta dettagli Account 
function getAccountDetails() {
    $.ajax({
        url: "../../controller/user/account.php",
        method: "GET",
        success: showAccountDetails,
        error: ajaxFailed
    });
}

// Mostra dettagli dell'account 
function showAccountDetails(cliente) {
    $("#corpoareaclienti").empty(); // Pulisce il contenuto precedente

    const userId = cliente.id;
    const name = cliente.name;
    const surname = cliente.surname;
    const address = cliente.address;
    const phone = cliente.phone;
    const mail = cliente.mail;
    let role = "user";

    // Struttura HTML per i dettagli dell'account
    const accountDetails = $(`
        <div class="account-details-container">
            <h3 class="text-center account-title">Dettagli account</h3>
            <hr class="dividing_element">
            <div class="account-info">
                <div class="client-icon text-center">
                    <img src="../img/client-icon.png" alt="Icona Cliente" class="icon" />
                </div>
                <h4 class="info-label">Cliente:</h4>
                <p class="info-value">${name} ${surname}</p>
                <h5 class="info-label">Email:</h5>
                <p class="info-value">${mail}</p>
                <h5 class="info-label">Indirizzo:</h5>
                <p class="info-value">${address}</p>
                <h5 class="info-label">Telefono:</h5>
                <p class="info-value">${phone}</p>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <button id="editButton" class="btn btn-custom mx-2" onclick="editUser(${userId},'${role}')">
                    <i class="fas fa-edit"></i> Modifica
                </button>
                <button id="deleteButton" class="btn btn-danger mx-2" onclick="tryDeleteUser(${userId},'${role}')">
                    <i class="fas fa-trash-alt"></i> Elimina
                </button>
            </div>
        </div>
    `);

    // Appende il contenuto al div principale
    $("#corpoareaclienti").append(accountDetails);
}

// Elimina un utente 
function tryDeleteUser(userId, role) {
    let url = '../../controller/user/account.php';
    let data;
    if (role == 'admin') {
        url = '../../controller/user/getUser.php';
        data = { user_id: userId }
    }
    // Prima, effettua una chiamata Ajax per ottenere i dettagli dell'utente
    $.ajax({
        url: url,
        method: 'GET',
        data: data,
        success: function (user) {
            let confirmationMessage = `
                <h3 class='text-center account-title'>${role === "admin" ? "Elenco Utenti Registrati" : "Dettagli account"}</h3>
                <hr class='dividing_element'>
                <div class="alert alert-danger" role="alert">
                    <h4>Sei sicuro di voler eliminare questo utente?</h4>
                    <p><strong>Nome:</strong> ${user.name} ${user.surname}</p>
                    <p><strong>Email:</strong> ${user.mail}</p>
                    <p><strong>Indirizzo:</strong> ${user.address}</p>
                    <p><strong>Telefono:</strong> ${user.phone}</p>
                    <button id="confirmDelete" class="btn btn-danger">Conferma Eliminazione</button>
                    <button id="cancelDelete" class="btn btn-secondary">Annulla</button>
                </div>`;

            // Visualizza il messaggio di conferma nella pagina
            $('#corpoareaclienti').html(confirmationMessage);

            // Assegna l'evento di conferma al pulsante
            $('#confirmDelete').on('click', function () {
                confirmDeleteUser(userId, role);
            });

            // Assegna l'evento di annullamento al pulsante
            $('#cancelDelete').on('click', function () {
                $('#corpoareaclienti').empty(); // Cancella il messaggio di conferma
                if (role === "admin") {
                    allUsers();
                } else if (role === "user") {
                    getAccountDetails();
                }
            });
        },
        error: function () {
            alert('Errore nel recuperare i dettagli dell\'utente.');
        }
    });
}

// Conferma l'eliminazione dell'utente
function confirmDeleteUser(userId, role) {
    let url = '../../controller/user/deleteUser.php';
    let formData = new FormData();
    if (role == 'admin') {
        url = '../../controller/user/deleteUserAdmin.php';
        formData.append('user_id', userId);
    }
    $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        processData: false,  // Necessario per inviare FormData senza processare i dati
        contentType: false,
        success: function (result) {
            console.log(result);
            console.log(result.status);

            if (result && result.status) {
                if (role === 'user') {
                    // Se l'utente è un 'user', dopo l'eliminazione si esegue il logout
                    $.post('../../controller/user/logout.php')
                        .done(function (data) {
                            if (data.status) {
                                window.location.href = 'areaclienti.php?message=logout_successful';
                            } else {
                                showError(data.message);
                            }
                        })
                        .fail(showError('Si è verificato un errore durante il logout. Riprova.'));
                } else {
                    let confirmationMessage = `
                        <h3 class='text-center account-title'>Elenco Utenti Registrati</h3>
                        <hr class='dividing_element'>
                        <div class="alert alert-success" role="alert">
                            <h4>Utente eliminato con successo!</h4>
                            <p>${result.message}</p>
                            <button id="goBack" class="btn btn-primary">Torna alla lista utenti</button>
                        </div>`;

                    $('#corpoareaclienti').html(confirmationMessage);
                    $('#goBack').on('click', allUsers);
                }
            } else {
                alert('Errore durante l\'eliminazione dell\'utente: ' + (result ? result.message : 'Risposta non valida.'));
            }
        },
        error: function () {
            alert('Errore nella richiesta di eliminazione.');
        }
    });
}

// Modifica utente
// Se l'utente è admin specifico anche userId per recuperare i dettagli dell'utente con getUser
function editUser(userId, role) {
    let url = '../../controller/user/account.php';
    let data;
    if (role == 'admin') {
        url = '../../controller/user/getUser.php';
        data = { user_id: userId }
    }
    // Prima, effettua una chiamata Ajax per ottenere i dettagli dell'utente
    $.ajax({
        url: url,
        method: 'GET',
        data: data,
        success: function (user) {
            // Costruzione del form di modifica con i dettagli utente
            let editForm = `
                <h3 class='text-center account-title'>Modifica Utente</h3>
                <hr class='dividing_element'>
                <form id="editUserForm">
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input type="text" class="form-control" id="name" value="${user.name}" required>
                    </div>
                    <div class="form-group">
                        <label for="surname">Cognome</label>
                        <input type="text" class="form-control" id="surname" value="${user.surname}" required>
                    </div>
                    <div class="form-group">
                        <label for="mail">Email</label>
                        <input type="email" class="form-control" id="mail" value="${user.mail}" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Indirizzo</label>
                        <input type="text" class="form-control" id="address" value="${user.address}">
                    </div>
                    <div class="form-group">
                        <label for="phone">Telefono</label>
                        <input type="text" class="form-control" id="phone" value="${user.phone}">
                    </div>
                    <button type="button" id="saveChanges" class="btn btn-success">Salva Modifiche</button>
                    <button type="button" id="cancelEdit" class="btn btn-secondary">Annulla</button>
                </form>`;

            // Visualizza il form nella pagina
            $('#corpoareaclienti').html(editForm);

            // Assegna l'evento di salvataggio al pulsante
            $('#saveChanges').on('click', function () {
                updateUser(userId, role);
            });

            // Assegna l'evento di annullamento al pulsante
            $('#cancelEdit').on('click', function () {
                $('#corpoareaclienti').empty(); // Cancella il form
                if (role === "admin") {
                    allUsers();
                } else if (role === "user") {
                    getAccountDetails();
                }
            });
        },
        error: function () {
            alert('Errore nel recuperare i dettagli dell\'utente.');
        }
    });
}

// Salva le modifiche dell'utente
function updateUser(userId, role) {
    // Recupera i valori dal form
    let name = $('#name').val();
    let surname = $('#surname').val();
    let mail = $('#mail').val();
    let address = $('#address').val();
    let phone = $('#phone').val();

    let formData = new FormData();
    formData.append('name', name);
    formData.append('surname', surname);
    formData.append('mail', mail);
    formData.append('address', address);
    formData.append('phone', phone);



    let url = '../../controller/user/updateUser.php'
    if (role == 'admin') {
        url = '../../controller/user/updateUserAdmin.php';
        formData.append('user_id', userId);
    }


    // Effettua una chiamata Ajax per salvare le modifiche
    $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        processData: false,  // Necessario per inviare FormData senza processare i dati
        contentType: false,
        success: function (response) {
            let result = response;
            if (result && result.status) {
                let confirmationMessage = "";
                if (role === "admin") {
                    confirmationMessage = `
                        <h3 class='text-center account-title'>Elenco Utenti Registrati</h3><hr class='dividing_element'>`;
                } else if (role === "user") {
                    confirmationMessage = `
                        <h3 class='text-center account-title'>Dettagli account</h3><hr class='dividing_element'>`;
                }
                confirmationMessage += `<div class="alert alert-success" role="alert">
                    <h4>Modifica completata con successo!</h4>
                    <p>${result.message}</p>`;

                if (role === "admin") {
                    confirmationMessage += `<button id="goBack" class="btn btn-primary">Torna alla lista utenti</button></div>`;
                } else if (role === "user") {
                    confirmationMessage += `<button id="goBack" class="btn btn-primary">Torna a dettagli account</button></div>`;
                }

                // Visualizza il messaggio di conferma
                $('#corpoareaclienti').html(confirmationMessage);

                // Torna alla lista utenti quando clicchi su "Torna alla lista utenti"
                $('#goBack').on('click', function () {
                    if (role === "admin") {
                        allUsers();
                    } else if (role === "user") {
                        getAccountDetails();
                    }
                });
            } else {
                alert('Errore durante la modifica dell\'utente: ' + (result ? result.message : 'Risposta non valida.'));
            }
        },
        error: function () {
            alert('Errore nella richiesta di modifica.');
        }
    });
}




// Richiesta miei ordini
function getMyOrders() {
    $.ajax({
        url: "../../controller/order/myorders.php",
        method: "GET",
        success: showOrders,
        error: ajaxFailed
    });
}
// Mostra gli ordini effettuati
function showOrders(response) {
    // Crea la tabella degli ordini effettuati
    $("#corpoareaclienti").html("<h3 class='text-center confirmation-title'>Elenco degli ordini effettuati</h3><hr class='dividing_element'>");


    //var orders = JSON.parse(response); // Parsing del JSON
    var orders = response; // Parsing del JSON
    if (orders.length > 0) {
        var table = `
                <div class='table-responsive'>
                    <table class='table table-hover' id='ordini'>
                        <thead class='table-header'>
                            <tr>
                                <th scope='col'>Numero ordine</th>
                                <th scope='col'>Data ordine</th>
                                <th scope='col'>Prezzo Totale</th>
                                <th scope='col'>Stato</th>
                                <th scope='col'>Dettagli</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

        for (var i = 0; i < orders.length; i++) {
            var order = orders[i];
            var id = order.id;
            var totalPrice = order.totalprice;
            var date = new Date(order.date);
            if (order.completed != 0) {
                // Riformattare la data nel formato "giorno mese anno"
                var formattedDate = date.toLocaleDateString('it-IT', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });

                // Determina lo stato dell'ordine
                var orderStatus = order.completed === 1 ? "Ordine non spedito" : "Ordine spedito";

                // Aggiungi la riga principale dell'ordine
                table += `
                    <tr class='order-row'>
                        <th scope='row'>${id}</th>
                        <td>${formattedDate}</td>
                        <td>${totalPrice}€</td>
                        <td>${orderStatus}</td>
                        <td>
                            <button class='btn btn-outline-info togglebutton' data-toggle='collapse' data-target='#details_${id}' aria-expanded='false' aria-controls='details_${id}'>
                                <i class='fas fa-chevron-down'></i>
                            </button>
                        </td>
                    </tr>
                    <tr id='details_${id}' class='collapse'>
                        <td colspan='5'>
                            <div class='details-container p-3' style='background-color: #f9f9f9; border-radius: 5px; box-shadow: inset 0 0 5px rgba(0,0,0,0.1);'>
                                <h6 class='details-title mb-3'>Prodotti ordinati:</h6>
                                <ul class='list-group list-group-flush'>
                `;

                // Aggiungi i dettagli dei prodotti
                var products = order.products;
                for (var j = 0; j < products.length; j++) {
                    var product = products[j].product;
                    var quantity = products[j].quantity;
                    table += `
                        <li class='list-group-item d-flex justify-content-between align-items-center'>
                            <div class='d-flex align-items-center'>
                                <img src='../img/${product.img}' alt='${product.name}' class='product-img mr-3' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'>
                                <div>
                                    <strong>${product.name}</strong><br>
                                    <span class='product-description text-muted'>${product.description}</span>
                                </div>
                            </div>
                            <div class='text-right'>
                                <span class='quantity d-block'><strong>Quantità:</strong> ${quantity}</span>
                                <span class='price d-block'><strong>Prezzo:</strong> ${product.price}€</span>
                            </div>
                        </li>
                    `;
                }

                table += `
                                </ul>
                            </div>
                        </td>
                    </tr>
                `;
            }
        }

        table += "</tbody></table></div>";
        $("#corpoareaclienti").append(table);

    } else {
        $("#corpoareaclienti").html("<h3 class='text-center' style='color: #64A09D;'>Non sono presenti ordini</h3><hr class='dividing_element'>");
    }

    // Handle toggle per i dettagli degli ordini
    $(".togglebutton").click(function () {
        var target = $(this).data("target");
        $(target).collapse('toggle');
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });
}


// Form preventivo
function formEstimate() {
    // Cancella elementi all'interno del corpoareaclienti
    $("#corpoareaclienti").empty();

    // Crea il titolo e il form
    var form = $(`
        <div class="form-container">
            <h3 class="text-center">Richiesta preventivo riparazione orologio</h3>
            <hr class="dividing_element">
            <form id="formpreventivo">
                <div class="form-group">
                    <label for="modelloorologio">Modello orologio</label>
                    <input type="text" class="form-control" id="modelloorologio" placeholder="Inserisci il modello dell'orologio">
                    <small class="form-text text-muted">Se non lo sai, scrivi soltanto il marchio del tuo orologio</small>
                </div>
                <div class="form-group">
                    <label for="annodiacquisto">Anno di acquisto</label>
                    <input type="text" class="form-control" id="annodiacquisto" placeholder="Anno di acquisto dell'orologio">
                </div>
                <div class="form-group">
                    <label for="descrizioneproblema">Descrizione intervento</label>
                    <textarea class="form-control" id="descrizioneproblema" placeholder="Descrivi il problema"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" id="inviapreventivo">Invia richiesta di preventivo</button>
            </form>
        </div>
    `);

    // Aggiungi il form al corpoareaclienti
    $("#corpoareaclienti").append(form);

    // Assegna l'evento click al pulsante di invio
    $("#inviapreventivo").click(sendEstimate);
}
// Invio preventivo - conferma
function sendEstimate(event) {
    event.preventDefault(); // Previene il comportamento predefinito del form

    // Recupera i valori dal form
    var modelloOrologio = $("#modelloorologio").val();
    var annoAcquisto = $("#annodiacquisto").val();
    var descrizioneProblema = $("#descrizioneproblema").val();

    // Cancella elementi all'interno del corpoareaclienti
    $("#corpoareaclienti").empty();

    // Crea il messaggio di conferma con il riepilogo
    var messaggioConferma = $(`
        <div class="confirmation-container">
            <h3 class="text-center confirmation-title">Richiesta di preventivo inviata</h3>
            <hr class="dividing_element">
            <p class="text-center confirmation-text">
                Abbiamo preso in carico la sua richiesta di preventivo. Sarà ricontattato dal negozio appena possibile.
            </p>
            <hr class="dividing_element">
            <h5 class="text-center summary-title">Riepilogo della richiesta:</h5>
            <div class="summary-details">
                <p><strong>Modello Orologio:</strong> ${modelloOrologio}</p>
                <p><strong>Anno di Acquisto:</strong> ${annoAcquisto}</p>
                <p><strong>Descrizione Intervento:</strong> ${descrizioneProblema}</p>
            </div>
        </div>
    `);

    // Aggiungi il messaggio di conferma al corpoareaclienti
    $("#corpoareaclienti").append(messaggioConferma);
}

// Funzioni Admin

// Form per l'inserimento di un nuovo prodotto
function formInsertProduct() {
    // Cancella elementi all'interno del corpoareaclienti
    $("#corpoareaclienti").empty();

    // Crea il titolo e il form
    var form = $(`
        <div class="form-container">
            <h3 class="text-center">Inserimento Prodotto</h3>
            <hr class="dividing_element">
            <form id="formprodotto">
                <div class="form-group">
                    <label for="nomeprodotto">Nome prodotto</label>
                    <input type="text" class="form-control" id="nomeprodotto" placeholder="Inserisci il nome del prodotto" required>
                </div>
                <div class="form-group">
                    <label for="descrizioneprodotto">Descrizione prodotto</label>
                    <textarea class="form-control" id="descrizioneprodotto" placeholder="Descrivi il prodotto" required></textarea>
                </div>
                <div class="form-group">
                    <label for="prezzoprodotto">Prezzo prodotto (€)</label>
                    <input type="number" class="form-control" id="prezzoprodotto" placeholder="Inserisci il prezzo del prodotto" required step="0.01">
                </div>
                <div class="form-group">
                    <label for="immagineprodotto">Immagine prodotto</label>
                    <input type="text" class="form-control" id="immagineprodotto" placeholder="Inserisci l'URL dell'immagine" required>
                </div>
                <div class="form-group">
                    <label for="categoriaprodotto">Categoria prodotto</label>
                    <select class="form-control" id="categoriaprodotto" required>
                        <option value="">Seleziona categoria</option>
                        <option value="orologeria">Orologi</option>
                        <option value="gioielleria">Gioielli</option>
                        <!-- Aggiungi altre categorie se necessario -->
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" id="inviaprodotto">Aggiungi Prodotto</button>
            </form>
        </div>
    `);

    // Aggiungi il form al corpoareaclienti
    $("#corpoareaclienti").append(form);

    // Assegna l'evento click al pulsante di invio
    $("#inviaprodotto").click(insertProduct);
}
function insertProduct(event) {
    event.preventDefault(); // Previene il comportamento di invio predefinito del form

    // Raccolta dati dal form
   /* var prodotto = {
        name: $("#nomeprodotto").val(),
        description: $("#descrizioneprodotto").val(),
        price: $("#prezzoprodotto").val(),
        img: $("#immagineprodotto").val(),
        category: $("#categoriaprodotto").val(),
       
   };*/ 
    let name = $("#nomeprodotto").val();
    let description = $("#descrizioneprodotto").val();
    let price = $("#prezzoprodotto").val();
    let img = $("#immagineprodotto").val();
    let category = $("#categoriaprodotto").val();
/**/
    let formData = new FormData();
    /*formData.append('name', name);
    formData.append('description', description);
    formData.append('price', price);
    formData.append('img', img);*/
   // formData.append('prodotto',prodotto);

    formData.append('name', name);
    formData.append('description', description);
    formData.append('price',price);
    formData.append('img', img);
    formData.append('category', category);
    $.ajax({
        url: "../../controller/product/insertProduct.php",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,  // Necessario per inviare FormData senza processare i dati
   
        success: function (responseData) {
            // Gestisci la risposta dal server
            console.log("Prodotto aggiunto con successo:", responseData);

            // Mostra pagina di conferma con i dettagli del prodotto
            confirmInsertProduct(responseData.product);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            // Gestisci eventuali errori
            console.error("Errore nell'aggiunta del prodotto:", textStatus, errorThrown);
        }
    });
}
// Pagina di conferma per il nuovo prodotto inserito
function confirmInsertProduct(prodotto) {
    // Cancella il contenuto attuale
    $("#corpoareaclienti").empty();

    // Crea il contenuto di conferma
    var conferma = $(`
        <div class="conferma-container text-center">
             <h3 class="text-center account-title">Prodotto inserito</h3>
            <hr class="dividing_element">
            <div class="prodotto-dettagli">
                <h4>${prodotto.name}</h4>
                <p><strong>Descrizione:</strong> ${prodotto.description}</p>
                <p><strong>Prezzo:</strong> €${parseFloat(prodotto.price).toFixed(2)}</p>
                <p><strong>Categoria:</strong> ${prodotto.category}</p>
                <img src="../img/${prodotto.img}" alt="Immagine di ${prodotto.name}" class="img-fluid" style="max-width: 300px; margin-top: 20px;">
            </div>
            <button class="btn btn-primary mt-4" onclick="formInsertProduct()">Aggiungi un altro prodotto</button>
        </div>
    `);

    // Aggiungi la conferma al corpoareaclienti
    $("#corpoareaclienti").append(conferma);
}




// Recupero di tutti i prodotti
function allProducts() {
    $.ajax({
        url: '../../controller/product/getAllProducts.php',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            const products = response;
            manageProducts(products);
        },
        error: function () {
            // Gestione errore
            console.error('Errore nel recupero dei prodotti.');
        }
    });
}

// Visualizzazione dei prodotti
function manageProducts(products) {
    const productContainer = $('#corpoareaclienti');
    productContainer.html(''); // Puliamo il contenitore
    productContainer.append("<h3 class='text-center confirmation-title'>Elenco prodotti nel catalogo</h3><hr class='dividing_element'>");

    products.forEach((item) => {
        const product = item.product; // Accedi all'oggetto 'product' all'interno del JSON

        const productRow = $('<div>', {
            class: 'product-row row my-3 p-2 border rounded align-items-center' // 'align-items-center' per centrare verticalmente
        });

        // Colonna immagine prodotto
        const imgCol = $('<div>', { class: 'col-2 d-flex justify-content-center align-items-center' });
        const productImg = $('<img>', {
            src: "../img/" + product.image,
            alt: product.name,
            class: 'img-fluid rounded product-image' // 'product-image' per dimensioni personalizzate se necessario
        });
        imgCol.append(productImg);
        productRow.append(imgCol);

        // Colonna dettagli prodotto
        const detailCol = $('<div>', { class: 'col-6' });
        detailCol.html(`
            <h5>${product.name}</h5>
            <p>${product.description}</p>
            <p><strong>Prezzo:</strong> €${product.price}</p>
        `);
        productRow.append(detailCol);

        // Colonna azioni (modifica/cancella)
        const actionCol = $('<div>', { class: 'col-4 d-flex justify-content-end align-items-center' });

        // Pulsante Modifica
        const editBtn = $('<button>', {
            class: 'btn btn-sm btn-primary btn-action',
            'data-product-id': product.codproduct,
            html: '<i class="fas fa-edit"></i> Modifica'
        });
        actionCol.append(editBtn);

        // Pulsante Cancella
        const deleteBtn = $('<button>', {
            class: 'btn btn-danger btn-sm',
            'data-product-id': product.codproduct,
            html: '<i class="fas fa-trash-alt"></i> Elimina'
        });
        actionCol.append(deleteBtn);

        productRow.append(actionCol);
        productContainer.append(productRow);
    });

    // Gestione dell'evento click per il pulsante "Modifica" e "Elimina"
    productContainer.off("click", ".btn-action").on("click", ".btn-action", function () {
        const productId = $(this).data("product-id");
        editProduct(productId, products);
    });

    productContainer.off("click", ".btn-danger").on("click", ".btn-danger", function () {
        const productId = $(this).data("product-id");
        deleteProduct(productId, products);
    });
}

// Cancellazione di un prodotto
function deleteProduct(productId, products) {
    const product = products.find(item => item.product.codproduct === productId);
    let confirmationMessage = `
        <h3 class='text-center'>Dettagli Prodotto</h3><hr class='dividing_element'>
        <div class="alert alert-danger" role="alert">
            <h4>Sei sicuro di voler eliminare questo prodotto?</h4>
            <p><strong>Nome:</strong> ${product.product.name}</p>
            <p><strong>Descrizione:</strong> ${product.product.description}</p>
            <p><strong>Prezzo:</strong> €${product.product.price}</p>
            <button id="confirmDeleteProduct" class="btn btn-danger">Conferma Eliminazione</button>
            <button id="cancelDeleteProduct" class="btn btn-secondary">Annulla</button>
        </div>`;

    let container = $('#corpoareaclienti');
    container.html(confirmationMessage);

    $('#confirmDeleteProduct').click(function () {
        confirmDeleteProduct(product.product.codproduct);
    });

    $('#cancelDeleteProduct').click(function () {
        container.html('');
        allProducts();
    });
}

// Conferma l'eliminazione del prodotto
function confirmDeleteProduct(productId) {
    
    $.ajax({
        url: '../../controller/product/deleteProductDb.php',
        method: 'POST',
        data: { action: 'deleteProductDb', product_id: productId },
        success: function (response) {
            let result = response;
            if (result && result.status) {
                let confirmationMessage = `
                    <h3 class='text-center'>Prodotto Eliminato</h3><hr class='dividing_element'>
                    <div class="alert alert-success" role="alert">
                        <h4>Prodotto eliminato con successo!</h4>
                        <p>${result.message}</p>
                        <button id="goBack" class="btn btn-primary">Torna alla lista prodotti</button>
                    </div>`;
                $('#corpoareaclienti').html(confirmationMessage);

                $('#goBack').click(function () {
                    allProducts();
                });
            } else {
                let errorMessage = `
                    <div class="alert alert-danger" role="alert">
                        Errore durante l'eliminazione del prodotto: ${result ? result.message : 'Risposta non valida.'}
                    </div>`;
                $('#corpoareaclienti').html(errorMessage);
            }
        },
        error: function () {
            let errorMessage = `
                <div class="alert alert-danger" role="alert">
                    Errore nella richiesta di eliminazione. Riprova più tardi.
                </div>`;
            $('#corpoareaclienti').html(errorMessage);
        }
    });
}

// Recupero dati del prodotto da modificare
function editProduct(productId, products) {
    const product = products.find(item => item.product.codproduct === productId);
    if (product) {
        showEditProductForm(product.product);
    } else {
        console.error(`Prodotto con ID: ${productId} non trovato.`);
    }
}

// Modulo di modifica del prodotto
function showEditProductForm(product) {
    $("#corpoareaclienti").empty();

    var form = $(`
        <div class="form-container">
            <h3 class="text-center">Modifica Prodotto</h3>
            <hr class="dividing_element">
            <form id="formprodotto">
                <div class="form-group">
                    <label for="nomeprodotto">Nome prodotto</label>
                    <input type="text" class="form-control" id="nomeprodotto" value="${product.name}" required>
                </div>
                <div class="form-group">
                    <label for="descrizioneprodotto">Descrizione prodotto</label>
                    <textarea class="form-control" id="descrizioneprodotto" required>${product.description}</textarea>
                </div>
                <div class="form-group">
                    <label for="prezzoprodotto">Prezzo prodotto (€)</label>
                    <input type="number" class="form-control" id="prezzoprodotto" value="${product.price}" required step="0.01">
                </div>
                <div class="form-group">
                    <label for="immagineprodotto">URL immagine prodotto</label>
                    <input type="text" class="form-control" id="immagineprodotto" value="${product.image}" required>
                </div>
                <div class="form-group">
                    <label for="categoriaprodotto">Categoria prodotto</label>
                    <select class="form-control" id="categoriaprodotto" required>
                        <option value="">Seleziona categoria</option>
                        <option value="orologeria" ${product.category === 'orologeria' ? 'selected' : ''}>Orologi</option>
                        <option value="gioielleria" ${product.category === 'gioielleria' ? 'selected' : ''}>Gioielli</option>
                    </select>
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-primary" id="inviaprodotto">Modifica Prodotto</button>
                    <button type="button" class="btn btn-secondary ml-2" id="annullaModifica">Annulla</button>
                </div>
            </form>
        </div>
    `);

    $("#corpoareaclienti").append(form);

    $("#formprodotto").on("submit", function (event) {
        event.preventDefault();
        submitEditedProduct(product.codproduct);
    });

    $("#annullaModifica").on("click", function () {
        allProducts();
    });
}

// Invio le modifiche del prodotto
function submitEditedProduct(productId) {
    
       let name= $("#nomeprodotto").val();
       let description= $("#descrizioneprodotto").val();
        let price= $("#prezzoprodotto").val();
        let img= $("#immagineprodotto").val();
        let category=  $("#categoriaprodotto").val();
    
    let formData = new FormData();
    formData.append('product_id', productId);
    formData.append('name', name);
    formData.append('description', description);
    formData.append('price', price);
    formData.append('img', img);
    formData.append('category', category);

    $.ajax({
        url: '../../controller/product/updateProductDb.php',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            const result = response;
            if (result.status) {
                let successMessage = `
                    <div class="alert alert-success" role="alert">
                        Prodotto aggiornato con successo!
                    </div>`;
                $("#corpoareaclienti").html(successMessage);
                setTimeout(allProducts, 2000); // Ritorna all'elenco prodotti dopo 2 secondi
            } else {
                let errorMessage = `
                    <div class="alert alert-danger" role="alert">
                        Errore durante l'aggiornamento: ${result.message}
                    </div>`;
                $("#corpoareaclienti").html(errorMessage);
            }
        },
        error: function () {
            let errorMessage = `
                <div class="alert alert-danger" role="alert">
                    Errore nella richiesta di aggiornamento. Riprova più tardi.
                </div>`;
            $("#corpoareaclienti").html(errorMessage);
        }
    });
}


// Recupero tutti gli ordini
function allOrders() {
    $.ajax({
        url: "../../controller/order/manageOrders.php",
        method: "GET",
        success: function (response) {
            manageOrders(response);
        },
        error: function () {
            console.log("Errore durante il recupero degli ordini.");
        }
    });
}

// Mostra elenco degli ordini 
function manageOrders(response) {
    // Crea la tabella degli ordini effettuati
    $("#corpoareaclienti").html("<h3 class='text-center confirmation-title'>Elenco degli ordini effettuati</h3><hr class='dividing_element'>");

    var orders = response; // Parsing del JSON

    if (orders.length > 0) {
        var table = `
            <div class='table-responsive'>
                <table class='table table-hover' id='ordini'>
                    <thead class='table-header'>
                        <tr>
                            <th scope='col'>Ordine</th>
                            <th scope='col'>Utente</th>
                            <th scope='col'>Data ordine</th>
                            <th scope='col'>Spedisci</th>
                            <th scope='col'>Cancella</th>
                            <th scope='col'>Dettagli</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        orders.forEach(function (order) {
            var id = order.id;
            var totalPrice = order.totalprice;
            var date = new Date(order.date);
            var user = order.user;
            var completed = order.completed;

            if (completed != 0) {
                var formattedDate = date.toLocaleDateString('it-IT', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });

                table += `
                <tr class='order-row'>
                    <th scope='row'>${id}</th>
                    <td>${user}</td>
                    <td>${formattedDate}</td>
                `;

                if (completed === 1) {
                    table += `
                    <td>
                        <button class='btn btn-outline-success shipOrderButton' data-order-id='${id}' style='font-size: 0.8rem;'>
                            <i class='fas fa-paper-plane'></i> Spedisci
                        </button>
                    </td>
                `;
                } else if (completed === 2) {
                    table += `<td><span class='badge badge-success'>Ordine Spedito</span></td>`;
                }

                table += `
                    <td>
                        <button class='btn btn-outline-danger deleteOrderButton' data-order-id='${id}'>
                            <i class='fas fa-trash-alt'></i>
                        </button>
                    </td>
                    <td>
                        <button class='btn btn-outline-info togglebutton' data-toggle='collapse' data-target='#details_${id}' aria-expanded='false' aria-controls='details_${id}'>
                            <i class='fas fa-chevron-down'></i>
                        </button>
                    </td>
                </tr>
                <tr id='details_${id}' class='collapse'>
                    <td colspan='7'>
                        <div class='details-container p-3' style='background-color: #f9f9f9; border-radius: 5px; box-shadow: inset 0 0 5px rgba(0,0,0,0.1);'>
                            <h6 class='details-title mb-3'>Prodotti ordinati:</h6>
                            <ul class='list-group list-group-flush'>
                `;

                order.products.forEach(function (item) {
                    var product = item.product;
                    var quantity = item.quantity;

                    table += `
                    <li class='list-group-item d-flex justify-content-between align-items-center'>
                        <div class='d-flex align-items-center'>
                            <img src='../img/${product.img}' alt='${product.name}' class='product-img mr-3' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'>
                            <div>
                                <strong>${product.name}</strong><br>
                                <span class='product-description text-muted'>${product.description}</span>
                            </div>
                        </div>
                        <div class='text-right'>
                            <span class='quantity d-block'><strong>Quantità:</strong> ${quantity}</span>
                            <span class='price d-block'><strong>Prezzo:</strong> ${product.price}€</span>
                        </div>
                    </li>
                `;
                });

                table += `
                            </ul>
                            <h6 class='details-title mb-3'>Prezzo Totale: <strong>${totalPrice}€</strong></h6>
                        </div>
                    </td>
                </tr>
                `;
            }
        });

        table += "</tbody></table></div>";
        $("#corpoareaclienti").append(table);

        // Gestione dell'evento click per il pulsante "Spedisci"
        $("#corpoareaclienti").off("click", ".shipOrderButton").on("click", ".shipOrderButton", function () {
            var orderId = $(this).data("order-id");
            shipOrder(orderId);
        });

        // Gestione dell'evento click per il pulsante "Elimina"
        $("#corpoareaclienti").off("click", ".deleteOrderButton").on("click", ".deleteOrderButton", function () {
            var orderId = $(this).data("order-id");
            deleteOrder(orderId);
        });

    } else {
        $("#corpoareaclienti").html("<h3 class='text-center' style='color: #64A09D;'>Non sono presenti ordini</h3><hr class='dividing_element'>");
    }

    // Gestione toggle per i dettagli degli ordini
    $(".togglebutton").click(function () {
        var target = $(this).data("target");
        $(target).collapse('toggle');
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });
}

// Spedisci l'ordine
function shipOrder(orderId) {
    $.ajax({
        url: '../../controller/order/shipOrder.php',
        method: 'GET',
        data: { order_id: orderId },
        success: function () {
            allOrders();  // Aggiorna l'elenco degli ordini
        },
        error: function () {
            console.log("Errore nella spedizione dell'ordine.");
        }
    });
}

// Elimina ordine
function deleteOrder(orderId) {
    let formData = new FormData();
    formData.append('order_id', orderId);
    $.ajax({
        url: '../../controller/order/deleteOrder.php',
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            allOrders();  // Aggiorna l'elenco degli ordini
        },
        error: function () {
            console.log("Errore nell'eliminazione dell'ordine.");
        }
    });
}



// Richiesta l'elenco degli utenti
function allUsers() {
    $.ajax({
        url: "../../controller/user/getUsers.php",
        method: "GET",
        dataType: 'json',
        success: function (response) {
            const utenti = response;
            showAllUsers(utenti);
        },
        error: function () {
            console.error("Errore nel recupero dell'elenco utenti.");
        }
    });
}

// Mostra elenco degli utenti registrati
function showAllUsers(utenti) {
    $("#corpoareaclienti").html("<h3 class='text-center account-title'>Elenco Utenti Registrati</h3><hr class='dividing_element'>");

    if (utenti.length > 0) {
        var table = `
            <div class='table-responsive'>
                <table class='table table-hover' id='utenti'>
                    <thead class='table-header'>
                        <tr>
                            <th scope='col'>ID Utente</th>
                            <th scope='col'>Nome</th>
                            <th scope='col'>Email</th>
                            <th scope='col'>Elimina</th>
                            <th scope='col'>Modifica</th>
                            <th scope='col'>Dettagli</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        utenti.forEach(function (item) {
            var utente = item.user;
            var id = utente.id;
            var nome = `${utente.name} ${utente.surname}`;
            var email = utente.mail;
            var numeroOrdini = item.numOrders || 0;

            table += `
                <tr class='user-row'>
                    <th scope='row'>${id}</th>
                    <td>${nome}</td>
                    <td>${email}</td>
                    <td>
                        <button class='btn btn-outline-danger deleteUserButton' data-user-id='${id}'>
                            <i class='fas fa-trash-alt'></i>
                        </button>
                    </td>
                    <td>
                        <button class='btn btn-outline-warning editUserButton' data-user-id='${id}'>
                            <i class='fas fa-edit'></i>
                        </button>
                    </td>
                    <td>
                        <button class='btn btn-outline-info togglebutton' data-toggle='collapse' data-target='#details_${id}' aria-expanded='false' aria-controls='details_${id}'>
                            <i class='fas fa-chevron-down'></i>
                        </button>
                    </td>
                </tr>
                <tr id='details_${id}' class='collapse'>
                     <td colspan='6'>
                        <div class='details-container p-3' style='background-color: #f9f9f9; border-radius: 5px; box-shadow: inset 0 0 5px rgba(0,0,0,0.1);'>
                            <h6 class='details-title mb-3'>Dettagli Utente:</h6>
                            <p><strong>Nome:</strong> ${nome}</p>
                            <p><strong>Email:</strong> ${email}</p>
                            <p><strong>Indirizzo:</strong> ${utente.address}</p>
                            <p><strong>Telefono:</strong> ${utente.phone}</p>
                            <p><strong>Numero Ordini:</strong> ${numeroOrdini}</p>
                        </div>
                    </td>
                </tr>
            `;
        });

        table += "</tbody></table></div>";
        $("#corpoareaclienti").append(table);

        // Gestione dell'evento click per eliminare l'utente
        $("#corpoareaclienti").off("click", ".deleteUserButton").on("click", ".deleteUserButton", function () {
            var userId = $(this).data("user-id");
            tryDeleteUser(userId, "admin");
        });

        // Gestione dell'evento click per modificare l'utente
        $("#corpoareaclienti").off("click", ".editUserButton").on("click", ".editUserButton", function () {
            var userId = $(this).data("user-id");
            editUser(userId, "admin");
        });

    } else {
        $("#corpoareaclienti").html("<h3 class='text-center' style='color: #64A09D;'>Non sono presenti utenti registrati</h3><hr class='dividing_element'>");
    }

    // Gestione toggle per i dettagli degli utenti
    $(".togglebutton").click(function () {
        var target = $(this).data("target");
        $(target).collapse('toggle');
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });
}








// Gestione dell'errore
//function ajaxFailed(xhr, status, error) {
//   alert("Errore: " + error);
//}

function ajaxFailed(jqXHR, textStatus, errorThrown) {
    $("#corpoareaclienti").empty(); // Pulisce il contenuto precedente

    let errorMessage = "Si è verificato un errore imprevisto.";

    // Verifica se il server ha restituito una risposta JSON
    if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
        errorMessage = jqXHR.responseJSON.message;
    } else if (jqXHR.status === 500) {
        errorMessage = "Errore del server: Impossibile recuperare i dettagli dell'account.";
    } else if (jqXHR.status === 404) {
        errorMessage = "Dettagli dell'account non trovati.";
    } else if (jqXHR.status === 403) {
        errorMessage = "Non sei autorizzato a visualizzare questi dettagli.";
    }

    // Visualizza il messaggio di errore
    const errorContent = $(`
        <div class="alert alert-danger text-center" role="alert">
            <strong>Errore!</strong> ${errorMessage}
        </div>
    `);

    // Appende il contenuto di errore al div principale
    $("#corpoareaclienti").append(errorContent);
}