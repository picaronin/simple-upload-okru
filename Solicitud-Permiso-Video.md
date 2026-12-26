# Solicitar subida de videos a Ok.Ru

Plantilla en inglés para solicitar al equipo de soporte de **OK.ru** que habilite la posibilidad de subir vídeos directamente a un grupo.

**Email to OK.ru API Support (Groups)** api-support@ok.ru
```
**Subject:** API Permission Request: VIDEO\_CONTENT & GROUP\_CONTENT (App ID: \[YOUR\_APP\_ID\])

Hello OK.ru API Support Team,

I am writing to request access to the **VIDEO\_CONTENT** permission (along with **GROUP\_CONTENT** and **VALUABLE\_ACCESS**, if not already enabled) for my application.

Here are the details of the application:

-   **App ID:** \[YOUR\_APP\_ID\]
-   **App Name:** \[YOUR\_APP\_NAME\]
-   **Website / App URL:** \[YOUR\_WEBSITE\_OR\_APP\_URL\]
-   **Requested Permissions:** VIDEO\_CONTENT, GROUP\_CONTENT, VALUABLE\_ACCESS

**Use Case Description:**
Our application is a content management tool designed for community managers and group administrators. It allows authorized users to upload and publish video content directly to the OK.ru groups they manage. To enable this functionality, our integration needs to call the video upload methods (such as `video.getUploadUrl` and `video.update` using the `gid` parameter) on behalf of authenticated group admins who explicitly grant permission.

Please let me know if you need any additional information or screenshots of our implementation to review this request.

Thank you for your time and assistance.

Best regards,

\[YOUR\_NAME\]
\[YOUR\_ROLE / COMPANY\_NAME\]
\[YOUR\_CONTACT\_EMAIL\]
```

### Recomendaciones

- Sustituir los campos entre corchetes por los datos del grupo.
- Envíar la solicitud desde la cuenta del administrador del grupo.
