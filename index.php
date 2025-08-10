<?php
// Vérifie si la requête est de type POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // === DÉBUT DU TRAITEMENT DU FORMULAIRE (SI LA REQUÊTE EST POST) ===

    // Récupération et nettoyage des données
    $nom = trim($_POST["nom"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $objet = trim($_POST["objet"] ?? '');
    $message = trim($_POST["message"] ?? '');

    // Validation simple
    $errors = [];
    if (empty($nom)) $errors[] = "Le nom est requis.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
    if (empty($objet)) $errors[] = "L'objet est requis.";
    if (empty($message)) $errors[] = "Le message est requis.";

    if (empty($errors)) {
        // Préparation de l'e-mail
        $to = "contact@socleanpro.fr"; // L'adresse email où recevoir le message
        $subject = "Nouvelle prise de contact via le site so-clean.com";

        $body = "Bonjour,\n\n";
        $body .= "$nom a rempli le formulaire de contact sur votre site.\n\n";
        $body .= "📧 Email : $email\n Objet : $objet\n\n";
        $body .= "💬 Message :\n$message\n\n";
        $body .= "Merci de lui répondre dans les meilleurs délais.\n\n";
        $body .= "--\nFormulaire du site so-clean.com";

        $headers = "From: \"so-clean.com\" <no-reply@so-clean.com>\r\n"; // L'expéditeur du mail
        $headers .= "Reply-To: $email\r\n"; // L'adresse pour répondre directement à l'expéditeur du formulaire
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Envoi de l'e-mail
        if (mail($to, $subject, $body, $headers)) {
            echo "<p style='color:green;'>Message envoyé avec succès.</p>";
        } else {
            echo "<p style='color:red;'>Erreur lors de l'envoi du message.</p>";
        }
    } else {
        // Si des erreurs de validation existent, affichez-les
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
    // === FIN DU TRAITEMENT DU FORMULAIRE ===

} else {
    // Si la méthode de la requête n'est PAS POST (ex: accès direct via URL)
    http_response_code(403); // Code 403 Forbidden
    exit("Accès refusé"); // Arrête le script et affiche un message
}
?>