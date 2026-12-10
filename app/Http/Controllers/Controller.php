<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API MarketPlace Tecno-Jaguares (Bazar Jaguazar)",
    description: "Documentación interactiva de la API RESTful con autenticación Sanctum y RBAC para el ITSCH."
)]
#[OA\Server(
    url: "/",
    description: "Servidor actual"
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "Token"
)]
abstract class Controller
{
    
}
