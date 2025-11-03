<?php
/**
 * Articles/Blog Management API
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        $_GET['id'] ? getArticleById($_GET['id']) : getAllArticles();
        break;
    case 'POST':
        createArticle();
        break;
    case 'PUT':
        updateArticle();
        break;
    case 'DELETE':
        deleteArticle();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

function getAllArticles() {
    $page = $_GET['page'] ?? 1;
    $status = $_GET['status'] ?? 'active';
    $result = paginate('articles', $page, ITEMS_PER_PAGE, 'status = ?', [$status]);
    successResponse($result);
}

function getArticleById($id) {
    $article = db()->fetchOne("SELECT * FROM articles WHERE id = ? OR slug = ?", [$id, $id]);
    $article ? successResponse($article) : errorResponse('Article not found', 404);
}

function createArticle() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    $slug = generateSlug($input['title']);

    $data = [
        'title' => sanitize($input['title']),
        'slug' => $slug,
        'author' => sanitize($input['author'] ?? ''),
        'content' => $input['content'], // Allow HTML content
        'description' => sanitize($input['description'] ?? ''),
        'image' => sanitize($input['image'] ?? ''),
        'banner_image' => sanitize($input['banner_image'] ?? ''),
        'status' => $input['status'] ?? 'active'
    ];

    $id = db()->insert('articles', $data);
    $id ? successResponse(['id' => $id], 'Article created') : errorResponse('Failed to create article');
}

function updateArticle() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    $data = array_filter([
        'title' => sanitize($input['title'] ?? ''),
        'content' => $input['content'] ?? '',
        'description' => sanitize($input['description'] ?? ''),
        'status' => $input['status'] ?? ''
    ]);

    db()->update('articles', $data, 'id = ?', [$input['id']]) ?
        successResponse(null, 'Article updated') : errorResponse('Update failed');
}

function deleteArticle() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    db()->delete('articles', 'id = ?', [$input['id']]) ?
        successResponse(null, 'Article deleted') : errorResponse('Delete failed');
}
