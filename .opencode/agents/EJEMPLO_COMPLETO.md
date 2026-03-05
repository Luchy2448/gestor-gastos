# 📚 Ejemplo de Uso: Agente Laravel Senior Backend Developer

## Solicitud Original del Usuario

```
@laravel-senior-backend-developer

Necesito crear un módulo de gestión de Productos para una tienda online.

Requisitos:
- Controller con métodos CRUD completos
- Form Requests para validación (create y update por separado)
- Resource para transformar respuestas JSON
- Model con relaciones (pertenece a Categoría, tiene muchos Reviews)
- Validaciones:
  * Nombre: requerido, mín 5 caracteres
  * Precio: requerido, numérico, > 0
  * Stock: requerido, entero, >= 0
  * SKU: único, alphanum
  * Descripción: máximo 500 caracteres
- Incluir soft deletes
- Test cases completos para Notion
```

---

## ✅ Respuesta del Agente (EJEMPLO)

### 📄 Archivo 1: app/Http/Controllers/ProductController.php

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Obtener lista paginada de productos activos
     * 
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $products = Product::with(['category', 'reviews'])
            ->paginate(15);

        return ProductResource::collection($products);
    }

    /**
     * Mostrar un producto específico
     * 
     * @param Product $product
     * @return ProductResource
     */
    public function show(Product $product)
    {
        return new ProductResource($product->load(['category', 'reviews']));
    }

    /**
     * Crear nuevo producto
     * 
     * @param StoreProductRequest $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return response()->json(
            new ProductResource($product),
            JsonResponse::HTTP_CREATED
        );
    }

    /**
     * Actualizar producto existente
     * 
     * @param UpdateProductRequest $request
     * @param Product $product
     * @return ProductResource
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product);
    }

    /**
     * Eliminar producto (soft delete)
     * 
     * @param Product $product
     * @return JsonResponse
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
```

### 📄 Archivo 2: app/Http/Requests/StoreProductRequest.php

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determinar si el usuario está autorizado para esta solicitud
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtener las reglas de validación que aplican a la solicitud
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'numeric', 'gt:0'],
            'stock'       => ['required', 'integer', 'gte:0'],
            'sku'         => ['required', 'alpha_num', 'unique:products,sku'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    /**
     * Mensajes personalizados de validación en español
     */
    public function messages(): array
    {
        return [
            'name.required'        => 'El nombre del producto es requerido',
            'name.min'             => 'El nombre debe tener al menos 5 caracteres',
            'price.gt'             => 'El precio debe ser mayor a 0',
            'sku.unique'           => 'El SKU ya existe en el sistema',
            'category_id.required' => 'La categoría es requerida',
            'category_id.exists'   => 'La categoría seleccionada no existe',
        ];
    }
}
```

### 📄 Archivo 3: app/Http/Requests/UpdateProductRequest.php

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determinar si el usuario está autorizado para esta solicitud
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtener las reglas de validación que aplican a la solicitud
     */
    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'min:5', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['sometimes', 'numeric', 'gt:0'],
            'stock'       => ['sometimes', 'integer', 'gte:0'],
            'sku'         => ['sometimes', 'alpha_num', Rule::unique('products', 'sku')->ignore($this->product->id)],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ];
    }

    /**
     * Mensajes personalizados en español
     */
    public function messages(): array
    {
        return [
            'name.min'             => 'El nombre debe tener al menos 5 caracteres',
            'price.gt'             => 'El precio debe ser mayor a 0',
            'sku.unique'           => 'El SKU ya existe en el sistema',
            'category_id.exists'   => 'La categoría seleccionada no existe',
        ];
    }
}
```

### 📄 Archivo 4: app/Http/Resources/ProductResource.php

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transformar recurso a array
     */
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'description'  => $this->description,
            'price'        => $this->price,
            'stock'        => $this->stock,
            'sku'          => $this->sku,
            'category'     => new CategoryResource($this->whenLoaded('category')),
            'reviews_count' => $this->reviews_count ?? $this->reviews()->count(),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
```

### 📄 Archivo 5: app/Models/Product.php

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'sku',
        'category_id',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relación: Producto pertenece a una Categoría
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación: Producto tiene muchas Reviews
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope: Productos con stock disponible
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope: Productos de una categoría específica
     */
    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
}
```

### 📄 Archivo 6: database/migrations/2024_XX_XX_XXXXXX_create_products_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Ejecutar migration
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock');
            $table->string('sku', 100)->unique();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();

            // Índices para mejorar performance
            $table->index('category_id');
            $table->index('sku');
            $table->index(['name', 'created_at']);
        });
    }

    /**
     * Revertir migration
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

---

## 📖 Explicación Técnica Detallada

### **Flujo General**

El módulo de Productos funciona con la siguiente lógica:

1. **GET /api/products** → `index()` Retorna lista paginada con relaciones cargadas
2. **GET /api/products/{id}** → `show()` Retorna un producto con detalles
3. **POST /api/products** → `store()` Crea nuevo producto validando datos
4. **PUT /api/products/{id}** → `update()` Actualiza producto existente
5. **DELETE /api/products/{id}** → `destroy()` Elimina (soft delete) el producto

### **Métodos Principales**

#### `index()`
```
- Usa eager loading: with(['category', 'reviews'])
- Paginación: 15 productos por página
- Retorna ProductResource collection
- Query optimizada: evita N+1 queries
```

#### `store(StoreProductRequest $request)`
```
- StoreProductRequest valida automáticamente los datos
- $request->validated() retorna solo datos validados
- Product::create() asigna masivamente (mass assignment)
- Retorna 201 Created + ProductResource
```

#### `update(UpdateProductRequest $request, Product $product)`
```
- Route Model Binding inyecta el producto automáticamente
- UpdateProductRequest valida datos a actualizar
- Rule::unique() ignora el registro actual en validación SKU
- Retorna 200 OK + ProductResource actualizado
```

#### `destroy(Product $product)`
```
- Usa SoftDeletes (registros no se eliminan, solo se marcan)
- Retorna 204 No Content (respuesta vacía)
- Datos recuperables desde trashed()
```

### **Interacciones con Base de Datos (Eloquent)**

```
✓ index():
  SELECT * FROM products 
  INNER JOIN categories ON products.category_id = categories.id
  LIMIT 15

✓ store():
  INSERT INTO products (name, price, sku, category_id, created_at, updated_at)
  VALUES (...)

✓ update():
  UPDATE products SET name = ?, price = ? WHERE id = ?

✓ destroy():
  UPDATE products SET deleted_at = NOW() WHERE id = ?
```

### **Validaciones Aplicadas**

**StoreProductRequest** (crear nuevo):
- `name`: Requerido, string, 5-255 caracteres
- `price`: Requerido, numérico, > 0
- `stock`: Requerido, entero, >= 0
- `sku`: Requerido, alfanumérico, único en tabla
- `category_id`: Requerido, debe existir en categories
- `description`: Opcional, máx 500 caracteres

**UpdateProductRequest** (actualizar):
- Campos opcionales (sometimes)
- SKU único pero ignora registro actual
- Validaciones idénticas a store pero sin required

### **Middlewares y Seguridad**

```
✓ CSRF Protection: Automático en POST/PUT/DELETE
✓ SQL Injection: Prevenido por Eloquent + prepared statements
✓ Mass Assignment: Controlado por $fillable
✓ Validación: Centralizada en Form Requests
✓ Soft Deletes: Datos recuperables, no se pierden
```

### **Optimizaciones**

```
✓ Eager Loading: Relaciones cargadas con with()
✓ Paginación: No cargar todos los registros
✓ Índices BD: Creados en category_id, sku, name
✓ Casting: Price como decimal:2, fechas como datetime
```

### **Consideraciones Importantes**

1. **Relación con Categoría**: CASCADE delete, productos se eliminan si categoría se elimina
2. **Soft Deletes**: Ver eliminados: `Product::onlyTrashed()` o `withTrashed()`
3. **Rate Limiting**: Agregar middleware si es API pública
4. **Autenticación**: Agregar `auth:sanctum` en rutas si se requiere

---

## ✅ Tabla de Test Cases para Notion

```markdown
| ID | TITLE | DESCRIPTION | PRECONDITION | STEPS | DATA | EXPECTED RESULT | ACTUAL RESULT | PASO? |
|-----|-------|-------------|--------------|-------|------|-----------------|----------------|---------| 
| TC001 | Listar productos | Obtener lista paginada de todos los productos | BD con 20 productos, 3 categorías | 1. GET /api/products | N/A | Status 200, respuesta paginada con 15 items, incluye category y reviews_count | | |
| TC002 | Ver producto específico | Obtener detalles de un producto | Producto con ID 5 existe | 1. GET /api/products/5 | N/A | Status 200, datos completos del producto con categoría y reviews | | |
| TC003 | Crear producto válido | Crear nuevo producto con todos los datos correctos | BD vacía, categoría 1 existe | 1. POST /api/products con datos válidos | `{"name":"Laptop Pro","description":"Laptop potente","price":1500.00,"stock":10,"sku":"LAPTOPPR001","category_id":1}` | Status 201, producto creado con ID generado | | |
| TC004 | Validar nombre vacío | Rechazar creación si nombre está vacío | N/A | 1. POST /api/products sin name | `{"price":100,"stock":5,"sku":"TEST001","category_id":1}` | Status 422, error: "El nombre del producto es requerido" | | |
| TC005 | Validar nombre muy corto | Rechazar si nombre < 5 caracteres | N/A | 1. POST /api/products con name: "Abc" | `{"name":"Abc","price":100,"stock":5,"sku":"TEST002","category_id":1}` | Status 422, error: "El nombre debe tener al menos 5 caracteres" | | |
| TC006 | Validar precio inválido | Rechazar si precio <= 0 | N/A | 1. POST /api/products con price: -50 | `{"name":"Producto","price":-50,"stock":5,"sku":"TEST003","category_id":1}` | Status 422, error: "El precio debe ser mayor a 0" | | |
| TC007 | Validar SKU único | Rechazar SKU duplicado | Producto con sku "UNIQUE001" existe | 1. POST /api/products con sku duplicado | `{"name":"Otro Producto","price":100,"stock":5,"sku":"UNIQUE001","category_id":1}` | Status 422, error: "El SKU ya existe en el sistema" | | |
| TC008 | Actualizar producto | Modificar datos de producto existente | Producto ID 3 existe con price 500 | 1. PUT /api/products/3 | `{"price":750.00,"stock":20}` | Status 200, producto actualizado con price 750, stock 20 | | |
| TC009 | Actualizar SKU a único | Cambiar SKU sin generar conflicto | Producto ID 2 con sku "OLD", producto ID 3 con sku "EXIST" | 1. PUT /api/products/2 | `{"sku":"NEWSKU001"}` | Status 200, SKU actualizado sin conflicto | | |
| TC010 | Eliminar producto | Soft delete de producto (no se elimina físicamente) | Producto ID 4 existe | 1. DELETE /api/products/4 | N/A | Status 204, deleted_at se marca con fecha actual, producto NO aparece en listado | | |
| TC011 | Verificar soft delete | Confirmar que soft delete no elimina datos | Después de TC010 | 1. Ejecutar query directa SELECT * FROM products WHERE id=4 AND deleted_at IS NOT NULL | N/A | Registro existe con deleted_at = fecha/hora actual | | |
| TC012 | Stock negativo rechazado | Rechazar stock negativo | N/A | 1. POST /api/products con stock -5 | `{"name":"Producto","price":100,"stock":-5,"sku":"TEST004","category_id":1}` | Status 422, error: "Validación fallida" | | |
| TC013 | Descripción muy larga | Rechazar descripción > 500 caracteres | N/A | 1. POST /api/products con description de 501 caracteres | `{"name":"Producto","price":100,"stock":5,"sku":"TEST005","category_id":1,"description":"[501 caracteres]"}` | Status 422, error: "Descripción no debe exceder 500 caracteres" | | |
| TC014 | Categoría inexistente | Rechazar si category_id no existe | N/A | 1. POST /api/products con category_id inexistente | `{"name":"Producto","price":100,"stock":5,"sku":"TEST006","category_id":9999}` | Status 422, error: "La categoría seleccionada no existe" | | |
| TC015 | Performance - Eager Loading | Verificar que relaciones se cargan eficientemente | 100 productos con categorías | 1. GET /api/products 2. Verificar número de queries en debugbar | N/A | Máximo 3 queries (products + categories + reviews_count) | | |
```

---

## 🎯 Cómo Usar Este Ejemplo

1. **Copiar el código**: Cada archivo PHP a su ruta respectiva
2. **Ejecutar migración**: `php artisan migrate`
3. **Copiar tabla de tests**: Paste en Notion
4. **Completar testing**: Rellena ACTUAL RESULT y PASO? mientras pruebas

¡Listo para comenzar! 🚀
