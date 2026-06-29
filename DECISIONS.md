# Decisiones
# Estructura del proyecto

En este caso, por ser un challenge, me decido una estructura de proyecto sencillas de manejar(magnitud de código) como el patrón estándar de la documentación de Laravel(Monolito y MVC). 
Distinta sería la decisión para un proyecto largoplacista o de otra magnitud donde probablemente eligiría otro tipos de modelos/estructuras(por módulos, por tipos de negocio, basada en eventos, etc) y si la organización/operación lo permite, con microservicios(muy atada a la organización, ejemplo Mercado Pago != Mercado Libre --> Microservicios).

# Auth

Se decide usar Sanctum porque encaja bien con Laravel y con el challenge. Personalmente acostumbro a JWT(Y muchos proyectos en producción igual) pero tendríamos que manejar firma, criptografía, expiración, refresh, etc. Sanctum funciona bien para este caso particular. 


# Rompiendo la estandarización de Laravel

Por una cuestión personal de representatividad, renombré carpetas que entiendo son un estandar para laravel como `Request --> FormValidations`, `Resource --> Responses`, `Policy --> Preconditions`, creo que estos nombres representan mejor las acciones que realizan esos procedimientos.


# Configuración hardcodeada

Todo lo que sea .env se sacó(agregado inicialmente por IA) y se colocó directamente en el código para que se pueda levantar rápido sin configuración. Sé que esto no se hace así en un proyecto real, pero para este challenge priorizo que se pueda ejecutar directo sin pasos extra para que el ejecutor no pierda tiempo en config.
De más está decir que los archivos .env se utilizan para separar la configuración del código fuente, permitiendo definir credenciales, conexiones, claves y parámetros específicos de cada entorno (desarrollo, testing y producción) sin modificar el código ni exponer información sensible(lo mas importante).


# Spring Boot

El proceso opcional de Java está ubicado en el directorio spring-bonus.
El mismo está mockeado para fines practicos del challenge, tiene un runner, un controlador y un dto de respuesta utilizando records.
En otro contexto usaría directorios estandares que se usan con spring-boot como
model, repository, services, controller, config, utils, etc
