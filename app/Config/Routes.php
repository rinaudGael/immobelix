<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// $routes->get('/', 'Contact::index');
// $routes->get('/contact', 'Contact::index');
// $routes->get('/contact/create', 'Contact::create');
// $routes->post('/contact/store', 'Contact::store');
// $routes->get('/contact/edit/(:num)', 'Contact::edit/$1');
// $routes->post('/contact/update/(:num)', 'Contact::update/$1');
// $routes->get('/contact/delete/(:num)', 'Contact::delete/$1');

$routes->get('/','Carte_controller::index');

$routes->get('maisonCaracteristique','CaracteristiqueController::caracteristique');
$routes->get('maisonCaracteristique/(:num)','CaracteristiqueController::uniqueCaracteristique/$1');
$routes->get('/','CaracteristiqueController::retour');
$routes->get('/acheter','ActionClient::ActionClients/acheter');
$routes->get('actionClient','ActionClient::index');
$routes->get('/louer','ActionClient::ActionClients/louer');
$routes->get('/neuf','ActionClient::ActionClients/neuf');
$routes->get('/search', 'RechercheController::search');
// $routes->post('recherche_resultats','RechercheController::search');
