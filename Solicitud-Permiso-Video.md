# Solicitar subida de videos a Ok.Ru

Plantilla en inglés para solicitar al equipo de soporte de **OK.ru** que habilite la posibilidad de subir vídeos directamente a un grupo.

**Email to OK.ru API Support (Groups)** api-support@ok.ru
```
**Subject:** API Permission Request: VIDEO_CONTENT & GROUP_CONTENT (App ID: [YOUR_APP_ID])

Hello OK.ru API Support Team,

I am writing to request access to the **VIDEO_CONTENT** permission (along with **GROUP_CONTENT** and **VALUABLE_ACCESS**, if not already enabled) for my application.

Here are the details of the application:

-   **App ID:** [YOUR_APP_ID]
-   **App Name:** [YOUR_APP_NAME]
-   **Website / App URL:** [YOUR_WEBSITE_OR_APP_URL]
-   **Requested Permissions:** VIDEO_CONTENT, GROUP_CONTENT, VALUABLE_ACCESS

**Use Case Description:**
Our application is a content management tool designed for community managers and group administrators. It allows authorized users to upload and publish video content directly to the OK.ru groups they manage. To enable this functionality, our integration needs to call the video upload methods (such as `video.getUploadUrl` and `video.update` using the `gid` parameter) on behalf of authenticated group admins who explicitly grant permission.

Please let me know if you need any additional information or screenshots of our implementation to review this request.

Thank you for your time and assistance.

Best regards,

[YOUR_NAME]
[YOUR_ROLE / COMPANY_NAME]
[YOUR_CONTACT_EMAIL]
```

### Recomendaciones

- Sustituir los campos entre corchetes por los datos del grupo.
- Enviar la solicitud desde la cuenta del administrador del grupo.
