# Documentación del Proyecto: Generación de Reportes XML desde Base de Datos

**Materia:** [Nombre de la Materia]  
**Estudiante:** [Tu Nombre]  
**Fecha:** 13 de mayo de 2026

## 1. Introducción
El presente proyecto tiene como objetivo demostrar la capacidad de extraer información estructurada desde un sistema de gestión de bases de datos relacionales (MySQL) y transformarla en un formato de intercambio de datos estándar (XML). Este proceso es fundamental en la interoperabilidad de sistemas y la generación de reportes automatizados.

## 2. Objetivos
- Diseñar una base de datos funcional con datos normalizados.
- Implementar una conexión segura entre PHP y MySQL utilizando PDO (PHP Data Objects).
- Generar dinámicamente un documento XML estructurado que represente fielmente la información de la base de datos.
- Proporcionar una interfaz de usuario moderna para la gestión y descarga de dichos reportes.

## 3. Tecnologías Utilizadas
- **Backend:** PHP 8.x
- **Base de Datos:** MySQL (MariaDB)
- **Frontend:** HTML5, CSS3 (Custom Properties, Glassmorphism)
- **Librerías de Procesamiento:** PHP DOMDocument

## 4. Descripción del Sistema

### 4.1 Base de Datos
Se diseñó una tabla denominada `ventas` para simular un reporte de transacciones comerciales.
- `id`: Identificador único (Primary Key).
- `producto`: Nombre del artículo vendido.
- `cantidad`: Unidades vendidas.
- `precio_unitario`: Costo por unidad.
- `fecha`: Registro cronológico de la venta.

### 4.2 Lógica de Generación XML
Para la creación del XML, se utilizó la clase `DOMDocument` de PHP, la cual garantiza que el documento sea bien formado y cumpla con los estándares. El script realiza los siguientes pasos:
1. Consulta la tabla `ventas`.
2. Crea el elemento raíz `<reporte_ventas>`.
3. Itera sobre los resultados creando nodos `<venta>` con atributos y elementos hijos.
4. Calcula totales de forma dinámica.
5. Almacena el archivo físicamente y permite su descarga.

## 5. Estructura de Archivos
- `index.php`: Dashboard principal y visualización de datos.
- `config.php`: Módulo de conexión centralizada.
- `generar_xml.php`: Procesador lógico de datos a XML.
- `style.css`: Capa de diseño y experiencia de usuario.
- `database.sql`: Definición de esquema y datos semilla.

## 6. Guía de Instalación y Ejecución
1. Iniciar el servidor local (XAMPP/WAMP).
2. Crear la base de datos `tienda_db` e importar el archivo `database.sql`.
3. Colocar los archivos en el directorio `htdocs`.
4. Acceder vía navegador a `http://localhost/xml_report/index.php`.

## 7. Ejemplo de Resultado (XML)
```xml
<?xml version="1.0" encoding="UTF-8"?>
<reporte_ventas>
  <fecha_generacion>2026-05-13 18:12:45</fecha_generacion>
  <venta id="1">
    <producto>Laptop HP Pavilion</producto>
    <cantidad>2</cantidad>
    <precio_unitario>850.00</precio_unitario>
    <total>1700.00</total>
    <fecha>2026-05-01</fecha>
  </venta>
  <resumen>
    <gran_total>2500.00</gran_total>
  </resumen>
</reporte_ventas>
```

## 8. Conclusiones
La integración de PHP con XML permite crear soluciones escalables para el reporte de información. El uso de PDO asegura que la aplicación sea robusta ante inyecciones SQL, mientras que la generación dinámica de XML facilita la exportación de datos para ser consumidos por otras aplicaciones o servicios web.
