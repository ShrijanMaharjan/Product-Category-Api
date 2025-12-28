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

### Authorization
- For policies we use php artisan make:policy PostPolicy --model=Post

### For clean validation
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
- When using sanctum, authorization only check user_id not the token

### $fillable vs $guarded
- $fillable is used for the fields that can be mass assigned
- $guarded is used for the fields that cannot be mass assigned

### Dependency injection 
- It means "Don't create what you need. Ask for it"
- Laravel provides it and injects into your controller. This happens automatically because laravel uses type-hinting.
- Eg : If there is a function __construct(ProductService $product_service){} Laravel reads "Oh you want ProductService? I'll create it"


### Sanctum
- Tokens are created using createtoken('auth_token')->plainTextToken;
This generates a random long string which is hashed and stored in personal_access_token
- How laravel finds the user from token?
    - You sends a request with the header Authorization and token
    - Middleware runs first (auth:sanctum) with extracts token hashes it and search in personal_access_tokens
    - when matches user model is loaded then controller perform the operations

### Feature Testing
- Create a Feature Test artisan make:test ProductTest 
- Add the functions you want to test
- Run the test php artisan test
- If it shows sqlite error:
    - make a different database for testing such as laravel_test
    - create new .env.testing file and add the database connection 
    - also modify the phpunit.xml file
    - Then run the test

### Factories in Laravel
- Create factory php artisan make:factory ProductFactory --model=Post
- use HasFactory in the model
- Return the data from the factory


