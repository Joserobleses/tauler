<?php
/**
 * Textos de las páginas legales públicas (castellano, base).
 * Las claves se mezclan con lang/legal_<idioma>.php desde I18n::legal().
 * Marcadores disponibles: {{holder_name}}, {{holder_nif}}, {{holder_address}},
 * {{holder_email}}, {{dpo_email}}, {{app_name}}, {{website_url}}.
 * El HTML permitido en los cuerpos es contenido estático de confianza.
 */
return [
    // Interfaz común
    'skip' => 'Saltar al contenido legal',
    'back_login' => 'Volver al acceso',
    'back_app' => 'Volver al panel',
    'last_updated' => 'Última actualización: diciembre de 2026',
    'pending_value' => '[pendiente de configurar]',
    'pending_notice' => 'La información identificativa del titular que aparece marcada como pendiente aún no se ha configurado. Se completará en los ajustes de la organización.',
    'legal_docs_aria' => 'Documentos legales',
    'lang_switch_aria' => 'Cambiar idioma',
    'footer_rights' => 'Todos los derechos reservados.',

    // Aviso legal
    'legal_aviso_title' => 'Aviso legal',
    'legal_aviso_meta' => 'Información legal e identificación del titular de la plataforma Tauler (LSSI-CE).',
    'legal_aviso_intro' => 'Este aviso legal regula el acceso y uso de la plataforma {{app_name}} (en adelante, «la Plataforma»), accesible en {{website_url}}, conforme al artículo 10 de la Ley 34/2002 de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE).',
    'legal_aviso_s1_title' => '1. Titular de la plataforma',
    'legal_aviso_s1_body' => '<p><strong>Titular:</strong> {{holder_name}}<br><strong>NIF/CIF:</strong> {{holder_nif}}<br><strong>Domicilio:</strong> {{holder_address}}<br><strong>Correo electrónico:</strong> {{holder_email}}</p><p>Si el titular es una entidad del sector público, le resulta además aplicable la Ley 19/2014, de 29 de diciembre, de transparencia, acceso a la información pública y buen gobierno de Cataluña.</p>',
    'legal_aviso_s2_title' => '2. Objeto y condiciones de uso',
    'legal_aviso_s2_body' => '<p>La Plataforma es una herramienta de apoyo a equipos de orientación laboral para gestionar candidaturas, formaciones, autocandidaturas, agenda, comunicaciones y acompañamiento. El acceso se realiza mediante credenciales nominales facilitadas por la entidad responsable.</p><p>El usuario se compromete a usar la Plataforma de forma lícita, diligente y respetuosa, a no suplantar la identidad de terceros, a no extraer datos de forma masiva o no autorizada y a no introducir contenidos ilícitos o maliciosos.</p>',
    'legal_aviso_s3_title' => '3. Propiedad intelectual e industrial',
    'legal_aviso_s3_body' => '<p>El código fuente, el diseño, la marca {{app_name}}, los textos y los elementos gráficos de la Plataforma pertenecen a su titular o se usan con licencia. Queda prohibida su reproducción, distribución o transformación sin autorización expresa, salvo los usos permitidos por la ley.</p><p>Los datos personales y contenidos que introducen los usuarios (currículums, notas, mensajes, documentos) pertenecen a sus respectivos titulares y no se ceden a terceros salvo las cesiones necesarias para prestar el servicio o las exigidas por ley.</p>',
    'legal_aviso_s4_title' => '4. Responsabilidad y servicios de terceros',
    'legal_aviso_s4_body' => '<p>El titular adopta medidas razonables de seguridad, disponibilidad y actualización, pero no puede garantizar la ausencia total de interrupciones o errores. En la medida permitida por la ley, no responde de daños derivados del uso indebido de la Plataforma o de la indisponibilidad de servicios ajenos.</p><p>Algunas funciones cargan servicios de terceros únicamente cuando el usuario accede a ellas: videollamadas (Jitsi Meet), pizarra colaborativa (WBO), mapas (OpenStreetMap/Nominatim), vídeos incrustados (YouTube) y enlaces a portales de empleo. Dichos servicios se rigen por sus propias políticas y condiciones.</p>',
    'legal_aviso_s5_title' => '5. Protección de datos e inteligencia artificial',
    'legal_aviso_s5_body' => '<p>El tratamiento de datos personales se rige por la Política de privacidad y la Política de cookies. Las funciones de inteligencia artificial (Copilot) se utilizan para preparar borradores y sugerencias con anonimización previa y revisión humana obligatoria; no toman decisiones automatizadas con efectos jurídicos sobre las personas, conforme al RGPD y al Reglamento (UE) 2024/1689 (EU AI Act).</p>',
    'legal_aviso_s6_title' => '6. Legislación aplicable y jurisdicción',
    'legal_aviso_s6_body' => '<p>Este aviso se rige por la legislación española. Para cualquier controversia se acudirá a los juzgados y tribunales que resulten competentes conforme al domicilio del titular y a la normativa de protección de consumidores y usuarios cuando sea aplicable.</p>',
    'legal_aviso_s7_title' => '7. Modificaciones y contacto',
    'legal_aviso_s7_body' => '<p>El titular puede actualizar este aviso para adaptarlo a cambios normativos o técnicos; la fecha de la última actualización figura en la cabecera de esta página. Para cualquier duda puedes escribir a {{holder_email}}.</p>',

    // Política de privacidad
    'legal_privacidad_title' => 'Política de privacidad',
    'legal_privacidad_meta' => 'Información sobre el tratamiento de datos personales conforme al RGPD, la LOPDGDD y el EU AI Act.',
    'legal_privacidad_intro' => 'Esta política explica cómo se tratan los datos personales en la plataforma {{app_name}}, de acuerdo con el Reglamento (UE) 2016/679 (RGPD), la Ley Orgánica 3/2018 (LOPDGDD) y el Reglamento (UE) 2024/1689 (EU AI Act).',
    'legal_privacidad_s1_title' => '1. Responsable del tratamiento',
    'legal_privacidad_s1_body' => '<p><strong>Responsable:</strong> {{holder_name}}<br><strong>NIF/CIF:</strong> {{holder_nif}}<br><strong>Domicilio:</strong> {{holder_address}}<br><strong>Correo de privacidad:</strong> {{holder_email}}<br><strong>Delegado de Protección de Datos (DPO):</strong> {{dpo_email}}</p>',
    'legal_privacidad_s2_title' => '2. Datos personales tratados',
    'legal_privacidad_s2_body' => '<p>Se tratan datos identificativos y de contacto (nombre, correo, teléfono), currículum y experiencia, vídeo-CV, candidaturas y autocandidaturas, formación, citas de agenda, mensajes de chat, credenciales de portales de empleo (cifradas con AES-256) y datos técnicos de seguridad (IP, fecha y hora, registros de auditoría). Los datos de terceros que aporten los usuarios deben contar con base legitimadora de quien los aporta.</p>',
    'legal_privacidad_s3_title' => '3. Finalidades y bases jurídicas',
    'legal_privacidad_s3_body' => '<ul><li><strong>Prestar el servicio</strong> de gestión de orientación laboral: base contractual (art. 6.1.b RGPD).</li><li><strong>Gestionar candidaturas, formación y acompañamiento</strong>: ejecución del servicio, interés legítimo o consentimiento cuando corresponda.</li><li><strong>Comunicaciones y notificaciones</strong>: consentimiento o interés legítimo en la relación con el usuario.</li><li><strong>Seguridad, auditoría y prevención del fraude</strong>: interés legítimo (art. 6.1.f RGPD).</li><li><strong>Cumplir obligaciones legales</strong>: art. 6.1.c RGPD.</li><li><strong>Funciones de IA (Copilot)</strong>: consentimiento específico en el CV digital, anonimización previa y supervisión humana.</li></ul>',
    'legal_privacidad_s4_title' => '4. Plazos de conservación',
    'legal_privacidad_s4_body' => '<p>Los datos se conservan mientras se mantenga la relación con la entidad o el usuario y, después, durante los plazos de prescripción legal y de responsabilidad. Los registros de auditoría y copias de seguridad tienen plazos limitados. Transcurridos esos plazos, los datos se suprimen o anonimizan de forma irreversible.</p>',
    'legal_privacidad_s5_title' => '5. Destinatarios y servicios de terceros',
    'legal_privacidad_s5_body' => '<p>No se ceden datos a terceros salvo obligación legal o autorización. Pueden acceder como encargados del tratamiento los proveedores de alojamiento, mantenimiento y seguridad, con contrato conforme al art. 28 RGPD. Algunas funciones cargan servicios de terceros sólo cuando el usuario accede a ellas (Jitsi Meet, WBO, OpenStreetMap/Nominatim, YouTube); esos servicios aplican sus propias políticas. Si hay transferencias internacionales, se amparan en decisiones de adecuación o garantías del art. 44 y siguientes del RGPD.</p>',
    'legal_privacidad_s6_title' => '6. Tus derechos',
    'legal_privacidad_s6_body' => '<p>Puedes ejercer los derechos de acceso, rectificación, supresión, limitación del tratamiento, portabilidad, oposición y a no ser objeto de decisiones automatizadas, así como retirar tu consentimiento, escribiendo a {{holder_email}} o a {{dpo_email}}. La aplicación permite exportar tus datos en JSON y solicitar el borrado desde las opciones de privacidad. Si consideras que no se han atendido correctamente, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>',
    'legal_privacidad_s7_title' => '7. Seguridad y decisiones automatizadas',
    'legal_privacidad_s7_body' => '<p>Se aplican medidas técnicas y organizativas como cifrado de credenciales sensibles, hash de contraseñas, control de acceso por roles, sesiones con caducidad, registros de auditoría y copias de seguridad. La inteligencia artificial se usa como apoyo a la orientación: el texto se anonimiza antes de analizarlo, las sugerencias requieren revisión humana y no se toman decisiones automatizadas que produzcan efectos jurídicos o significativos (art. 22 RGPD; art. 14 EU AI Act).</p>',
    'legal_privacidad_s8_title' => '8. Menores de edad',
    'legal_privacidad_s8_body' => '<p>El servicio se dirige a personas con capacidad de obrar suficiente. Si se usara con personas menores de 14 años, será necesario el consentimiento o autorización de sus representantes legales. Puedes contactar con {{holder_email}} para cualquier aclaración.</p>',

    // Política de cookies
    'legal_cookies_title' => 'Política de cookies',
    'legal_cookies_meta' => 'Información sobre las cookies estrictamente necesarias utilizadas por Tauler.',
    'legal_cookies_intro' => 'Esta política informa sobre el uso de cookies y tecnologías similares en {{app_name}}, conforme al artículo 22.2 de la LSSI-CE y a la normativa de protección de datos.',
    'legal_cookies_s1_title' => '1. Qué son las cookies',
    'legal_cookies_s1_body' => '<p>Las cookies son pequeños archivos que el navegador almacena para recordar información. La Plataforma utiliza únicamente cookies técnicas estrictamente necesarias para prestar el servicio solicitado, por lo que no requiere un banner de consentimiento previo.</p>',
    'legal_cookies_s2_title' => '2. Cookies utilizadas',
    'legal_cookies_s2_body' => '<p>Se utiliza una única cookie de sesión, gestionada por PHP (normalmente llamada <strong>PHPSESSID</strong>), de titularidad propia, de tipo técnico y duración de sesión (se elimina al cerrar el navegador o al caducar la sesión). Su finalidad es mantener la sesión autenticada, recordar la preferencia de idioma invitada y proteger los formularios frente a CSRF. No se usa para publicidad, perfilado ni análisis.</p>',
    'legal_cookies_s3_title' => '3. Servicios de terceros',
    'legal_cookies_s3_body' => '<p>No se instalan cookies analíticas, publicitarias ni de redes sociales. Al abrir de forma voluntaria la videollamada (Jitsi Meet), la pizarra (WBO) o un vídeo incrustado (YouTube), el navegador carga iframes de terceros que pueden establecer sus propias cookies; su uso se rige por las políticas de esos servicios. Los mapas de OpenStreetMap y la geocodificación inversa de Nominatim se solicitan al navegador sólo cuando se usan esas funciones.</p>',
    'legal_cookies_s4_title' => '4. Cómo gestionar las cookies',
    'legal_cookies_s4_body' => '<p>Puedes configurar tu navegador para bloquear o eliminar cookies. Ten en cuenta que bloquear la cookie de sesión impide iniciar sesión y usar la Plataforma. Para dudas sobre cookies, escribe a {{holder_email}}.</p>',
    'legal_cookies_s5_title' => '5. Actualizaciones',
    'legal_cookies_s5_body' => '<p>Esta política puede actualizarse si cambian las cookies utilizadas o la normativa aplicable. La fecha de la última revisión se indica en la cabecera de esta página.</p>',

    // Declaración de accesibilidad
    'legal_accesibilidad_title' => 'Declaración de accesibilidad',
    'legal_accesibilidad_meta' => 'Compromiso de accesibilidad y conformidad con WCAG 2.1 AA, UNE-EN 301549, la Llei 13/2014 y el Decret 56/2009.',
    'legal_accesibilidad_intro' => '{{holder_name}} se compromete a que la plataforma {{app_name}} sea accesible para todas las personas, de acuerdo con las pautas WCAG 2.1 nivel AA y la norma UNE-EN 301549.',
    'legal_accesibilidad_s1_title' => '1. Marco normativo',
    'legal_accesibilidad_s1_body' => '<p>En Cataluña resultan aplicables la Llei 13/2014, de 30 de octubre, de accesibilidad, y el Decret 56/2009, de 7 de abril, para la promoción de la accesibilidad de las tecnologías digitales. Si el titular es una entidad del sector público, se añade la Llei 19/2014 de transparencia y acceso a la información pública.</p>',
    'legal_accesibilidad_s2_title' => '2. Medidas adoptadas',
    'legal_accesibilidad_s2_body' => '<ul><li>Estructura semántica con encabezados jerárquicos, regiones y enlaces de salto al contenido.</li><li>Idioma declarado en la página y en los cambios de idioma.</li><li>Navegación mediante teclado en menús, desplegables y calendario, con indicador de foco visible.</li><li>Contraste de texto revisado para cumplir el nivel AA y colores configurables por la entidad.</li><li>Iconos decorativos ocultos a lectores de pantalla y etiquetas ARIA traducidas.</li><li>Formularios con etiquetas, mensajes de error y estados anunciados con roles ARIA.</li><li>Respeto de la preferencia <code>prefers-reduced-motion</code> y estilos de impresión específicos.</li></ul>',
    'legal_accesibilidad_s3_title' => '3. Limitaciones conocidas',
    'legal_accesibilidad_s3_body' => '<p>La accesibilidad es un proceso continuo. Las plantillas heredadas pueden incluir iconos decorativos o textos pendientes de traducción, y algunos servicios de terceros incrustados (Jitsi Meet, WBO, YouTube, mapas) no están bajo nuestro control, por lo que su conformidad no se puede garantizar. Seguimos revisando y corrigiendo barreras.</p>',
    'legal_accesibilidad_s4_title' => '4. Comunicación de barreras y contacto',
    'legal_accesibilidad_s4_body' => '<p>Si encuentras una barrera de accesibilidad, escríbenos a {{holder_email}} (o a {{dpo_email}} si afecta a datos personales), indicando la página, la acción que intentabas realizar, el dispositivo y el navegador utilizados. Responderemos en un plazo razonable e intentaremos ofrecer una alternativa de acceso.</p>',
    'legal_accesibilidad_s5_title' => '5. Evaluación y actualización',
    'legal_accesibilidad_s5_body' => '<p>Se realizan revisiones periódicas, pruebas automáticas y manuales con lectores de pantalla y navegación por teclado. El objetivo es mantener el nivel WCAG 2.1 AA y avanzar hacia WCAG 2.2 AA en futuras revisiones.</p>',
];
