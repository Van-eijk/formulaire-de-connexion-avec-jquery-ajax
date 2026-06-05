<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMULAIRE JQUERY</title>
</head>
<body>
    <div class="content">
        <div class="">
            <p id="info"></p>
        </div>
        <form id="formulaire">
            <div class="pseudo">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo">
            </div>
            <div class="password">
                <label for="password">Password</label>
                <input type="password" id="password">
            </div>
            <div class="send">
                <input type="submit" value="Send">
            </div>
            
        </form>
    </div>




    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
    <script>

        /* Ceci est un script qui :
            *envoie un formulaire sans recharger la page
            * verifie si le mot de passe contient au moins 5 caractères avant l'envoie
            * 
        */
      
    jQuery(function($){
        // Quand le document est chargé
        $(document).ready(function(){

            // on écoute la soumission du formulaire
            $('#formulaire').submit(function(e){
                // on empeche le rechargement de la page
                e.preventDefault();

                // On recupère la valeur du mot de passe

                let password = $('#password').val();
                let pseudo = $('#pseudo').val();

                // le mot de passe doit avoir au moins 5 caractères

                if(password.length < 5){
                    // message d'erreur
                    $('#info').text("mot de passe trop court");

                    // on stoppe le script ici et le formulaire n'est pas envoyé

                    return;
                }

                // si tout est ok , on simule l'envoie du formulaire

                $("#info").text("envoie en cours");

                // Simulation d'envoi AJAX (sans rechargement de page)
                $.ajax({
                    url: "traitement.php", // page serveur (exemple)
                    type: "POST",
                    data: {
                        pseudo: pseudo,
                        password: password
                    },

                    success: function(response) {
                        // Si tout se passe bien
                        $("#message").text("✅ Formulaire envoyé avec succès !");
                    },

                    error: function() {
                        // Si erreur serveur
                        $("#message").text("❌ Erreur lors de l'envoi");
                    }
                });


            })
            
        })



    });
      

    </script>
</body>
</html>