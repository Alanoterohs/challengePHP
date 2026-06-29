# Bonus opcional Spring Boot

Esta carpeta contiene un endpoint mínimo en Spring Boot para el bonus opcional de Java.
Está intencionalmente aislado de la aplicación Laravel y no usa la base de datos, autenticación, Docker Compose ni rutas de Laravel.

## Requisitos

- Java 17 o superior.
- Maven.
- Acceso a Maven Central la primera vez que se descargan las dependencias.


## Ejecutar

```bash
mvn spring-boot:run
```

El servicio bonus corre en el puerto `8081`.

## Probar

```bash
curl http://localhost:8081/api/posts/1/summary
```
