<?php session_start(); ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style1.css">
    <title>Datenschutzerklärung | Print3d</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="impressum-header datenschutz-header">
        <h1><span class="title">Datenschutzerklärung</span></h1>
        <p>Sicherheit und Transparenz für deine Daten</p>
    </div>

    <main class="impressum-page datenschutz-page">
        <article class="impressum-content datenschutz-content" aria-label="Datenschutzerklärung">
            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-person-vcard-fill"></i></div>
                <div class="impressum-section-content">
                    <h2>Verantwortliche Stelle</h2>
                    <p><strong>Website:</strong> Print3d<br>
                    <strong>Kontakt:</strong> <a href="mailto:info@print3d.at">info@print3d.at</a></p>
                </div>
            </section>

            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-clipboard-data-fill"></i></div>
                <div class="impressum-section-content">
                    <h2>Erhebung personenbezogener Daten</h2>
                    <p>Je nachdem, wie du Print3d nutzt, verarbeiten wir Daten, die für dein Kundenkonto und die Funktionen des Shops benötigt werden. Dazu gehören insbesondere:</p>
                    <ul>
                        <li>Vor- und Nachname, E-Mail-Adresse sowie Lieferadresse</li>
                        <li>Kontodaten, die für Registrierung und Anmeldung erforderlich sind</li>
                        <li>Produkte und Mengen im Warenkorb, die in deinem Browser gespeichert werden</li>
                        <li>Technische Zugriffsdaten, etwa IP-Adresse, Browser und Zeitpunkt des Seitenaufrufs</li>
                    </ul>
                </div>
            </section>

            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-bullseye"></i></div>
                <div class="impressum-section-content">
                    <h2>Verwendungszweck</h2>
                    <p>Wir verwenden diese Daten, um:</p>
                    <ul>
                        <li>dein Kundenkonto einzurichten und zu verwalten</li>
                        <li>Produkte im Shop anzuzeigen und deine Warenkorbauswahl bereitzustellen</li>
                        <li>deine Anmeldung und den sicheren Betrieb der Website zu ermöglichen</li>
                        <li>Anfragen zu Print3d zu beantworten, wenn du uns kontaktierst</li>
                    </ul>
                </div>
            </section>


            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-person-check-fill"></i></div>
                <div class="impressum-section-content">
                    <h2>Rechte der Nutzer</h2>
                    <p>Du kannst nach den Vorgaben der DSGVO Auskunft über deine gespeicherten personenbezogenen Daten verlangen. Außerdem hast du das Recht, unrichtige Angaben berichtigen oder Daten löschen zu lassen, die Verarbeitung einzuschränken und deine Daten übertragen zu lassen.</p>
                </div>
            </section>

            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-shield-lock-fill"></i></div>
                <div class="impressum-section-content">
                    <h2>Datensicherheit</h2>
                    <p>Wir treffen technische und organisatorische Vorkehrungen, um deine Daten vor Verlust, Manipulation und unberechtigtem Zugriff zu schützen. Der Zugriff auf Kundenkonten ist durch eine Anmeldung abgesichert.</p>
                </div>
            </section>

            <section class="impressum-section datenschutz-section">
                <div class="impressum-icon" aria-hidden="true"><i class="bi bi-arrow-repeat"></i></div>
                <div class="impressum-section-content">
                    <h2>Änderungen</h2>
                    <p>Wenn sich Print3d oder die rechtlichen Anforderungen ändern, passen wir diese Datenschutzerklärung entsprechend an. Es gilt jeweils die aktuelle Fassung auf dieser Website.</p>
                </div>
            </section>
        </article>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>