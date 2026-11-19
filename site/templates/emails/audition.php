<?php
// Mappings for the select/radio options (Bilingual: German / English)
$auditionTypes = [
    'as_video'   => 'Video Audition',
    'as_live'    => 'Live Audition',
    'as_presenz' => 'Präsenz-Audition / In-Person Audition'
];

$experienceTypes = [
    'erf_zeitgenossisch' => 'Zeitgenössisch / Contemporary',
    'erf_modern'         => 'Modern',
    'erf_ballet'         => 'Ballett / Ballet',
    'erf_improvisation'  => 'Improvisation',
    'erf_jass'           => 'Jazz',
    'erf_choreographie'  => 'Choreographie / Choreography'
];

$awarenessTypes = [
    'amr_gwr_internet'      => 'Internetsuche / Internet Search',
    'amr_gwr_schule'        => 'Schulempfehlung / School Recommendation',
    'amr_gwr_freunde'       => 'Freunde / Friends',
    'amr_gwr_schuler'       => 'Ehemalige Schüler / Former Students',
    'amr_gwr_vorstellungen' => 'CDSH Vorstellungen / CDSH Presentations',
    'amr_gwr_social'        => 'Social Media',
    'amr_gwr_flzer'         => 'Flyer & Poster / Flyers & Posters'
];

// Helper variables
$typeKey = $data['audition_selection'][0] ?? '';
$subSelection = $data['audition_selection'][1] ?? '';
$auditionLabel = $auditionTypes[$typeKey] ?? $typeKey;

if ($subSelection) {
    $auditionLabel .= ' (' . $subSelection . ')';
}

$experienceLabels = array_map(function($item) use ($experienceTypes) {
    return $experienceTypes[$item] ?? $item;
}, $data['erf_mog_list'] ?? []);

$awarenessLabel = $awarenessTypes[$data['aufmerksam_geworden']] ?? $data['aufmerksam_geworden'];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neue Audition-Anmeldung</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f9f9f9; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; border: 1px solid #ddd;">
        
        <h2 style="color: #111; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0;">
            Neue Audition-Anmeldung <br>
            <span style="font-size: 16px; font-weight: normal; color: #666;">New Audition Registration</span>
        </h2>

        <p style="font-size: 16px;">
            <strong><?= htmlspecialchars($data['vorname'] . ' ' . $data['nachname']) ?></strong> hat sich für eine Audition angemeldet. / <em>has registered for an audition.</em>
        </p>

        <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #444;">
            Audition Details
        </h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; width: 45%;"><strong>Auswahl / Selection:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($auditionLabel) ?></td>
            </tr>
        </table>

        <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #444;">
            Persönliche Daten / Personal Data
        </h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; width: 45%;"><strong>Vorname / First Name:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['vorname']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Nachname / Last Name:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['nachname']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Pronomen / Pronouns:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['pronomen']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Geburtsdatum / DOB:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['geburtsdatum']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Nationalität / Nationality:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['staatsangehorigkeiten']) ?></td>
            </tr>
        </table>

        <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #444;">
            Kontaktdaten / Contact Info
        </h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; width: 45%;"><strong>E-Mail:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;">
                    <a href="mailto:<?= htmlspecialchars($data['email']) ?>" style="color: #0056b3;"><?= htmlspecialchars($data['email']) ?></a>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Telefon / Phone:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['telefon']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Adresse / Address:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;">
                    <?= htmlspecialchars($data['strasse'] . ' ' . $data['hausnummer']) ?><br>
                    <?= htmlspecialchars($data['plz'] . ' ' . $data['ort']) ?>
                </td>
            </tr>
        </table>

        <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #444;">
            Bildung & Erfahrung / Education & Experience
        </h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; width: 45%;"><strong>Muttersprache / Native Lang:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['muttersprache']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Fremdsprachen / Foreign Lang:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['fremdsprachen']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Schulabschluss / Schooling:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['schulabschluss']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Tanzabschluss / Dance Degree:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($data['tanzabschluss']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; vertical-align: top;"><strong>Erfahrung / Experience:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;">
                    <?= empty($experienceLabels) ? '-' : implode('<br>', array_map('htmlspecialchars', $experienceLabels)) ?>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; vertical-align: top;"><strong>Zusätzliche Fähigkeiten / Additional Skills:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= nl2br(htmlspecialchars($data['zusatzliche_fahigkeiten'])) ?></td>
            </tr>
        </table>

        <h3 style="margin-top: 30px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #444;">
            Sonstiges / Other
        </h3>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1; width: 45%;"><strong>Aufmerksam geworden durch / Found us via:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= htmlspecialchars($awarenessLabel) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Verbindliche Anmeldung / Binding Registration:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= !empty($data['accept_data_verbindliche_anmeldung']) ? 'Ja / Yes' : 'Nein / No' ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Newsletter:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= !empty($data['accept_data_newsletter_empfangen']) ? 'Ja / Yes' : 'Nein / No' ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><strong>Datenschutz akzeptiert / Privacy accepted:</strong></td>
                <td style="padding: 8px 0; border-bottom: 1px solid #f1f1f1;"><?= !empty($data['accept_data_datenschutz']) ? 'Ja / Yes' : 'Nein / No' ?></td>
            </tr>
        </table>

        <p style="margin-top: 30px; font-size: 12px; color: #999; text-align: center;">
            Diese E-Mail wurde automatisch vom System der CDSH generiert.<br>
            This email was generated automatically by the CDSH system.
        </p>

    </div>
</body>
</html>