# Multitienda La Única

Tema de WordPress para la tienda de Multitienda La Única, desarrollado por AV CODE STUDIO. El tema aporta el diseño. WooCommerce gestiona el catálogo, el carrito, los clientes y los pedidos.

## Estructura

- `multitienda-la-unica/` es la carpeta del tema instalable.
- `style.css` identifica el tema y `functions.php` registra sus recursos e integración con WooCommerce.
- `front-page.php` contiene la portada. `header.php` y `footer.php` definen la cabecera y el pie. Las demás plantillas cubren las páginas y entradas de WordPress.
- `assets/css/`, `assets/js/` y `assets/images/` contienen estilos, navegación móvil e imágenes.
- `inc/demo-importer.php` añade el importador al escritorio. `demo/`, dentro del tema, contiene el CSV y las seis ilustraciones.

## Instalación en XAMPP

1. Abre el repositorio en GitHub y selecciona **Code → Download ZIP**. Descomprime el archivo. Si los cambios se entregan mediante una pull request, fusiónala en `main` antes de descargar.
2. Copia la carpeta interior `multitienda-la-unica`, la que contiene `style.css`, en `C:\xampp\htdocs\wordpress-la-unica\wp-content\themes\`. Comprueba que `style.css` quede directamente dentro de `themes\multitienda-la-unica\`.
3. El ZIP incluye el logotipo original en `multitienda-la-unica/assets/images/logo-la-unica.png`. Al copiar la carpeta completa del tema, la cabecera lo carga automáticamente.
4. Arranca Apache y MariaDB desde XAMPP. Abre el escritorio del WordPress existente, entra en **Apariencia → Temas** y activa **Multitienda La Única**.
5. Comprueba en **Plugins** que WooCommerce esté activo y que sus páginas de tienda, carrito, finalizar compra y mi cuenta estén asignadas. En **Ajustes → Generales**, selecciona **Español** como idioma del sitio.
6. El menú principal funciona al activar el tema. Para personalizarlo, asigna un menú a la ubicación **Menú principal** en **Apariencia → Menús**. Cuando estén listas las páginas de contacto y políticas, añade sus enlaces al **Menú de información y políticas**.

## Comprobación

1. Abre la dirección habitual de tu tienda local. Comprueba que la portada, el logotipo y los enlaces de cabecera cargan.
2. Si el catálogo está vacío, verifica los mensajes de categorías, ofertas y destacados. Cuando haya contenido de prueba, comprueba que un producto con rebaja activa salga en ofertas y que otro marcado con la estrella de WooCommerce aparezca en destacados.
3. Busca un producto, abre su ficha, añádelo al carrito y cambia su cantidad. Comprueba que el contador se actualiza y que puedes abrir el carrito, la finalización de compra y Mi cuenta. No hace falta completar un pedido.
4. Prueba la navegación con teclado y en 320, 390, 768, 1024 y 1440 píxeles de ancho, usando el modo adaptable del navegador si lo necesitas.

## Actualizaciones

Descarga la versión nueva y reemplaza la carpeta del tema por la del ZIP. Guarda primero una copia de la carpeta instalada. Reactiva el tema si WordPress lo solicita y repite las comprobaciones. Los productos y pedidos siguen en tu instalación de WordPress.

## Demostración de la fase 2

Después de copiar la carpeta completa y activar el tema en tu WordPress local de XAMPP:

1. Abre **WooCommerce → Demostración La Única** con una cuenta de administración de la tienda.
2. Pulsa **Importar productos de demostración**. WordPress incorpora las imágenes a la biblioteca y WooCommerce crea los productos, las categorías y el atributo global **Origen** según haga falta. El resumen indica cuántos productos se han creado u omitido y si hubo algún error.
3. Busca `LUNICA-DEMO-` en **Productos** para revisar las seis fichas. Comprueba que se omiten en **Todos nuestros productos**, **Ofertas destacadas** y **Productos destacados** de la portada.

En una instalación nueva, la importación crea seis artículos con **[DEMO]** en el nombre. Los SKU de esa demostración quedan excluidos de la portada y del catálogo público. Las ilustraciones, los precios y las existencias son de prueba. **Origen** es una clasificación comercial editable en **Productos → Atributos**. Los slugs `origen` y `colombia` se usan en la navegación del catálogo. Si los archivos de origen devuelven un 404 tras importar, vuelve a guardar **Ajustes → Enlaces permanentes**.

La activación y las actualizaciones del tema no ejecutan el importador. Si vuelves a pulsar el botón, el importador omite los SKU existentes y crea solo los que falten. El CSV y las imágenes ya viajan dentro de la carpeta del tema, por lo que basta con copiar esa carpeta.

## Menú de catálogo y WhatsApp

- **Todo el catálogo** abre los enlaces a la tienda, los orígenes configurados, las ofertas y las categorías y subcategorías de WooCommerce. Las categorías nuevas aparecen automáticamente. Puedes cerrar el menú con **Cerrar catálogo**, con **Escape** o pulsando fuera.
- **Apariencia → Personalizar → Atención por WhatsApp** permite cambiar el número. Introduce el número internacional con el prefijo del país y pulsa **Publicar** en el Personalizador para guardar el ajuste. El valor inicial es **+34 643 80 08 26**.
- Comprueba que los enlaces abren WhatsApp con el texto «Hola, me gustaría recibir información sobre Multitienda La Única ☝️» en la barra superior, la sección **Estamos cerca de ti** y el pie. La sección aparece también en la página existente con slug `contacto` o `contact`.

## Fase 4 · Búsqueda y filtros

- Escribe un nombre o palabras de la descripción en el buscador de la cabecera. Por ejemplo, con la demostración importada, prueba `AJI` y un término sin coincidencias.
- En **Filtros y ordenación**, combina una categoría o subcategoría, un intervalo de precio y una disponibilidad. Prueba **Aperitivos → Patatas fritas**, un máximo de **2,30** si el catálogo usa euros y la opción con existencias. El filtro de precios utiliza el rango de WooCommerce, con el precio de oferta cuando procede.
- Prueba los dos órdenes por precio y **Novedades**. Si hay más productos que el tamaño de página del catálogo, avanza de página y recarga para confirmar que se conserva la búsqueda y los filtros.
- **Limpiar filtros** conserva el término de búsqueda si lo hay. **Volver al catálogo completo** elimina también la búsqueda. En móvil, abre **Filtros y ordenación** con el botón desplegable.
- Los resultados respetan la visibilidad y el ajuste de WooCommerce para ocultar productos agotados. Las búsquedas y combinaciones de filtros se marcan como `noindex`. Los archivos de categoría y origen sin filtros adicionales mantienen su comportamiento normal.

## Fase 10 · Cupones de primera compra

El plugin **La Única — Cupones de primera compra** se instala por separado del tema. El archivo `dist/la-unica-primera-compra.zip` está listo para WordPress y el código se encuentra en `plugins/la-unica-primera-compra/`.

### Instalar y configurar

1. En tu WordPress local (7.0 o posterior), comprueba que WooCommerce 11.3.1 está activo.
2. En **Plugins → Añadir plugin → Subir plugin**, selecciona `la-unica-primera-compra.zip`. Instálalo y actívalo.
3. En **Marketing → Cupones**, edita el cupón que quieras restringir. Abre **Datos del cupón → Restricciones de uso**, marca **Solo primera compra** y guarda. Desmárcala y guarda para volver a usar únicamente las reglas nativas.
4. Si decides habilitar `BIENVENIDA10`, comprueba que su tipo sea **Descuento porcentual**, su importe sea **10** y el **Límite de uso por usuario** sea **1**. El plugin no crea, publica ni modifica ese cupón automáticamente. La caducidad, los productos y los demás límites siguen configurándose en WooCommerce.

### Qué cuenta como primera compra

| Estado de un pedido anterior | Efecto |
| --- | --- |
| Procesando o completado | Impide usar un cupón de primera compra. |
| En espera | Impide usarlo mientras el pedido espera confirmación o pago. |
| Reembolsado | Impide usarlo. La compra anterior conserva su efecto aunque se haya devuelto el importe. |
| Pendiente de pago con reserva del plugin | Bloquea otro pedido de primera compra mientras siga pendiente. Reintentar el mismo pedido no se bloquea por su propia reserva. |
| Pendiente de pago sin reserva, borrador, fallido o cancelado | No impide usarlo. |

La validación busca el ID del cliente y el correo de facturación del pedido. Cualquiera de los dos puede encontrar una compra anterior. Si el mismo correo se usó como invitado, se tiene en cuenta aunque la compra no esté asociada a una cuenta. Un invitado puede aplicar provisionalmente el cupón antes de proporcionar un correo. La decisión final se toma antes de enviar el pedido a la pasarela, también si el pedido no requiere pago. El plugin no puede identificar a una persona que usa otra cuenta y otro correo.

La reserva evita dos pedidos de primera compra simultáneos para una identidad compartida, incluso si usan dos cupones distintos. Si se abandona un pedido pendiente con reserva, cancélalo en WooCommerce cuando corresponda para liberar el descuento. El ciclo de estados de WooCommerce determina la vigencia de la reserva. Se usan las API de pedidos y metadatos de WooCommerce, con su almacenamiento clásico o HPOS. El bloqueo requiere un servidor MySQL o MariaDB que admita `GET_LOCK` y use la misma conexión de base de datos para el bloqueo y las escrituras de esa solicitud. Comprueba esta condición si tu alojamiento separa lecturas y escrituras. Si el bloqueo no está disponible, el intento con descuento pide volver a intentarlo.

### Comprobarlo en local

Usa datos ficticios y una pasarela de prueba, como transferencia bancaria. Repite la comprobación con el carrito y el checkout por bloques y con las páginas clásicas que contienen `[woocommerce_cart]` y `[woocommerce_checkout]`.

1. Con un cupón de prueba marcado, finaliza una compra como invitado nuevo y otra con una cuenta nueva. Usa correos distintos para las dos.
2. Intenta usar el cupón con el correo de un pedido previo procesando, completado, en espera o reembolsado. Repite con una cuenta que compró antes como invitado con ese mismo correo. Si la restricción del plugin bloquea la compra, debe aparecer **Este cupón es exclusivo para clientes que realizan su primera compra.**
3. Usa correos de prueba distintos con pedidos fallidos, cancelados y pendientes sin reserva. La restricción debe permitirlos. Para comprobar un pendiente con reserva, inicia un pago de prueba que deje pendiente un pedido con el cupón y prueba con el mismo correo desde otro carrito. Cancela el pendiente y vuelve a comprobar.
4. En dos sesiones independientes, aplica sendos cupones de primera compra antes de escribir el mismo correo de facturación. Envía los dos pedidos a la vez. Solo uno debe pasar con descuento. Usar códigos distintos permite probar el bloqueo del plugin sin que el límite nativo del mismo código intercepte el intento.
5. Comprueba que se siguen aplicando los límites nativos con un cupón de un uso por usuario. Luego usa un cupón normal con un comprador recurrente y verifica que sus reglas funcionan como siempre. Las reglas nativas pueden mostrar su propio mensaje si bloquean el cupón antes que este plugin.

Para repetir una prueba de cliente nuevo, usa otra identidad ficticia. Los pedidos de prueba previos cuentan con las mismas reglas que los demás pedidos de esa instalación.

## Fase 10 · Gestión de promociones

**La Única — Gestión de promociones** añade dos campañas independientes. Ambas vienen desactivadas. No cambia el tema, los pedidos, las condiciones de `BIENVENIDA10`, los métodos de pago ni la configuración de impuestos.

### Instalar y activar

1. En WordPress local, comprueba que **WooCommerce** y **La Única — Cupones de primera compra** están activos. Si falta el segundo, instálalo desde `dist/la-unica-primera-compra.zip`. La ventana de productos funciona aunque el plugin de cupones esté desactivado.
2. En **Plugins → Añadir plugin → Subir plugin**, instala `dist/la-unica-promociones.zip` y actívalo.
3. Entra en **WooCommerce → Promociones La Única** con una cuenta de administrador o gestor de tienda. Los usuarios con el permiso `manage_woocommerce` pueden gestionar este apartado.
4. Si el tema de La Única ya está instalado, esta actualización no requiere sustituir archivos en `wp-content/themes`. El código fuente del plugin está en `plugins/la-unica-promociones/`. El instalador coloca el plugin en `wp-content/plugins/la-unica-promociones/`.

### Configurar la barra de bienvenida

Selecciona `BIENVENIDA10` u otro cupón existente y escribe el mensaje. Usa **`{descuento}`** y **`{codigo}`** para insertar el importe y el código actuales. Si falta una de las variables, se añade al final del mensaje. Guarda para revisar la vista previa y activa la barra cuando quieras publicarla.

Conserva **Solo primera compra** marcado en el cupón para que WooCommerce rechace el canje de clientes recurrentes. La barra se oculta para cuentas identificadas con historial, cuando la campaña está fuera de fecha y cuando el cupón no está publicado, ha caducado o agotó sus usos globales. También se oculta al desactivar los cupones en los ajustes de WooCommerce. Una visita anónima puede ver la oferta aunque WooCommerce todavía no pueda verificar su elegibilidad.

### Configurar la ventana de productos

1. Escribe el título y, si quieres, un mensaje. El nombre, la foto disponible, la descripción, el enlace y el precio con impuestos calculados por WooCommerce se obtienen del catálogo.
2. Elige productos manuales, nuevos de los últimos 30 días, de Colombia, en oferta o destacados. Todas las campañas seleccionan productos con el término `colombia` del atributo **Origen** (`pa_origen`). Si había una campaña de España guardada, queda sin publicaciones hasta que elijas un tipo vigente. Su configuración se conserva hasta que la guardes de nuevo.
3. Para una selección manual, busca por nombre o SKU, añade los productos y reordénalos con las flechas. Con **Orden de selección** se respeta esa lista. También puedes ordenar por fecha, nombre o precio y mostrar entre 1 y 8 productos.
4. Elige la espera en segundos. El valor inicial es 5. Guarda y abre la vista previa para comprobar la selección. Activa la ventana cuando la campaña esté lista.

La ventana aparece en la portada, el catálogo y las fichas, como máximo una vez por sesión del navegador. Se puede cerrar con Escape, el botón de cierre o **Continuar comprando**. Los productos agotados, eliminados, ocultos, protegidos o sin publicar se descartan. Si ninguno es válido, la ventana no aparece. Tampoco aparece en el carrito, la compra, Mi cuenta ni la administración, salvo al abrir su vista previa.

### Programar y verificar en XAMPP

El inicio es inclusivo y el fin es exclusivo. Las horas usan la zona configurada en **Ajustes → Generales**. Si dejas una fecha vacía, ese extremo queda abierto. Desmarca la promoción y guarda para retirarla manualmente. Las vistas previas muestran la configuración guardada aunque la promoción se encuentre desactivada o fuera de fecha.

Para comprobar una campaña, usa una ventana privada nueva. Revisa la barra con el cupón activo, cambia su porcentaje o código en un cupón de prueba y recarga. Compara una cuenta sin pedidos con otra que tenga un pedido válido. Para la ventana, prueba primero con un producto y luego con varios. Revisa los enlaces, el teclado y el cierre. Navega a otra página de la tienda para confirmar que no se repite en la misma sesión. Comprueba también el carrito y la pantalla de compra.

Mientras alguna campaña está activada, las páginas de catálogo donde puede mostrarse se sirven sin caché de página completa para mantener al día la elegibilidad, el precio y las fechas. Si instalas una caché que responde antes de que se ejecute WordPress, excluye esas páginas de la caché y purga las copias anteriores al activar una campaña. Las imágenes y demás recursos estáticos pueden seguir en caché.


## Actualizar el tema y las reglas de pedido en XAMPP

1. Haz una copia de seguridad de la base de datos de WordPress (por ejemplo, con **Exportar** en phpMyAdmin) y de la carpeta actual `C:\xampp\htdocs\wordpress-la-unica\wp-content\themes\multitienda-la-unica`. Si tienes **Reglas de pedido** instalado, guarda también una copia de `wp-content\plugins\la-unica-reglas-pedido`.
2. Descarga y descomprime el ZIP del proyecto. Sustituye la carpeta del tema por la carpeta interior `multitienda-la-unica`, la que contiene `style.css` (versión 1.5.1). Conserva exactamente el nombre de la carpeta para que WordPress siga usando el mismo tema y sus ajustes.
3. En **Plugins → Añadir nuevo → Subir plugin**, selecciona `dist/la-unica-reglas-pedido.zip` (versión 1.1.0). Si ya está instalado, pulsa **Reemplazar el actual con el subido**. Si es la primera instalación, pulsa **Activar**. Mantén activo WooCommerce. Si tienes Promociones 1.1.0, conserva esa instalación. Si tienes una versión anterior, actualízala con `dist/la-unica-promociones.zip` mediante el mismo procedimiento.
4. Abre **WooCommerce → Ajustes → General → Reglas de pedido de La Única** y confirma que el mínimo es 25 €. Si habías personalizado el importe, la actualización respeta ese valor y la diapositiva de envíos usa el ajuste guardado. La prueba con los importes de abajo supone que la tienda usa euros.
5. Abre la portada y finaliza las comprobaciones en la copia local. Basta con sustituir el código. Los productos, pedidos, clientes, cupones y ajustes siguen en la base de datos existente.

## Comprobar el catálogo, el carrusel y la compra

- **Catálogo colombiano.** Asigna **Origen → Colombia** a los productos que deban aparecer. Comprueba el menú, las categorías, el buscador, los filtros y las campañas activas. La versión 1.1.0 de Promociones aparta las campañas antiguas de España hasta que se seleccione un tipo vigente. Los productos de prueba de otros orígenes permanecen en el escritorio.
- **Carrusel.** La primera diapositiva conserva su diseño original. La segunda anuncia envíos a España peninsular. Comprueba el icono de pausa y reproducción, los puntos centrados, las flechas y el gesto táctil. La rotación avanza cada seis segundos y se detiene temporalmente al pasar el puntero o al navegar con el teclado. La preferencia de movimiento reducido desactiva la reproducción automática.
- **Importe.** Prueba 24,99 €, 25,00 € y 25,01 € de productos con IVA. El primer importe se rechaza. Los otros dos se aceptan si cumplen el resto de condiciones. Aplica también un cupón que deje el importe de los productos por debajo del mínimo y comprueba el rechazo aunque los portes eleven el total. La medición después de descuentos es provisional.
- **Destinos.** Comprueba una dirección peninsular válida y otra con una provincia que no coincida con el código postal. Prueba también Canarias, Baleares, Ceuta, Melilla y una dirección extranjera. Se excluyen igualmente las localidades insulares identificadas por código postal o localidad, como Tabarca y A Illa de Arousa. Algunos territorios menores comparten códigos con la Península. Antes de publicar, contrasta su cobertura con los datos del transportista. El filtro `la_unica_insular_postcodes` permite ampliar los códigos excluidos sin modificar el plugin.
- **Pago.** Prueba el carrito clásico y por bloques, la transferencia y Stripe, Apple Pay y Google Pay en modo de prueba con dispositivos compatibles. La validación en servidor cubre el checkout clásico, la Store API y el pago de pedidos pendientes.

Las tarifas, transportistas, cupones y credenciales siguen en sus ajustes existentes. Una ampliación futura a Europa puede definir países admitidos mediante el filtro `la_unica_allowed_shipping_countries` y las zonas de WooCommerce aprobadas.

## Importar el catálogo real de Alejandro

### Preparar XAMPP

1. Cierra las ediciones del catálogo y guarda una copia de la base de datos en phpMyAdmin y de `wp-content/uploads`. Conserva también una copia de la carpeta del tema. Las copias quedan en tu equipo.
2. Descarga el ZIP del proyecto y sustituye la carpeta `C:\xampp\htdocs\wordpress-la-unica\wp-content\themes\multitienda-la-unica` por la carpeta interior del mismo nombre (tema 1.5.3). Inicia Apache y MariaDB y abre el escritorio en `http://localhost/wordpress-la-unica/wp-admin/`.
3. Sube [La Única – Catálogo real](dist/la-unica-catalogo-real.zip) desde **Plugins → Añadir nuevo → Subir plugin** y actívalo. El plugin incluye los datos revisados del Excel y sus fotografías optimizadas. Mantén activos WooCommerce y los plugins comerciales que ya utilizas.

### Revisar, importar y retirar la demostración

1. Entra como administrador en **WooCommerce → Catálogo real de La Única**. Revisa las filas, los precios originales, las categorías y las miniaturas. La pantalla detecta SKU en conflicto, homónimos y problemas con el paquete antes de importar. Ten a mano la [lista de datos pendientes por referencia](plugins/la-unica-catalogo-real/data/pendientes.csv).
2. Confirma la copia de seguridad y pulsa **Importar siguiente lote**. Repite hasta que el contador indique **30 de 30**. Cada lote prepara hasta tres fichas. Si se interrumpe, resuelve la incidencia indicada y continúa. Los SKU asignados identifican las referencias de esta entrega y permiten reanudar sin duplicarlas.
3. En **Productos**, revisa las fichas creadas, todas en **Borrador**. Las 40 variedades se guardan inicialmente desactivadas dentro de sus 14 familias. Cuando verifiques los datos, habilita solo las variedades aprobadas y publica solo las fichas listas. Los importes de origen son euros con IVA incluido. Antes de publicar, confirma con Alejandro los tipos aplicables y revisa cómo introduce y muestra los precios con impuestos tu WooCommerce. El importador guarda las cifras del Excel y conserva los ajustes fiscales y de pago.
4. Si quieres retirar la demostración, marca su confirmación en una acción independiente. **Retirar la demostración** pasa a borrador solo los productos publicados con los seis SKU de prueba conocidos. Si el catálogo real sigue pendiente de aprobación, la tienda pública puede quedar vacía. Los pedidos históricos, clientes y cupones permanecen en la base de datos.
5. Si necesitas revertir, usa **Revertir la importación** y revisa el registro. Envía a la papelera los borradores y sus variantes que sigan intactos y repone los productos de demostración que no se hayan editado desde la retirada. Las familias modificadas requieren revisión manual. Las imágenes y categorías se conservan para evitar borrar recursos reutilizados. Si la papelera está desactivada, la reversión se bloquea para evitar borrados definitivos. Para una restauración completa, utiliza la copia de seguridad; antes de restaurar, preserva los pedidos o cambios que se hayan hecho desde entonces.

### Resultado de la revisión del material

| Dato | Resultado |
| --- | ---: |
| Referencias del Excel | 56 |
| Productos simples | 16 |
| Productos variables | 14 |
| Variedades | 40 |
| Fotografías asociadas mediante el CSV del ZIP | 56 |
| Referencias con descripción | 9 |
| Referencias con descripción vacía | 47 |
| Referencias sin precio | 1 |
| SKU ficticios identificables | 6 |

El precio ausente corresponde a **Hits pequeño lulo**, fila 18, y queda vacío. Las fórmulas fotográficas del Excel devolvían `#VALUE!` al leer sus resultados guardados. Las asociaciones se recuperaron mediante la fila y el nombre exacto de `Correspondencia_productos.csv`, que coincidieron en las 56 filas. Las fotos suministradas se convirtieron a JPEG, se centraron sobre un lienzo blanco y se conservaron sus envases y etiquetas. Por referencia quedan pendientes el IVA, las existencias, el peso, las dimensiones, los códigos de barras y la información obligatoria de alimentos o cosméticos que corresponda. Las 9 descripciones facilitadas son las únicas incorporadas.

El carrusel muestra «Pedidos desde 25 €» con el importe configurado en **Reglas de pedido**. El texto se acortó sin modificar el cálculo del mínimo.

## Actualizar solo las fotos del catálogo real

El plugin independiente **La Única – Fotos del catálogo** utiliza las 56 fotos WebP de 800 × 800 y las aplica a un máximo de 70 fichas existentes: 16 productos simples, 40 variantes y las 14 portadas de familias. Cada portada conserva la referencia inicial de su familia. La correspondencia se comprobó entre `indice.csv` del ZIP original y el manifiesto del catálogo real. La herramienta verifica también el SKU, el tipo de producto y, en cada variante, su familia y opción en WooCommerce.

### Instalar y aplicar en XAMPP

1. Guarda una copia de la base de datos en phpMyAdmin y de `C:\xampp\htdocs\wordpress-la-unica\wp-content\uploads`. Conserva las imágenes antiguas en la biblioteca de medios para poder restaurarlas.
2. En `http://localhost/wordpress-la-unica/wp-admin/`, entra como administrador y abre **Plugins → Añadir nuevo → Subir plugin**. Sube [el ZIP de Fotos del catálogo](dist/la-unica-fotos-catalogo.zip) y actívalo. Si PHP rechaza el tamaño del ZIP, descomprímelo y copia la carpeta `la-unica-fotos-catalogo` dentro de `wp-content/plugins`. Actívalo desde **Plugins instalados**.
3. Abre **WooCommerce → Fotos de La Única**. Compara la foto actual con la propuesta y revisa las incidencias. Si un SKU falta, está duplicado, está en la papelera o la familia o variedad difiere, esa ficha queda fuera del lote. La vista previa se regenera al cambiar de página o al acabar un lote.
4. Marca la confirmación y pulsa **Actualizar siguiente lote**. Cada lote cambia hasta ocho fichas. Repite hasta que el contador indique que no quedan correspondencias listas. El registro identifica cada SKU y los adjuntos anterior y nuevo. Los envíos repetidos de una misma vista previa se rechazan.
5. Comprueba en una ficha real que al elegir sabores o tamaños cambia la foto. Revisa las tarjetas y la galería en móvil, tableta y ordenador. Las fotos sustituidas se conservan en Medios y las imágenes secundarias de galería conservan su asignación.

### Revertir

En la misma pantalla, marca la confirmación de **Revertir siguiente lote** y repite hasta terminar. Se restablece el adjunto anterior o la ausencia de imagen propia, si era el estado original. Las ediciones manuales posteriores se conservan y se listan como incidencias. Los adjuntos WebP quedan en la biblioteca de medios para reutilizarlos. La herramienta trabaja sobre la imagen principal y conserva el resto de datos del producto y la demostración.

### Calidad de los originales

Las 56 fotos se centraron y ajustaron proporcionalmente sobre lienzo blanco. Se retiraron márgenes blancos o casi blancos y se conservaron el producto, sus etiquetas y el fondo sombreado que venía unido a algunas fotos. Todas las fuentes tienen menos detalle que el tamaño final. Se identificaron 10 casos críticos con menos de 200 píxeles útiles en el lado mayor y 10 casos de baja resolución, entre 200 y 399 píxeles. La ampliación mantiene la presentación uniforme y el límite de detalle de cada original.

Consulta el [informe de las 56 fotografías](plugins/la-unica-fotos-catalogo/data/informe.csv) para ver los nombres originales, SKU, familia, dimensiones, resolución y tamaño antes y después.

## Productos en la portada

**Todos nuestros productos**, justo debajo de **Compra por categorías**, muestra en una sola página todas las fichas publicadas y visibles en el catálogo, con el precio con IVA incluido y los controles de compra de WooCommerce. Las imágenes se cargan de forma diferida cuando WordPress considera que están fuera del área inicial. El buscador y los filtros siguen disponibles en el catálogo general.

Para actualizar, sustituye la carpeta `wp-content/themes/multitienda-la-unica` por la carpeta interior del mismo nombre del ZIP (tema 1.6.0). Crea y publica tus productos simples desde **Productos → Añadir nuevo**. El atributo **Origen** es una clasificación opcional y no interviene en la selección base de la portada ni de la tienda.

### Cómo se sincronizan la portada y la tienda

La portada consulta WooCommerce en cada carga y muestra la cuadrícula completa. La tienda usa el archivo nativo con su paginación, búsqueda y filtros. Las dos consultas respetan publicación, visibilidad, el ajuste para ocultar productos agotados y la exclusión común de los SKU `LUNICA-DEMO-…`. Las categorías y subcategorías proceden de WooCommerce. La portada presenta las categorías raíz en orden alfabético. Alimentación, Aperitivos, Bebidas y Cuidado personal ocupan cuatro columnas en escritorio, dos en tableta y una en móvil. La portada, el menú del catálogo y el filtro de categorías omiten la categoría «Sin categorizar». WooCommerce conserva la categoría y las asignaciones existentes.

En la versión anterior, solo la portada excluía los SKU de demostración. En el entorno de verificación, esto reprodujo una portada vacía y un catálogo con Coca-Cola y dos variedades de patatas de prueba. Los SKU que permitieron comprobarlo eran `LUNICA-DEMO-COLA`, `LUNICA-DEMO-PATATAS-AJI` y `LUNICA-DEMO-PATATAS-LIMA`. Se conservan las fichas anteriores y sus datos en WooCommerce.

En XAMPP, abre la portada y **Productos** sin filtros tras sustituir el tema. Comprueba con un producto comercial publicado su SKU, la **Visibilidad en el catálogo**, el precio, la foto, las existencias y la categoría. Si tu instalación usa una caché de página completa, vacíala tras sustituir el tema. Si hubiese otra discrepancia, anota la versión del tema, las dos URL y el nombre, SKU, estado de publicación y visibilidad de la ficha afectada, junto con el ajuste **Ocultar los artículos agotados del catálogo**.


### Navegación y filtros de la portada

- **Todo el catálogo** enlaza con la tienda general. Las categorías principales con subcategorías se despliegan para mostrar sus enlaces. Puedes cerrar el menú con Escape o pulsando fuera.
- **Compra por categorías** muestra las cuatro categorías principales cuando existen, con iconos y enlaces a sus archivos. La sección **Todos nuestros productos** abre con **Todos** seleccionado, muestra el total de coincidencias y conserva la cuadrícula completa en una sola página. Pulsa una categoría para incluir sus subcategorías. **Todos** vuelve al listado completo.
- Despliega **Precio, disponibilidad y orden** para combinar los filtros. La portada y la tienda se ordenan de A a Z por defecto. Puedes elegir Z a A, precio ascendente o descendente, novedades y popularidad. WooCommerce calcula la popularidad a partir de sus ventas registradas.
- Comprueba en la cabecera una búsqueda por nombre y otra por SKU. En la portada, las secciones de ofertas y destacados aparecen automáticamente cuando tienen productos publicados y visibles.
- El tema utiliza las imágenes asignadas en WooCommerce. Las incidencias conocidas de las fuentes anteriores se detallan en [el informe de fotos](plugins/la-unica-fotos-catalogo/data/informe.csv). Comprueba las imágenes del catálogo manual en XAMPP.
