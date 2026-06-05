<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire jQuery</title>

    <!-- On importe jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <!-- 🧾 Formulaire -->
    <form id="monFormulaire">

        <!-- Champ pseudo -->
        <input type="text" id="pseudo" placeholder="Pseudo">

        <br><br>

        <!-- Champ mot de passe -->
        <input type="password" id="password" placeholder="Mot de passe">

        <br><br>

        <!-- Bouton envoyer -->
        <button type="submit">Envoyer</button>

    </form>

    <!-- Zone où on affiche le résultat -->
    <p id="message"></p>


    <script>
        // Quand le document est complètement chargé
        $(document).ready(function() {

            // On écoute la soumission du formulaire
            $("#monFormulaire").submit(function(event) {

                // ❌ On empêche le rechargement de la page
                event.preventDefault();

                // On récupère la valeur du mot de passe
                let password = $("#password").val();

                // On récupère le pseudo
                let pseudo = $("#pseudo").val();

                // 🔍 Vérification : mot de passe doit avoir au moins 5 caractères
                if (password.length < 5) {

                    // Message d'erreur
                    $("#message").text("❌ Mot de passe trop court (min 5 caractères)");

                    // On stoppe ici (le formulaire n'est pas envoyé)
                    return;
                }

                // ✅ Si tout est correct, on simule l'envoi du formulaire

                $("#message").text("⏳ Envoi en cours...");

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

            });

        });
    </script>

</body>
</html>