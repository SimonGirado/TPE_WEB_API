<?php
require_once 'app/libs/router.php';
require_once 'app/libs/jwt/jwt.middleware.php';
require_once 'app/middlewares/guard-api.middleware.php';

require_once 'app/controllers/movies.api.controller.php';
require_once 'app/controllers/auth-api.controller.php';

$router = new Router();


$router->addMiddleware(new JWTMiddleware());

$router->addRoute('auth/login', 'POST', 'AuthApiController', method: 'login');

$router->addRoute('movies','GET','moviesApiController', method: 'getAll');
$router->addRoute('movies/:id','GET','moviesApiController', method: 'get');

$router->addMiddleware(new GuardMiddleware());

$router->addRoute('movies/:id','DELETE','moviesApiController', method:'delete');
$router->addRoute('movies','POST','moviesApiController', method:'add');
$router->addRoute('movies/:id','PUT','moviesApiController', method:'edit');






$router->route($_GET['resource'], $_SERVER['REQUEST_METHOD']);

