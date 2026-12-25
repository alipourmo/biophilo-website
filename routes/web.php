<?php

declare(strict_types=1);

/** @var Router $router */
/** @var Database $db */

$site = new SiteController($db);
$admin = new AdminController($db);

$router->get('/', [$site, 'home']);
$router->get('/journal', [$site, 'journal']);
$router->get('/journal/{slug}', [$site, 'article']);
$router->get('/fields/{slug}', [$site, 'field']);
$router->get('/academy', [$site, 'academy']);
$router->get('/academy/course/{slug}', [$site, 'course']);
$router->get('/learning-paths', [$site, 'learningPaths']);
$router->get('/learning-paths/{slug}', [$site, 'learningPath']);
$router->get('/resources', [$site, 'resources']);
$router->get('/resources/{slug}', [$site, 'resource']);
$router->get('/community', [$site, 'community']);
$router->get('/community/{slug}', [$site, 'expert']);
$router->get('/search', [$site, 'search']);
$router->get('/about', [$site, 'about']);
$router->get('/privacy', [$site, 'privacy']);
$router->get('/terms', [$site, 'terms']);
$router->get('/contact', [$site, 'contact']);
$router->post('/contact', [$site, 'contact']);
$router->get('/favorites', [$site, 'favorites']);
$router->get('/sitemap.xml', [$site, 'sitemap']);
$router->get('/robots.txt', [$site, 'robots']);

$router->get('/admin/login', [$admin, 'login']);
$router->post('/admin/login', [$admin, 'login']);
$router->post('/admin/logout', [$admin, 'logout']);
$router->get('/admin', [$admin, 'dashboard']);
$router->get('/admin/{resource}', [$admin, 'resource']);
$router->post('/admin/{resource}', [$admin, 'resource']);
$router->get('/admin/{resource}/new', [$admin, 'resourceNew']);
$router->post('/admin/{resource}/new', [$admin, 'resourceNew']);
$router->get('/admin/{resource}/{action}', [$admin, 'resourceAction']);
$router->post('/admin/{resource}/{action}', [$admin, 'resourceAction']);
$router->get('/admin/{resource}/{id}/{action}', [$admin, 'resourceItem']);
$router->post('/admin/{resource}/{id}/{action}', [$admin, 'resourceItem']);
