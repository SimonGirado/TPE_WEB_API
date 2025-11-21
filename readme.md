
Ordenar por: puede ser 'puntaje', 'duracion' o 'titulo'. Verbo GET
http://localhost/Movies-REST/api/movies?orderBy=puntaje

GetAll Obtener todos. Verbo GET
http://localhost/Movies-REST/api/movies

Hay Query Params para pordenar por campo, por asc y desc o ambos

Ej: http://localhost/Movies-REST/api/movies?orderBy=puntaje&order=desc

http://localhost/Movies-REST/api/movies?order=desc

http://localhost/Movies-REST/api/movies?orderBy=duracion&order=asc


Obtener uno es especifico (por ID). Verbo GET
http://localhost/Movies-REST/api/movies/:id

Borrar item. Verbo DELETE
http://localhost/Movies-REST/api/movies/:id

Aniadir pelicula. Verbo POST
http://localhost/Movies-REST/api/movies
Pasar lo siguiente por el body en formato JSON
{
  "titulo": "Pelicula API",
  "puntaje_promedio": "10",
  "sinopsis": "Pelicula nueva desde API",
  "duracion": "120",
  "genero": "4"
}
El genero se debe poner en enteros del 1 al 5 ya que cada numero representa un id del genero de la tabla generos


Editar pelicula. Verbo PUT
http://localhost/Movies-REST/api/movies/:id
Pasar lo siguiente por el body en formato JSON
{
  "titulo": "Pelicula API editada",
  "puntaje_promedio": "8",
  "sinopsis": "Pelicula editada desde API",
  "duracion": "100",
  "genero": "1"
}

POST http://localhost/Movies-REST/api/auth/login
En la pestaña Headers, agregar:
Key	Value
Authorization	Basic d2ViYWRtaW46YWRtaW4=

Eso genera un token

Nueva request (GET, POST, DELETE según lo que necesites).

En la pestaña Headers, agregar:

Key	Value
Authorization	Bearer TOKEN



Alumnos: Simón Girado
Hice este trabajo de manera individual, ya que mi compañera de TPE no continuó con la cursada de la materia
