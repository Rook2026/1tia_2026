<!DOCTYPE html>
<html lang="xyz">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message First TIA</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            color: #333;
            padding: 20px;
        }
        .content {
            background: #fff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 {
            color: #084F6B;
        }
        p {
            line-height: 1.6;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="content">
        <h2>First TIA: Nouveau message</h2>

        <p><strong>Nom :</strong> {{ $contact->name }}</p>
        <p><strong>Email :</strong> {{ $contact->email }}</p>
        <p><strong>Téléphone :</strong> {{ $contact->phone }}</p>
        <p><strong>Sujet :</strong> {{ $contact->subject }}</p>
        <p><strong>Message :</strong></p>
        <p>{{ $contact->message }}</p>

        <div class="footer">
            — Ce message a été envoyé via le formulaire de contact du site First TIA.
        </div>
    </div>
</body>
</html>
