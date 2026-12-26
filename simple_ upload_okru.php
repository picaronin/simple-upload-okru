<?php

// =========================================================================
// CONFIGURACIÓN
// =========================================================================
$appKey           = 'XXXXXXXXXXXXXXXXXXX'; // Tu Public Key
$appSecret        = 'XXXXXXXXXXXXXXXXXXXXXXXXX'; // Tu clave secreta global (PutAppSecKey)
$accessToken      = '-n-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'; // -n-TU_UNLIMITED_ACCESS_TOKEN_COMPLETO
$sessionSecretKey = ''; // TU_SESSION_SECRET_KEY
 
// Cálculo automático de la Session_secret_key si no existe
$sessionSecretKey = $sessionSecretKey ?: md5($accessToken . $appSecret);

$groupId          = 'xxxxxxxxxxxxxxxxxx'; // https://ok.ru/group/xxxxxxxxxxxxxxxxxx
$videoPath        = 'file.mp4';
$videoTitle       = 'Demo Uno';

if (!file_exists($videoPath)) {
    die("Error: El archivo no existe en la ruta: $videoPath\n");
}

/**
 * Calcula la firma MD5 usando directamente la Session_secret_key
 */
function generarFirma(array $params, string $sessionSecretKey): string {
    ksort($params);
    $paramString = '';
    foreach ($params as $key => $value) {
        $paramString .= $key . '=' . $value;
    }
    return md5($paramString . $sessionSecretKey);
}

/**
 * Realiza peticiones a la API REST oficial de OK.ru
 */
function llamarApiOk(array $params, string $accessToken, string $sessionSecretKey): array {
    $params['sig'] = generarFirma($params, $sessionSecretKey);
    $params['access_token'] = $accessToken;

    $url = 'https://api.ok.ru/fb.do?' . http_build_query($params);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        die('Error cURL API: ' . curl_error($ch) . "\n");
    }
    curl_close($ch);

    $data = json_decode($response, true);
    if (isset($data['error_code'])) {
        die("Error API OK.ru ({$data['error_code']}): {$data['error_msg']}\n");
    }

    return is_array($data) ? $data : ['result' => $data];
}

// =========================================================================
// PASO 1: Obtener la URL de subida (video.getUploadUrl)
// =========================================================================
echo "1. Solicitando URL de subida...\n";

$uploadParams = [
    'application_key' => $appKey,
    'file_name'       => basename($videoPath),
    'file_size'       => filesize($videoPath),
    'format'          => 'json',
    'method'          => 'video.getUploadUrl',
];

if (!empty($groupId)) {
    $uploadParams['gid'] = $groupId;
}

$step1     = llamarApiOk($uploadParams, $accessToken, $sessionSecretKey);
$uploadUrl = $step1['upload_url'];
$videoId   = $step1['video_id'];

echo "   -> URL obtenida. ID asignado: $videoId\n";

// =========================================================================
// PASO 2: Subir el archivo de video vía POST (multipart/form-data)
// =========================================================================
echo "2. Subiendo archivo de video al servidor de OK.ru...\n";

$ch = curl_init($uploadUrl);
$cfile = new CURLFile($videoPath, mime_content_type($videoPath), basename($videoPath));

curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => ['data' => $cfile],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 0,
]);

$uploadResponse = curl_exec($ch);
$httpCode       = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    die('Error cURL en subida: ' . curl_error($ch) . "\n");
}
curl_close($ch);

if ($httpCode !== 200) {
    die("Error al subir el video. Código HTTP: $httpCode. Respuesta: $uploadResponse\n");
}

echo "   -> Archivo transferido con éxito.\n";

// =========================================================================
// PASO 3: Actualizar el título del video y publicarlo en el grupo
// =========================================================================
echo "3. Esperando 3 segundos, asignando título y publicando en el grupo...\n";
sleep(3);

// 3A. Cambiar el título interno del video (video.update)
$updateParams = [
    'application_key' => $appKey,
    'format'          => 'json',
    'gid'             => $groupId,
    'method'          => 'video.update',
    'title'           => $videoTitle,
    'vid'             => $videoId,
];
llamarApiOk($updateParams, $accessToken, $sessionSecretKey);
echo "   -> Título actualizado a: $videoTitle\n";

// 3B. Publicar el video en el muro del grupo (mediatopic.post)
$attachment = json_encode([
    'media' => [
        [
            'type' => 'text',
            'text' => $videoTitle
        ],
        [
            'type' => 'movie',
            'list' => [
                ['id' => (string)$videoId]
            ]
        ]
    ]
], JSON_UNESCAPED_UNICODE);

$postParams = [
    'application_key' => $appKey,
    'attachment'      => $attachment,
    'format'          => 'json',
    'gid'             => $groupId,
    'method'          => 'mediatopic.post',
    'type'            => 'GROUP_THEME',
];

$resPost = llamarApiOk($postParams, $accessToken, $sessionSecretKey);
echo "   -> Publicado en el grupo. ID de post: " . json_encode($resPost) . "\n";

// =========================================================================
// PASO 4: Obtener el enlace final de OK.ru (video.get)
// =========================================================================
echo "4. Recuperando enlaces del video...\n";

$getParams = [
    'application_key' => $appKey,
    'fields'          => 'video.id,video.title,video.permalink',
    'format'          => 'json',
    'method'          => 'video.get',
    'vids'            => $videoId,
];

if (!empty($groupId)) {
    $getParams['gid'] = $groupId;
}

$step4 = llamarApiOk($getParams, $accessToken, $sessionSecretKey);

// Extraemos los enlaces de la respuesta (con respaldo manual por si aún está procesando)
$videoInfo = $step4['videos'][0] ?? [];
$urlDirecta = $videoInfo['permalink'] ?? "https://ok.ru/video/" . $videoId;
$urlEmbed   = "https://ok.ru/videoembed/" . $videoId;

echo "\n=======================================================\n";
echo "¡SUBIDA COMPLETADA CON ÉXITO!\n";
echo "ID del Video : $videoId\n";
echo "Enlace OK.ru : $urlDirecta\n";
echo "Enlace Embed : $urlEmbed\n";
echo "=======================================================\n";
