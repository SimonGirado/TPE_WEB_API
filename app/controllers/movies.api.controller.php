<?php
require_once "app/models/movies.model.php";
require_once "app/libs/response.php";
class moviesApiController{
    private $model;

    function __construct(){
        $this->model = new MoviesModel();
    }

    public function getAll($request, $response){

    $orderBy = false;
    if(isset($request->query->orderBy) && $request->query->orderBy != ""){
        $orderBy = $request->query->orderBy;
    }

    $order = false;
    if(isset($request->query->order) && $request->query->order != ""){
        $order = strtolower($request->query->order) == 'desc' ? 'DESC' : 'ASC';
    }

    $movies = $this->model->getAll($orderBy, $order);
    
    return $response->json($movies,200);
}


    public function get($request, $response){

        $id = $request->params->id;

        $movie = $this->model->getItemById($id);

        if(!$movie){
            return $response->json("La pelicula con el id=$id no existe", 404);
        }
        return $response->json($movie);
    }

    public function delete($request, $response){
        $id = $request->params->id;

        $movie = $this->model->getItemById($id);
        if(!$movie){
            return $response->json("La pelicula con el id=$id no existe", 404);
        }

        $this->model->removeMovie($id);
        return $response->json("La pelicula con el id=$id fue removida de la cartelera");
    }

    public function add($request, $response){

        if(empty($request->body->titulo)||empty($request->body->puntaje_promedio)
            ||empty($request->body->sinopsis)||empty($request->body->duracion)
        ||empty($request->body->genero)){
            return $response->json("Faltan completar datos", 400);
        }

        $titulo = $request->body->titulo;
        $puntaje_promedio = $request->body->puntaje_promedio;
        $sinopsis = $request->body->sinopsis;
        $duracion = $request->body->duracion;
        $genero = $request->body->genero;
        
        $id = $this->model->insertMovie($titulo, $sinopsis, $duracion, $genero, $puntaje_promedio);

        if($id){
            $movie = $this->model->getItemById($id);
            return $response->json($movie, 201);
        }else{
            return $response->json("Error al insertar pelicula", 500);
        }
    }

    public function edit($request, $response){
        $id = $request->params->id;

        $movie = $this->model->getItemById($id);

        if(!$movie){
            return $response->json("La pelicula con el id=$id no existe", 404);
        }

        if(empty($request->body->titulo)||empty($request->body->puntaje_promedio)
            ||empty($request->body->sinopsis)||empty($request->body->duracion)
        ||empty($request->body->genero)){
            return $response->json("Faltan completar datos", 400);
        }

        $titulo = $request->body->titulo;
        $puntaje_promedio = $request->body->puntaje_promedio;
        $sinopsis = $request->body->sinopsis;
        $duracion = $request->body->duracion;
        $genero = $request->body->genero;


        $this->model->refreshMovie($id, $titulo, $sinopsis, $duracion, $genero, $puntaje_promedio, $imagenData = null);



        $movie = $this->model->getItemById($id);
        return $response->json($movie, 200);
    }
}