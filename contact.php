<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST["nom"]);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST["message"]);
    
    // Validation simple
    if (!empty($nom) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Ici vous pouvez:
        // 1. Envoyer un email avec mail()
        // 2. Enregistrer dans une base de données
        // 3. Stocker dans un fichier JSON
        
        // Pour l'exemple, on affiche un message de succès
        echo "<!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Message envoyé - Merci!</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Poppins', sans-serif; 
                    background: #0d1b2a; 
                    color: #e2e8f0; 
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                .container { 
                    text-align: center; 
                    padding: 40px;
                    background: #1b2838;
                    border-radius: 20px;
                    border: 2px solid #d69e2e;
                    max-width: 500px;
                }
                .icon { 
                    font-size: 60px; 
                    margin-bottom: 20px; 
                }
                h1 { 
                    color: #d69e2e; 
                    margin-bottom: 15px; 
                    font-size: 28px;
                }
                p { 
                    margin-bottom: 25px; 
                    color: #a0aec0;
                }
                a { 
                    display: inline-block;
                    padding: 12px 30px;
                    background: #d69e2e;
                    color: #1a365d;
                    text-decoration: none;
                    border-radius: 25px;
                    font-weight: 600;
                    transition: all 0.3s ease;
                }
                a:hover {
                    background: #ecc94b;
                    transform: translateY(-2px);
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='icon'>✅</div>
                <h1>Merci $nom !</h1>
                <p>Votre message a bien été envoyé. Je vous répondrai dans les plus brefs délais.</p>
                <a href='index.php#contact'>Retour au portfolio</a>
            </div>
        </body>
        </html>";
    } else {
        echo "<!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Erreur</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Poppins', sans-serif; 
                    background: #0d1b2a; 
                    color: #e2e8f0; 
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                .container { 
                    text-align: center; 
                    padding: 40px;
                    background: #1b2838;
                    border-radius: 20px;
                    border: 2px solid #e53e3e;
                    max-width: 500px;
                }
                .icon { font-size: 60px; margin-bottom: 20px; }
                h1 { color: #e53e3e; margin-bottom: 15px; }
                a { 
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: #d69e2e;
                    color: #1a365d;
                    text-decoration: none;
                    border-radius: 25px;
                    font-weight: 600;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='icon'>❌</div>
                <h1>Erreur</h1>
                <p>Veuillez remplir tous les champs correctement.</p>
                <a href='index.php#contact'>Retour</a>
            </div>
        </body>
        </html>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
