<?php
$file = __DIR__ . '/cv.pdf';

if (file_exists($file) && is_readable($file)) {
    $filesize = filesize($file);
    
    // En-têtes pour forcer le téléchargement
    header('HTTP/1.1 200 OK');
    header('Status: 200 OK');
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Transfer-Encoding: binary');
    header('Content-Disposition: attachment; filename="cv.pdf"; filename*=UTF-8\'\'cv.pdf');
    header('Expires: 0');
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Content-Length: ' . $filesize);
    
    // Désactiver la compression
    if (ini_get('zlib.output_compression')) {
        ini_set('zlib.output_compression', 'Off');
    }
    
    // Vider le buffer de sortie
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Lire et envoyer le fichier
    readfile($file);
    flush();
    exit;
} else {
    header('HTTP/1.1 404 Not Found');
    echo "Fichier non trouvé";
}
?>
