# Upload Videos to OK.RU
Esta aplicación posibilita la subida de un video a un Grupo de Ok.Ru y devuelve la URL con el enlace al video.

**Requisitos**

- Estar registrado (o en su defecto registrar una cuenta) en Ok.Ru.
- Crear en Ok.Ru una aplicacion --> `Application type --> OAuth app`
- Crear un grupo.
- Solicitar permisos para gestion de videos al soporte de Ok.Ru mediante un email (Consultar **Solicitud-Permiso-Video.md**)
- Los permisos MINIMOS necesarios de la aplicacion antes de generar el **Unlimited access_token** deben de ser los siguientes:
```
Access to personal information through OAuth (VALUABLE_ACCESS)
VIDEO_CONTENT
Receiving long tokens OAuth (LONG_ACCESS_TOKEN)
Group management (GROUP_CONTENT)
```
Cumplimentar las variables en `simple_ upload_okru.php` con los datos necesarios:

````
// =========================================================================
// CONFIGURACIÓN
// =========================================================================
$appKey           = ''; // Public Key
$appSecret        = ''; // Clave secreta global (PutAppSecKey)
$accessToken      = ''; // -n-UNLIMITED_ACCESS_TOKEN_COMPLETO
$sessionSecretKey = ''; // SESSION_SECRET_KEY
$groupId          = ''; // https://ok.ru/group/xxxxxxxxxxxxxxxxxx
````
