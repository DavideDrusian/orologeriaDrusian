$(document).ready(function () {
    const buttonOrologeria = $("#button-category-orologeria");
    const buttonGioielleria = $("#button-category-gioielleria");
    const buttonTutte = $("#button-category-tutte");
    const buttonCatalog = $("#button-catalogue");
    const buttonWishlist = $("#button-wishlist");
    const buttonCart = $("#button-cart");

   
    
    if (buttonOrologeria.length) {
        buttonOrologeria.on("click", updateCatalogue);
    }
    if (buttonGioielleria.length) {
        buttonGioielleria.on("click", updateCatalogue);
    }
    if (buttonTutte.length) {
        buttonTutte.on("click", updateCatalogue);
    }
    if (buttonCatalog.length) {
        buttonCatalog.on("click", updateCatalogue);
    }
    if (buttonWishlist.length) {
        buttonWishlist.on("click", wishlist);
    }
    if (buttonCart.length) {
        buttonCart.on("click", getCart);
    }
    $("#searchForm").on("submit", function (event) {
        event.preventDefault(); // Previene il comportamento predefinito del modulo
        var searchQuery = $("#cercanomeprodotto").val(); // Ottiene il valore di input
        updateCatalogName(searchQuery); // Chiama la funzione di aggiornamento catalogo
    });
    getCatalogue();

});


// Richiesta catalogo prodotti
function getCatalogue() {
    $.ajax({
        url: "../../controller/product/catalogue.php",
        method: "GET",
        success: showCatalogue,
        error: ajaxFailed,

    });
}
// Mostra il catalogo prodotti
function showCatalogue(response) {
    // Cancella il catalogo dei prodotti 
    $("#card-coloumns").empty();
    $("#titlecard").empty();
    
    // Cancella la tabella del carrello
    $("#tabellacarrello").empty();

    // Controlla se la risposta contiene un errore
    if (response.length === 0) {
        // Mostra un messaggio di errore
        $("#titlecard").append(`
            <div class='alert alert-warning text-center' role='alert'>
                Nessun prodotto trovato.
            </div>
        `);
        return; // Esci dalla funzione
    }

    const products = response; // Assumendo che 'response' sia già un oggetto JSON

    products.forEach((prod, i) => {
        const { name, codproduct, description, img, price, wishlist: isInWishlist } = prod;

        // Determina la classe dell'icona del cuore in base al valore della wishlist
        const wishlistIconClass = isInWishlist === 1 ? "fas fa-heart" : "far fa-heart";

        // Aggiunge ogni prodotto al catalogo
        $("#card-coloumns").append(
            `<div id='card${i}' class='card'>
                <img class='card-img-top' src='../img/${img}' alt='${name}'>
                <div class='card-body text-center' id='card-body${i}'>
                    <h5 class='card-title'>${name}</h5>
                    <p class='card-text'>${description}</p>
                    <p class='card-text'>${price}€</p>
                    <div class='d-flex justify-content-between align-items-center' id='op${i}'>
                        ${isLoggedIn ? `
                            <button class='btn btn-outline' id='wishlist${i}' value='${codproduct}'>
                                <i class='${wishlistIconClass}' id='wishlist-icon${i}' style='color: #64A09D;'></i>
                            </button>
                            <div class='d-flex align-items-center' id='op${i}'>
                                <input type='number' id='quantity${i}' class='form-control mr-2' value='1' min='1' style='width: 60px;' />
                                <button class='btn btn-outline-success' id='btncompra${i}' value='${codproduct}'>
                                    <i id='cart-icon${codproduct}' class='fas fa-shopping-cart'></i>
                                </button>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>`
        );

        // Se l'utente è loggato, aggiungi gli eventi per wishlist e carrello
        if (isLoggedIn) {
            // Eventi per aggiunta al carrello
            $(`#btncompra${i}`).on("click", function () {
                const quantity = $(`#quantity${i}`).val();
                addProduct($(this).val(), quantity);
            });

            // Eventi per aggiunta o rimozione dalla wishlist
            $(`#wishlist${i}`).on("click", function () {
                updateWishlist($(this).val(), i, isInWishlist);
            });
        }
    });
}
// Richiesta catalogo con parametri
function updateCatalogue() {
    $.ajax({
        url: "../../controller/product/catalogue.php",
        method: "GET",
        data: { category: this.value, cercanomeprodotto: "" },
        success: showCatalogue,
        error: ajaxFailed,

    });
}
function updateCatalogName(searchQuery) {
    $.ajax({
        url: "../../controller/product/catalogue.php",
        method: "GET",
        data: { category: "all", cercanomeprodotto: searchQuery },
        success: showCatalogue,
        error: ajaxFailed,
    });
}



// Richiesta carrello
function getCart() {
    $.ajax({
        url: "../../controller/order/getCart.php",
        method: "GET",
        success: showCart,
        error: ajaxFailed,

    });
}
// Stampa carrello
function showCart(response) {
    // Cancella il catalogo dei prodotti
    $("#card-coloumns").empty();
    $("#titlecard").empty();

    if (response.products && response.products.length > 0) {
        $("#tabellacarrello").html("<h3>Il tuo carrello </h3><hr class='dividing_element'/>");

        // Aggiunge la tabella dei prodotti
        $("#tabellacarrello").append(
            `<table id='carrello' class='table'>
                <thead id='intestazione'>
                    <tr id='riga'>
                        <th scope='col'>Codice Prodotto</th>
                        <th scope='col'>Nome Prodotto</th>
                        <th scope='col'>Immagine</th>
                        <th scope='col'>Quantità</th>
                        <th scope='col'>Prezzo</th>
                        <th scope='col'>Azioni</th>
                    </tr>
                </thead>
                <tbody id='tbody'></tbody>
            </table>`
        );

        let totalPrice = 0;
        const order_id = response.id;

        // Itera su tutti i prodotti di un singolo carrello
        response.products.forEach((pr, i) => {
            const { codproduct, name, img } = pr.product;
            const quantity = pr.quantity;
            const price = parseFloat(pr.product.price) * quantity;
            totalPrice = response.totalprice;

            $("#tbody").append(
                `<tr id='riga'>
                    <td>${codproduct}</td>
                    <td>${name}</td>
                    <td><img src='../img/${img}' alt='${name}' style='width:50px;height:50px;'/></td>
                    <td>${quantity}</td>
                    <td>${price.toFixed(2)}€</td>
                    <td id='td${i}'></td>
                </tr>`
            );

            const button = $("<button/>", {
                class: "btn btn-outline-danger",
                id: "btnelimina",
                value: codproduct,
                text: "Elimina"
            }).attr("order_id", order_id).on("click", deleteProductCart);

            $("#td" + i).append(button);
        });

        $("#tbody").append(
            `<tr id='rigatot'>
                <th scope='col'></th><th scope='col'></th><th scope='col'></th>
                <th scope='col'>Prezzo Totale</th><th scope='col'>${totalPrice}€</th>
                <th scope='col' id='finalizeorder'></th>
            </tr>`
        );

        const buyButton = $("<button/>", {
            class: "btn btn-outline-success",
            id: "btnbuy",
            value: order_id,
            text: "Acquista"
        }).on("click", completeOrder);

        $("#finalizeorder").append(buyButton);

    } else {
        $("#tabellacarrello").empty();
        $("#titlecard").empty();
        $("#titlecard").append(
            `<div class='text-center'>
                <h2>Carrello vuoto !</h2>
                <p>Aggiungi prodotti al carrello per procedere all'acquisto.</p>
                <button class='btn btn-primary' id='catalogue'>Vai al catalogo</button>
            </div>`
        );
        $("#catalogue").on("click", updateCatalogue);
    }
}
// Aggiunta prodotto nel carrello
function addProduct(productId, quantity) {
    // Se non viene passata una quantità, impostala a 1 come valore predefinito
    if (!quantity || quantity <= 0) {
        quantity = 1;
    }
    let formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);


    $.ajax({
        url: "../../controller/order/addProduct.php",
        method: "POST",
        data: formData,
        processData: false,  // Necessario per inviare FormData senza processare i dati
        contentType: false, 
        success: function () {
            const cartIcon = $("#cart-icon" + productId); // Seleziona l'icona del carrello

            // Icona del carrello si trasforma in un segno di spunta
            cartIcon.removeClass("fas fa-shopping-cart").addClass("fas fa-check cart-icon-check");

            // Ripristina l'icona del carrello dopo 1 secondo
            setTimeout(() => {
                cartIcon.removeClass("fas fa-check cart-icon-check").addClass("fas fa-shopping-cart");
            }, 1000); // Cambia questo valore se desideri un tempo diverso

            $(this).removeClass("btn-outline-success").addClass("btn-success").prop("disabled", true);
            setTimeout(() => {
                this.innerHTML = "Aggiungi al carrello";
                $(this).removeClass("btn-success").addClass("btn-outline-success").prop("disabled", false);
            }, 1500);
        }.bind(this),
        error: function () {
            const cartIcon = $("#cart-icon" + productId); // Seleziona l'icona del carrello

            // Icona del carrello si trasforma in una croce rossa
            cartIcon.removeClass("fas fa-shopping-cart").addClass("fas fa-times cart-icon-error");

            // Ripristina l'icona del carrello dopo 1 secondo
            setTimeout(() => {
                cartIcon.removeClass("fas fa-times cart-icon-error").addClass("fas fa-shopping-cart");
            }, 1000); // Cambia questo valore se desideri un tempo diverso

            this.innerHTML = "Errore nell'aggiunta";
            $(this).css("background-color", "red").prop("disabled", true);
        }.bind(this)
    });
}


// Elimina prodotto dal carrello
function deleteProductCart() {
    var order_id = $(this).attr("order_id");
    
    let formData = new FormData();
    formData.append('product_id', this.value);
    formData.append('order_id', order_id);

    $.ajax({
        url: "../../controller/order/deleteProduct.php",
        method: "POST",
        data: formData,
        processData: false, 
        contentType: false, 
        success: getCart,
        error: ajaxFailed
    });
}
// Completamento dell'ordine
function completeOrder() {
    let formData = new FormData();
    formData.append('order_id', this.value);
    $.ajax({
        url: "../../controller/order/completeOrder.php",
        method: "POST",
        data: formData,
        processData: false, 
        contentType: false, 
        success: orderDetails,
        error: ajaxFailed
    });
}
// Stampa dettagli dell'ordine effettuato
function orderDetails(response) {
    // Cancella il catalogo dei prodotti
    $("#card-coloumns").html("");
    let order;
    try {
        order = response;
    } catch (error) {
        console.error("Errore nel parsing della risposta JSON:", error);
        return;
    }

    // Controllo che ci sia almeno un ordine nell'array
    
       

        // Struttura del contenuto: Riepilogo a sinistra, tabella a destra
        $("#tabellacarrello").html(`
            <h3 class="text-center confirmation-title">Ordine effettuato con successo!</h3>
            <hr class="dividing_element"/>
            <div class="order-container d-flex justify-content-between align-items-start" style="gap: 20px;">
                <div class="order-summary p-3" style="width: 45%; background-color: #f9f9f9; border-radius: 8px;">
                    <h4>Riepilogo Ordine</h4>
                    <p><strong>Numero Ordine:</strong> ${order.id}</p>
                    <p><strong>Data:</strong> ${new Date(order.date).toLocaleDateString('it-IT')}</p>
                    <p><strong>Prezzo Totale:</strong> ${order.totalprice}€</p>
                </div>
                <div class="order-products p-3" style="width: 50%; background-color: #f9f9f9; border-radius: 8px;">
                    <h4>Prodotti Ordinati</h4>
                    <table id='dettagliOrdine' class='table table-sm'>
                        <thead id='intestazione'>
                            <tr id='riga'>
                                <th scope='col'>Codice</th>
                                <th scope='col'>Nome</th>
                                <th scope='col'>Quantità</th>
                                <th scope='col'>Prezzo</th>
                            </tr>
                        </thead>
                        <tbody id='tbody'>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="../user/areaClienti.php" class="btn btn-outline-success">Vai all'area clienti</a>
            </div>
        `);

        // Itera su tutti i prodotti dell'ordine
        order.products.forEach(function (pr) {
            var codproduct = pr.product.codproduct;
            var name = pr.product.name;
            var quantity = pr.quantity;
            var price = parseFloat(pr.product.price) * quantity;

            // Aggiungi la riga per ciascun prodotto
            $("#tbody").append(`
                <tr id='riga'>
                    <td>${codproduct}</td>
                    <td>${name}</td>
                    <td>${quantity}</td>
                    <td>${price.toFixed(2)}€</td>
                </tr>
            `);
        });

}



// Richiesta della wishlist
function wishlist() {
    $.ajax({
        url: "../../controller/wishlist/wishlist.php",
        method: "GET",
        data: { action: "wishlist" },
        success: showWish,
        error: ajaxFailed
    });
}

// Stampa della wishlist
function showWish(response) {
    // Cancella il catalogo dei prodotti 
    $("#card-coloumns").html("");
    $("#titlecard").html("");

    // Cancella la tabella del carrello
    $("#tabellacarrello").empty();

    // Parsea il JSON
    var products = response.products || []; // Assicurati di accedere alla proprietà "products"

    // Se non ci sono prodotti nella wishlist, mostra un messaggio
    if (products.length === 0) {
        $("#titlecard").html(`
            <div class='text-center'>
                <h2>La tua Wishlist è vuota!</h2>
                <p>Aggiungi prodotti alla tua wishlist per vederli qui.</p>
                <button class='btn btn-primary' id='catalogue'>Vai al catalogo</button>
            </div>
        `);
        $("#catalogue").on("click", updateCatalogue);
        return; // Esci dalla funzione se non ci sono prodotti
    }

    // Aggiungi un titolo per la wishlist
    $("#titlecard").append("<h2 class='text-center mb-4'>La mia Wishlist</h2>");

    products.forEach((product, index) => {
        const { name, codproduct, description, img, price } = product;
        let isInWishlist = 1;

        // Determina la classe dell'icona del cuore (wishlist attiva o no)
        const wishlistIconClass = "fas fa-heart"; // In wishlist

        // Aggiunge ogni prodotto al catalogo con stile card
        $("#card-coloumns").append(`
            <div id='card${index}' class='card mb-3'>
                <img class='card-img-top' src='../img/${img}' alt='${name}' style='height: 250px; object-fit: cover;'>
                <div class='card-body text-center'>
                    <h5 class='card-title'>${name}${isInWishlist}</h5>
                    <p class='card-text'>${description}</p>
                    <p class='card-text'><strong>Prezzo:</strong> ${price}€</p>
                    <div class='d-flex justify-content-between align-items-center'>
                        <button class='btn btn-outline' id='wishlist${index}' value='${codproduct}'>
                            <i class='${wishlistIconClass}' id='wishlist-icon${index}' style='color: #64A09D;'></i>
                        </button>
                        <div class='d-flex align-items-center'>
                            <input type='number' id='quantity${index}' class='form-control mr-2' value='1' min='1' style='width: 60px;' />
                            <button class='btn btn-outline-success' id='btncompra${index}' value='${codproduct}'>
                                <i class='fas fa-shopping-cart'></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `);

        // Eventi per aggiunta al carrello e alla wishlist
        $(`#btncompra${index}`).on("click", function () {
            const quantity = $(`#quantity${index}`).val();
            addProduct($(this).val(), quantity);
        });

        $(`#wishlist${index}`).on("click", function () {
            updateWishlist($(this).val(), index, isInWishlist);
        });
    });
}

// Update prodotti nella wishlist
function updateWishlist(productId, index, isInWishlist) {
    const action = isInWishlist ? "deleteFromWishlist" : "addWishlist"; // Determina l'azione in base allo stato attuale
    let formData = new FormData();
    formData.append('product_id', productId);
  
    $.ajax({
        url: `../../controller/wishlist/${action}.php`,
        method: "POST",
        data: formData,
        processData: false,  // Necessario per inviare FormData senza processare i dati
        contentType: false, 
        success: function () {
            const icon = $(`#wishlist-icon${index}`);
            if (icon.length) {
                if (isInWishlist) {
                    icon.removeClass("fas fa-heart").addClass("far fa-heart").css("color", "#64A09D");
                } else {
                    icon.removeClass("far fa-heart").addClass("fas fa-heart").css("color", "#64A09D");
                }

                // Aggiorna il gestore dell'evento
                $(`#wishlist${index}`).off("click");
                $(`#wishlist${index}`).on("click", function () {
                    updateWishlist($(this).val(), index, !isInWishlist); // Inverte lo stato
                });
            } else {
                console.error("Icon not found:", `#wishlist-icon${index}`);
            }
        },
        error: function () {
            alert(`Errore nell'${action === "deleteFromWishlist" ? "eliminazione" : "aggiunta"} dalla wishlist`);
        }
    });
}





function ajaxFailed(xhr, status, error) {
    alert("Errore: " + error);
}
