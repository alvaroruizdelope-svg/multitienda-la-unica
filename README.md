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
3. Abre la portada y comprueba **Compra por origen**, **Ofertas destacadas** y **Productos destacados**. Busca `LUNICA-DEMO-` en **Productos** para revisar las seis fichas.

En una instalación nueva, la importación crea seis artículos visibles con **[DEMO]** en el nombre. Las ilustraciones, los precios y las existencias son de prueba. **Origen** es una clasificación comercial editable en **Productos → Atributos**. Los slugs `origen`, `espana` y `colombia` enlazan el atributo con la portada. Si los archivos de origen devuelven un 404 tras importar, vuelve a guardar **Ajustes → Enlaces permanentes**.

La activación y las actualizaciones del tema no ejecutan el importador. Si vuelves a pulsar el botón, el importador omite los SKU existentes y crea solo los que falten. El CSV y las imágenes ya viajan dentro de la carpeta del tema, por lo que basta con copiar esa carpeta.

## Menú de catálogo y WhatsApp

- **Todo el catálogo** abre los enlaces a la tienda, los orígenes configurados, las ofertas y las categorías y subcategorías de WooCommerce. Las categorías nuevas aparecen automáticamente. Puedes cerrar el menú con **Cerrar catálogo**, con **Escape** o pulsando fuera.
- **Apariencia → Personalizar → Atención por WhatsApp** permite cambiar el número. Introduce el número internacional con el prefijo del país y pulsa **Publicar** en el Personalizador para guardar el ajuste. El valor inicial es **+34 643 80 08 26**.
- Comprueba que los enlaces abren WhatsApp con el texto «Hola, me gustaría recibir información sobre Multitienda La Única ☝️» en la barra superior, la sección **Estamos cerca de ti** y el pie. La sección aparece también en la página existente con slug `contacto` o `contact`.

## Fase 4 · Búsqueda y filtros

- Escribe un nombre o palabras de la descripción en el buscador de la cabecera. Por ejemplo, con la demostración importada, prueba `AJI` y un término sin coincidencias.
- En **Filtros y ordenación**, combina una categoría o subcategoría, un origen, un intervalo de precio y una disponibilidad. Prueba **Aperitivos → Patatas fritas**, **Colombia**, un máximo de **2,30** si el catálogo usa euros y la opción con existencias. El filtro de precios utiliza el rango de WooCommerce, con el precio de oferta cuando procede.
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
