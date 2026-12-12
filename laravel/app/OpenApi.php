<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', title: 'Laravel Products API')]
#[OA\SecurityScheme(securityScheme: 'ApiKey', type: 'apiKey', name: 'X-API-Key', in: 'header')]
#[OA\Schema(
    schema: 'ProductInput',
    required: ['name', 'price', 'quantity'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255),
        new OA\Property(property: 'price', type: 'number', maximum: 999999.99, minimum: 0),
        new OA\Property(property: 'quantity', type: 'integer', minimum: 0),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'category_id', type: 'integer', nullable: true),
    ],
    type: 'object'
)]
#[OA\Get(
    path: '/api/health',
    responses: [new OA\Response(response: 200, description: 'API is running')]
)]
#[OA\Get(
    path: '/api/products',
    security: [['ApiKey' => []]],
    responses: [new OA\Response(response: 200, description: 'Paginated products')]
)]
#[OA\Post(
    path: '/api/products',
    security: [['ApiKey' => []]],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProductInput')),
    responses: [
        new OA\Response(response: 201, description: 'Product created'),
        new OA\Response(response: 422, description: 'Invalid product'),
    ]
)]
#[OA\Get(
    path: '/api/products/{product}',
    security: [['ApiKey' => []]],
    parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
    responses: [
        new OA\Response(response: 200, description: 'Product details'),
        new OA\Response(response: 404, description: 'Product not found'),
    ]
)]
#[OA\Put(
    path: '/api/products/{product}',
    security: [['ApiKey' => []]],
    parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProductInput')),
    responses: [
        new OA\Response(response: 200, description: 'Product updated'),
        new OA\Response(response: 404, description: 'Product not found'),
        new OA\Response(response: 422, description: 'Invalid product'),
    ]
)]
#[OA\Delete(
    path: '/api/products/{product}',
    security: [['ApiKey' => []]],
    parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
    responses: [
        new OA\Response(response: 204, description: 'Product deleted'),
        new OA\Response(response: 404, description: 'Product not found'),
    ]
)]
#[OA\Get(
    path: '/api/products/{product}/price',
    security: [['ApiKey' => []]],
    parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
    responses: [
        new OA\Response(response: 200, description: 'Product price'),
        new OA\Response(response: 404, description: 'Product not found'),
    ]
)]
class OpenApi
{
}
