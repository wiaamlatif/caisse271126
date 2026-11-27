<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Impression Directe POS-80 (Web Serial)</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding-top: 50px;
        }

        .btn {
            padding: 15px 30px;
            font-size: 16px;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            margin: 10px;
        }

        .btn-connect {
            background-color: #007bff;
        }

        .btn-print {
            background-color: #28a745;
        }
    </style>
</head>

<body>

    <h1>Impression POS-80 Directe</h1>
    <p>Cette méthode ne nécessite aucune configuration de Chrome.</p>

    <button class="btn btn-connect" onclick="connecterImprimante()">1. Connexion Imprimante</button>
    <button class="btn btn-print" onclick="declencherImpression()">2. Imprimer le Ticket</button>

    <script>
        let port;
        let writer;

        // Étape 1 : Demander l'accès au port de l'imprimante (Fenêtre d'autorisation unique)
        async function connecterImprimante() {
            try {
                // Ouvre une boîte de dialogue Chrome pour choisir le port COM/Série/USB lié à la POS-80
                port = await navigator.serial.requestPort();
                await port.open({
                    baudRate: 9600
                }); // Vitesse standard des POS-80
                writer = port.writable.getWriter();
                alert("Imprimante connectée avec succès !");
            } catch (error) {
                console.error("Erreur de connexion:", error);
                alert("Échec de la connexion à l'imprimante.");
            }
        }

        /**
         * Génère la commande ESC/POS native pour faire avancer le papier
         * Commande : ESC d [lignes] -> Code ASCII : 27, 100, [nombre]
         */
        function feedPos80(lines) {
            return new Uint8Array([27, 100, lines]);
        }

        /**
         * Envoie le flux de données à l'imprimante, applique le feed et coupe le papier
         */
        async function feedThermalPaper(lines) {
            if (!writer) {
                alert("Veuillez d'abord connecter l'imprimante.");
                return;
            }

            const encoder = new TextEncoder();

            // 1. Initialisation de l'imprimante (ESC @)
            await writer.write(new Uint8Array([27, 64]));

            // 2. Alignement Centré (ESC a 1) + En-tête
            await writer.write(new Uint8Array([27, 97, 1]));
            await writer.write(encoder.encode("MON MAGASIN SAS\n"));
            await writer.write(encoder.encode("123 Rue du Commerce, Paris\n"));
            await writer.write(encoder.encode("--------------------------------\n")); // 32 chars (standard 80mm)

            // 3. Alignement Gauche (ESC a 0) + Articles
            await writer.write(new Uint8Array([27, 97, 0]));
            await writer.write(encoder.encode("Cafe Arabica 250g       9,80 e\n"));
            await writer.write(encoder.encode("Pain au Chocolat        4,80 e\n"));
            await writer.write(encoder.encode("--------------------------------\n"));

            // 4. Total en gras (ESC E 1)
            await writer.write(new Uint8Array([27, 69, 1]));
            await writer.write(encoder.encode("TOTAL NET :            14,60 e\n"));
            await writer.write(new Uint8Array([27, 69, 0])); // Fin du gras

            // 5. Utilisation de votre fonction asynchrone pour injecter le Feed
            const feedCommand = feedPos80(lines);
            await writer.write(feedCommand);

            // 6. Commande de découpe automatique (Massicot) si disponible (GS V 66 0)
            // S'exécute immédiatement après le feed thermique
            await writer.write(new Uint8Array([29, 86, 66, 0]));
        }

        // Action du bouton imprimer
        async function declencherImpression() {
            // Avance le papier de 4 lignes de manière asynchrone puis coupe
            await feedThermalPaper(4);
        }
    </script>
</body>

</html>