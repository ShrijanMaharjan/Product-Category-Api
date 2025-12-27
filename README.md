### Request Cycle
- First the request reaches the web server and is forwarded to public/index.php.
- Laravel Http kernel handles the request run the bootstrappers and register all service providers.
- Then the request is passed through the middleware
- After the middleware approval the router match the request to route and dispatch the corresponding controller 
- then the controller send the response which is then sent back to the browser

### Why must service provider load before routing?
- Because service provider register all the required core services in the service container such as database connections,middleware,validation , authentication
- Routes dont create services they consume the services so without these services being available the routes and contoller will fail and behave incorrectly


### Summary:
- Request lifecycle: Kernel → Middleware → Router → Controller → Response
- Service providers load before routing for middleware, DB, validation
- api.php is stateless, web.php is stateful
- Router decides controller or closure
- 404 = route not found

## Authorization
- For policies we use php artisan make:policy PostPolicy --model=Post

## For clean validation
- For clean validation we use php artisan make:request StorePostRequest

### Services and Resources For Api 
- For better readability use Services and Resource
- For services, php artisan make:class Services/Product/ProductService
- For resources, php artisan make:resource Product/ProductResource
- Services are used to handles the business logic and Resources are used for the response and formatting the response
- The flow of this is Request -> Route-> Controller -> Services -> Resources ->  Model -> Response

### Authorization
- Create policy php artisan make:policy Product/ProductPolicy --model=Product
- Register in AppServiceProvider
- Make changes in ProductPolicy
- Add feature in Controller Gate::authorize('delete',$product)

