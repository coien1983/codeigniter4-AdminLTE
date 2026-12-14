<?php namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes(true);

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');


$routes->group("admin",function ($routes){

    $routes->get("", "admin\ManageController::login");
    $routes->get("index","admin\ManageController::login");

    $routes->get("index/index","admin\IndexController::index");

    $routes->group("manage",function ($routes){
        $routes->get("login","admin\ManageController::login");
        $routes->post("login","admin\ManageController::login");
    });

    $routes->group("role",function ($routes){
        $routes->get("index","admin\RoleController::index");
        $routes->get("add","admin\RoleController::add");
        $routes->post("add","admin\RoleController::add");
        $routes->get("edit/(:num)","admin\RoleController::edit");
        $routes->post("edit/(:num)","admin\RoleController::edit");
        $routes->post("delete","admin\RoleController::delete");
        $routes->post("roleStatus","admin\RoleController::roleStatus");
        $routes->get("access/(:num)","admin\RoleController::access");
        $routes->post("access/(:num)","admin\RoleController::access");
    });

    $routes->group("menu",function ($routes){
        $routes->get("index","admin\MenuController::index");
        $routes->get("edit/(:num)","admin\MenuController::edit");
        $routes->post("edit/(:num)","admin\MenuController::edit");
        $routes->get("add/(:num)","admin\MenuController::add");
        $routes->post("add/(:num)","admin\MenuController::add");
        $routes->post("delete/(:num)","admin\MenuController::delete");
    });

    $routes->group("staff",function ($routers){
       $routers->get("profile","admin\StaffController::profile");
       $routers->post("profile","admin\StaffController::profile");
       $routers->get("index","admin\StaffController::index");
       $routers->post('logout',"admin\StaffController::logout");
       $routers->get('add',"admin\StaffController::add");
       $routers->post('add',"admin\StaffController::add");
       $routers->get('edit/(:num)',"admin\StaffController::edit");
       $routers->post('edit/(:num)',"admin\StaffController::edit");
       $routers->post('delete',"admin\StaffController::delete");
       $routers->post('staffStatus',"admin\StaffController::staffStatus");
    });

    $routes->group("setting",function ($routes){
        $routes->get("index","admin\SettingController::index");
        $routes->post("update","admin\SettingController::update");
    });

    $routes->group("credit",function ($routes){
        $routes->get("news","admin\CreditController::news");
        $routes->get("addNews","admin\CreditController::addNews");
        $routes->post("addNews","admin\CreditController::addNews");
        $routes->get("editNews","admin\CreditController::editNews");
        $routes->post("editNews","admin\CreditController::editNews");
        $routes->post("deleteNews","admin\CreditController::deleteNews");
    });

    $routes->group("utils",function ($routes){
        $routes->post("imgUpload","admin\UtilsController::imgUpload");
    });
});

/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need to it be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
