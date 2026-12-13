---
title: "DFX Feed for Telegram Channels: el manual"
plugin_version: 2.1.3
language: es
translation: en.md
---

# DFX Feed for Telegram Channels: el manual

Este plugin copia las publicaciones de un canal de Telegram en tu WordPress y las muestra donde quieras: en una página, en una barra lateral, dentro de un diseño de Elementor. Tú sigues publicando en Telegram como siempre (que es donde ya está tu gente), y la web se pone al día sola, con fotos y stickers incluidos.

Lo hace a través de un bot de Telegram que creas tú y que solo es tuyo. El bot está en tu canal como administrador, recibe cada publicación nueva, y el plugin guarda cada una en WordPress. A partir de ahí tu web no depende de Telegram para enseñarlas: son tuyas, en tu propia base de datos.

He escrito este manual para la versión 2.1.3. Todo lo que cuenta está en la versión gratuita de WordPress.org; no hay versión de pago.

Las capturas salen de una web de demostración, la del Huerto Vecinal La Vega, cuyo canal avisa de jornadas de trabajo, cosechas y algún que otro cambio del código de la puerta. Tu canal hablará de otras cosas, pero las pantallas serán las mismas.

Un aviso sobre los nombres: el plugin está traducido al español casi entero, pero algunos textos de la página de ajustes (las instrucciones de arriba y los resultados de **Probar conexión** y de la recarga de mensajes) salen en inglés hasta que se traduzcan en translate.wordpress.org, y lo mismo pasa con algún rótulo suelto de los bloques, como **Font Family**. Cuando cito un botón o un campo, lo escribo tal y como aparece en pantalla.

## Índice

1. [Instalación](#instalación)
2. [Cómo funciona, en dos párrafos](#cómo-funciona-en-dos-párrafos)
3. [Crear el bot y añadirlo a tu canal](#crear-el-bot-y-añadirlo-a-tu-canal)
4. [La página de ajustes](#la-página-de-ajustes)
5. [Probar la conexión](#probar-la-conexión)
6. [Cargar los mensajes por primera vez](#cargar-los-mensajes-por-primera-vez)
7. [Mostrar el canal: los shortcodes](#mostrar-el-canal-los-shortcodes)
8. [Mostrar el canal: los bloques](#mostrar-el-canal-los-bloques)
9. [Mostrar el canal: Elementor](#mostrar-el-canal-elementor)
10. [Cómo se ve un mensaje](#cómo-se-ve-un-mensaje)
11. [Gestionar los mensajes](#gestionar-los-mensajes)
12. [Cómo se mantienen al día los mensajes](#cómo-se-mantienen-al-día-los-mensajes)
13. [Fotos, stickers y el token de tu bot](#fotos-stickers-y-el-token-de-tu-bot)
14. [Cambiar el HTML desde tu tema](#cambiar-el-html-desde-tu-tema)
15. [La pestaña Más plugins](#la-pestaña-más-plugins)
16. [Problemas y preguntas frecuentes](#problemas-y-preguntas-frecuentes)
17. [Para desarrolladores](#para-desarrolladores)

## Instalación

Necesitas WordPress 5.0 o posterior y PHP 7.4 o posterior. Elementor es opcional: los widgets solo aparecen si está activo.

En el escritorio de WordPress, ve a **Plugins → Añadir nuevo**, busca «DFX Feed for Telegram Channels» y pulsa **Instalar ahora** y luego **Activar**. Aparece un menú nuevo, **Mensajes de Telegram**, con dos entradas: **Todos los mensajes** y **Ajustes**.

## Cómo funciona, en dos párrafos

Telegram deja que un bot lea un canal cuando el bot es uno de sus administradores. Cada vez que alguien publica, Telegram guarda la publicación para el bot durante un tiempo, y el plugin la recoge (cada dos minutos en segundo plano, y también cuando alguien visita una página con el feed). Cada publicación se convierte en un «mensaje de Telegram» de WordPress, con su fecha, su texto, su formato y su foto o sticker.

Hay un límite que conviene saber desde el principio, porque es de Telegram y ningún plugin puede saltárselo: **un bot solo ve lo que se publica después de que entra en el canal.** Las publicaciones antiguas de tu canal no llegarán nunca a tu web. Si tu canal es nuevo, perfecto; si tiene años de historia, la web empieza el día en que añadas el bot.

## Crear el bot y añadirlo a tu canal

Esto se hace en Telegram, no en WordPress, y lleva cinco minutos.

1. En Telegram, abre una conversación con [@BotFather](https://t.me/botfather), el bot oficial de Telegram para crear bots.
2. Mándale `/newbot`. Te pedirá un nombre (el que quieras, como «Web del huerto») y un nombre de usuario que termine en `bot` (como `huerto_lavega_web_bot`).
3. BotFather te contesta con el **token** del bot: una cadena larga del estilo `7000000001:AAF...`. Cópiala. Ese token es la contraseña del bot, así que no lo publiques en ningún sitio.
4. Abre tu canal, ve a **Administradores → Añadir administrador**, busca el bot por su nombre de usuario y añádelo. No necesita ningún permiso especial: con ser administrador le basta para recibir las publicaciones.

El bot sirve para todos los canales que quieras: añádelo como administrador en cada uno.

### Canales privados

Los canales privados también funcionan, siempre que el bot sea administrador. Como no tienen nombre de usuario público, usarás su ID numérico (algo como `-1001234567890`) allí donde este manual dice `@tucanal`. Lo más fácil para averiguarlo es reenviar una publicación del canal a un bot como @userinfobot.

## La página de ajustes

Ve a **Mensajes de Telegram → Ajustes**. Arriba hay un recordatorio de los pasos anteriores, y debajo los tres ajustes:

![La página de ajustes, con el token del bot, el canal de prueba y el número de mensajes por defecto](images/es/settings.png)

- **Token de bot de Telegram**: el token que te dio BotFather. Pégalo y guarda. Sin él, el plugin no hace nada.
- **Nombre de usuario del canal de prueba (opcional)**: un canal para usar con los botones de prueba y de recarga de más abajo, con su `@`. No limita nada: cada shortcode, bloque o widget dice qué canal muestra, y pueden ser todos distintos.
- **Recuento de mensajes por defecto**: cuántos mensajes muestra un feed cuando no dice otra cosa. Entre 1 y 100; 10 de serie.

Pulsa **Guardar los ajustes**.

## Probar la conexión

Debajo del formulario, **Probar conexión** comprueba, con el token y el canal de prueba que has guardado, las tres cosas que suelen fallar: que el canal existe y el bot lo ve, que el bot es administrador, y que hay publicaciones esperando.

![El resultado de Probar conexión: se ha encontrado el canal, el bot es administrador y hay mensajes disponibles](images/es/settings-test.png)

Si la última línea dice que no hay mensajes, no es un error: significa que no se ha publicado nada desde que entró el bot. Publica algo en el canal y vuelve a probar.

## Cargar los mensajes por primera vez

Los mensajes llegan solos, pero no hace falta esperar. En **Volver a cargar mensajes de Telegram**, escribe el canal (viene relleno con el canal de prueba) y pulsa **Volver a cargar todos los mensajes**. El plugin recoge todo lo que Telegram tiene esperando para el bot y lo guarda.

![La sección de recarga después de recargar: los mensajes se han guardado](images/es/settings-reload.png)

Puedes repetirlo sin miedo: los mensajes ya guardados no se duplican, y los que se han editado en Telegram se actualizan.

## Mostrar el canal: los shortcodes

Hay dos formas de mostrar un canal, y cada una tiene su shortcode. Ponlos en cualquier página, entrada o widget de texto.

**El feed** muestra los últimos mensajes, primero el más reciente. Es lo que pondrías en la portada o en una barra lateral:

```
[dfxfftc_channel_feed channel="@huerto_lavega" count="5"]
```

![Una página con el feed: los últimos mensajes del canal, con sus fechas, autores, fotos y stickers](images/es/frontend-feed.png)

**El explorador** muestra la historia entera del canal (hasta los últimos 200 mensajes), para una página de «archivo»:

```
[dfxfftc_channel_browser channel="@huerto_lavega"]
```

![Una página con el explorador: la historia del canal en una disposición más compacta](images/es/frontend-browser.png)

| Atributo | Shortcode | Qué hace |
|---|---|---|
| `channel` | Los dos | El canal, con su `@`, o su ID numérico si es privado. Obligatorio. |
| `count` | Solo el feed | Cuántos mensajes mostrar. Si no lo pones, el **Recuento de mensajes por defecto** de los ajustes. |

## Mostrar el canal: los bloques

En el editor de bloques hay dos bloques con las mismas dos vistas: **Feed for Telegram Channels** y **Explorador de canales de Telegram**. Busca «Telegram» en el insertador. El editor enseña los mensajes reales mientras configuras el bloque, así que ves lo mismo que verán tus visitantes.

Los ajustes del bloque, en la barra lateral, están repartidos en tres pestañas. **Ajustes** tiene el canal (**Nombre de usuario del canal**) y, en el feed, el **Número de mensajes**:

![El bloque del feed en el editor, con su pestaña Ajustes: nombre de usuario del canal y número de mensajes](images/es/block-settings.png)

**Estilos de bloque** viste la caja que contiene todos los mensajes: color de fondo, borde (estilo, ancho, color y radio), relleno, margen y sombra. La sombra tiene cinco tamaños ya hechos, una interior, y **Personalizado** para escribir tu propia sombra en CSS.

![La pestaña Estilos de bloque, con el fondo, el borde, los espacios y la sombra del contenedor](images/es/block-styles.png)

**Estilos de mensaje** hace lo mismo con cada mensaje, y añade **Tipografía**: fuente, tamaño y color de la fecha, del autor y del texto, cada uno por su lado.

![La pestaña Estilos de mensaje, con la caja de cada mensaje y la tipografía de la fecha, el autor y el texto](images/es/block-message-styles.png)

Lo que dejes vacío toma el aspecto de tu tema. En la web de demostración el bloque tiene un fondo verde muy claro, los mensajes en blanco con un borde fino, y verdes para la fecha y el autor:

![El bloque del feed con estilos, tal y como lo ven los visitantes](images/es/frontend-block.png)

Los estilos de cada bloque solo se aplican a ese bloque, así que puedes tener dos feeds del mismo canal con aspectos distintos en la misma página.

## Mostrar el canal: Elementor

Si Elementor está activo, su panel tiene una categoría **Feed de Telegram** con dos widgets, otra vez los mismos dos: **Feed for Telegram Channels** y **Explorador de canales de Telegram**. Busca «telegram» en el panel y arrastra uno a tu diseño.

![El editor de Elementor: los dos widgets en el panel y el feed en la página](images/es/elementor-widgets.png)

La pestaña **Contenido** tiene el canal y el número de mensajes; la pestaña **Estilo**, el fondo, el radio y los espacios del contenedor y de cada mensaje, y la tipografía de la fecha, el autor y el texto, con los controles propios de Elementor.

## Cómo se ve un mensaje

Cada mensaje muestra, de arriba abajo:

- **La fecha y la hora** en que se publicó, con la zona horaria y el formato de fecha de tu web (**Ajustes → Generales**).
- **«(editado)»**, si se cambió en Telegram después de publicarlo. Pasa el ratón por encima para ver cuándo.
- **El autor**, si el canal firma sus publicaciones (en Telegram, **Firmar mensajes** en los ajustes del canal).
- **La foto, el sticker o la miniatura del vídeo**, si la tiene.
- **El texto**, con su formato: negrita, cursiva, subrayado, tachado, código, citas, enlaces, direcciones de correo, teléfonos, menciones y hashtags, tal y como se escribieron.

Los visitantes pueden pulsar una foto para verla en grande. El visor amplía con los botones o con la rueda del ratón, deja arrastrar la foto ampliada, y se cierra con el botón, pulsando fuera o con Escape.

![Una foto abierta en el visor, con los botones de zoom](images/es/frontend-lightbox.png)

Los **stickers** se muestran en los tres tipos de Telegram: los fijos, los animados (que se mueven, como en Telegram) y los de vídeo. Los **vídeos** se muestran con su miniatura y el texto debajo: el plugin no descarga el vídeo en sí.

Un mensaje sin nada que enseñar (sin texto, foto ni sticker, como una encuesta o una nota de voz) se salta.

## Gestionar los mensajes

**Mensajes de Telegram → Todos los mensajes** lista todo lo que el plugin ha guardado, primero lo más reciente, con una vista previa del texto, el canal, el autor (la firma de la publicación, o el nombre y el usuario de quien la envió), si tiene medios (un sticker o una foto), su número en Telegram, si está visible y la fecha.

![La lista de mensajes, filtrada por canal, con las acciones de fila del primero](images/es/messages-list.png)

- **Filtrar por canal**: el desplegable de encima de la lista. Con un canal elegido, el botón **Actualizar mensajes** de al lado recoge en el momento las publicaciones nuevas de ese canal.
- **Ver en Telegram**: abre la publicación en Telegram (solo funciona con canales públicos).
- **Ocultar / Mostrar**: oculta un mensaje de la web sin borrarlo. Un mensaje oculto sigue en la lista, marcado como Oculto, y puedes volver a mostrarlo cuando quieras. Útil para una publicación de prueba o una que solo tenía sentido un día.
- **Papelera**: lo quita de la web. No vuelve en la siguiente actualización, aunque Telegram siga teniéndolo (eso sí, puedes restaurarlo desde la papelera, como cualquier entrada).
- **Acciones en lote**: marca varios mensajes y elige **Ocultar**, **Mostrar** o **Mover a la papelera** en **Acciones en lote**.

Aquí no se pueden crear mensajes: solo llegan desde Telegram. **Editar** sí abre uno en el editor, pero lo que cambies ahí se queda solo en tu web, y la siguiente edición de esa publicación en Telegram lo sobrescribe. Para corregir un mensaje, edítalo en Telegram y la web le seguirá.

### Borrar un mensaje en Telegram

Esto merece su propio apartado porque pilla a la gente por sorpresa: **cuando borras una publicación en Telegram, la web no se entera.** Telegram avisa a los bots de las publicaciones nuevas y de las ediciones, pero no de los borrados. Así que, después de borrar algo en el canal, muévelo también aquí a la papelera (u ocúltalo).

## Cómo se mantienen al día los mensajes

Dos cosas mantienen la web al paso del canal, y no tienes que configurar ninguna:

- **Una tarea en segundo plano cada dos minutos.** Recoge las publicaciones nuevas y las ediciones de todos los canales que el plugin conoce. Usa las tareas programadas de WordPress (WP-Cron), que solo se ejecutan cuando alguien visita la web; en una web con muy pocas visitas pueden llegar tarde. Si es tu caso, configura un cron de verdad en tu servidor que llame a `wp-cron.php` cada pocos minutos (tu proveedor de alojamiento sabrá cómo).
- **Cuando alguien abre una página con el feed**, si el canal lleva diez minutos sin actualizarse, el plugin lo actualiza en ese momento. Es la red de seguridad de las webs tranquilas.

Las ediciones llegan en la siguiente actualización: el texto se sustituye y el mensaje lleva su marca de «(editado)». Telegram solo guarda las publicaciones para el bot durante un día, más o menos, así que si tu web pasa más tiempo que eso sin actualizarse (ni visitas ni cron), las publicaciones de esos días se pierden para la web. En una web con aunque sea unas pocas visitas al día, no pasa.

Al desactivar el plugin se quita la tarea en segundo plano; los mensajes guardados se quedan donde estaban.

## Fotos, stickers y el token de tu bot

Las direcciones de los archivos de Telegram llevan dentro el token del bot. Si el plugin las pusiera en tus páginas, cualquiera podría leer tu token en el código fuente y usar tu bot. Por eso no lo hace nunca: las fotos y los stickers se sirven desde tu propia web (a través de `admin-ajax.php`), que los pide a Telegram la primera vez y guarda una copia en `wp-content/uploads/dfxfftc-cache/`. A partir de ahí se cargan desde tu servidor, y Telegram ni se entera de quién los mira.

Esa carpeta se puede borrar cuando quieras: los archivos se vuelven a descargar según hagan falta.

## Cambiar el HTML desde tu tema

Si los estilos de los bloques no te bastan, puedes sustituir el HTML entero. Copia `templates/feed.php` o `templates/browser.php` del plugin en una carpeta `dfxfftc` de tu tema (mejor, de tu tema hijo):

```
wp-content/themes/tu-tema/dfxfftc/feed.php
wp-content/themes/tu-tema/dfxfftc/browser.php
```

El plugin usará tu copia en lugar de la suya, en los shortcodes, en los bloques y en los widgets de Elementor. La plantilla recibe `$messages` (la lista de mensajes, cada uno con `id`, `date`, `edit_date`, `text`, `entities`, `media`, `file_id`, `sticker`, `sticker_type`, `emoji` y `author`), `$channel` y `$wrapper_class`. Parte de la original, que enseña cómo montar la dirección de la foto y dar formato al texto, y sigue usando `\DFXFFTC\Plugin::media_proxy_url()` para los medios, para que el token siga escondido.

## La pestaña Más plugins

La página de ajustes tiene una segunda pestaña, **Más plugins**, con los otros plugins que he escrito, por si alguno te resulta útil. La lista viene dentro del propio plugin: abrir la pestaña no descarga nada salvo los iconos de los plugins, que tu navegador carga desde WordPress.org.

![La pestaña Más plugins, con los otros plugins del autor](images/es/more-plugins.png)

## Problemas y preguntas frecuentes

**El feed dice «No se han encontrado mensajes en el canal».**
Comprueba, por este orden: que el canal del shortcode o del bloque está escrito exactamente como en Telegram, con su `@`; que el bot es administrador de ese canal; y que se ha publicado algo desde que entró el bot. **Probar conexión** comprueba las tres cosas.

**Dice «Telegram Bot Token not configured».**
Falta el token en **Mensajes de Telegram → Ajustes**. Pégalo y guarda.

**Probar conexión dice «chat not found».**
El bot no ve ese canal: no es administrador, o el nombre de usuario está mal. Para un canal privado, usa su ID numérico.

**No veo las publicaciones antiguas de mi canal.**
Ni las verás, me temo: un bot solo recibe lo que se publica después de entrar. Es un límite de Telegram, no del plugin.

**He borrado una publicación en Telegram y sigue en la web.**
Telegram no avisa a los bots de los borrados. Muévela a la papelera en **Todos los mensajes**. Mira [Borrar un mensaje en Telegram](#borrar-un-mensaje-en-telegram).

**Las publicaciones nuevas tardan mucho en aparecer.**
En webs con pocas visitas, WP-Cron llega tarde. El feed se actualiza solo cuando se abre una página que lo tiene (cada diez minutos como mucho), y **Actualizar mensajes** lo hace en el momento. Para algo constante, un cron de verdad en el servidor. Mira [Cómo se mantienen al día los mensajes](#cómo-se-mantienen-al-día-los-mensajes).

**Las fotos no cargan.**
La web tiene que poder llegar a `api.telegram.org`, y en `wp-content/uploads/` se tiene que poder escribir (ahí guarda el plugin sus copias). Algunos plugins de seguridad bloquean `admin-ajax.php` a los visitantes: los medios pasan por ahí.

**¿Puedo mostrar varios canales?**
Sí, todos los que quieras, con el mismo bot: un shortcode, bloque o widget por canal, cada uno con su `channel`.

**¿Funciona con grupos?**
Está pensado para canales. Los mensajes de grupos también se recogen si el bot está en el grupo y puede leerlos, pero la privacidad de los grupos, los bots de grupo y los nombres de los miembros son otra historia, así que no lo recomiendo.

**¿Se envían datos de mis visitantes a Telegram?**
No. Tu servidor habla con Telegram, nunca el navegador de tus visitantes: ellos reciben las fotos y los stickers desde tu web.

**¿Otra cosa?**
Pregunta en el [foro de soporte](https://wordpress.org/support/plugin/dfx-feed-for-telegram-channels/). Contesto yo mismo.

## Para desarrolladores

**Dónde se guardan las cosas.** Cada mensaje es una entrada del tipo `dfxfftc_message`, con su texto en `post_content` y su fecha de Telegram como fecha de la entrada. El resto son metadatos:

| Metadato | Contenido |
|---|---|
| `_dfxfftc_channel` | El canal, tal y como se escribió en el shortcode o en el bloque. |
| `_dfxfftc_message_id` | El número del mensaje en Telegram. |
| `_dfxfftc_date`, `_dfxfftc_edit_date` | Fechas de publicación y de edición, como marcas de tiempo Unix. |
| `_dfxfftc_entities` | Las entidades de formato de Telegram (posiciones en unidades UTF-16). |
| `_dfxfftc_author` | La firma, o el nombre y el usuario del autor. |
| `_dfxfftc_media`, `_dfxfftc_file_id` | Si tiene medios, y el ID de archivo de Telegram. Nunca una URL. |
| `_dfxfftc_is_sticker`, `_dfxfftc_sticker_type`, `_dfxfftc_emoji` | Stickers: `static`, `tgs` o `webm`, y su emoji. |
| `_dfxfftc_hidden` | `1` si el mensaje está oculto en la web. |

Los ajustes son las opciones `dfxfftc_bot_token`, `dfxfftc_channel` y `dfxfftc_default_count`. La tarea en segundo plano es el hook de cron `dfxfftc_cron_refresh`, con la periodicidad `dfxfftc_two_minutes`.

**Hooks.**

| Hook | Tipo | Qué hace |
|---|---|---|
| `dfxfftc_wrapper_class` | Filtro | Clases CSS adicionales para el siguiente feed o explorador que se pinte. Los bloques lo usan para acotar sus estilos. |

**CSS.** Todo cuelga de `.dfxfftc` (el feed) o de `.dfxfftc-browser` (el explorador). Cada mensaje es un `article.dfxfftc-message`, con `.dfxfftc-meta` (la fecha y `.dfxfftc-edited`), `.dfxfftc-author`, `.dfxfftc-media` y `.dfxfftc-text` dentro; las menciones y los hashtags llevan `.dfxfftc-mention` y `.dfxfftc-hashtag`.

**Plantillas.** Mira [Cambiar el HTML desde tu tema](#cambiar-el-html-desde-tu-tema).
