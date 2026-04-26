# 🏗️ Massar Project Architecture

## البنية المعمارية الجديدة (Refactored Architecture)

تم إعادة هيكلة المشروع باستخدام **Service Layer + Repository Pattern** لتحسين:
- ✅ قابلية الصيانة (Maintainability)
- ✅ قابلية الاختبار (Testability)
- ✅ فصل المسؤوليات (Separation of Concerns)
- ✅ تقليل التكرار (DRY)

---

## 📁 بنية المجلدات

```
app/
├── Http/
│   ├── Controllers/         # Controllers رقيقة - فقط تنسيق الطلبات
│   │   ├── PersonController.php
│   │   ├── ProjectController.php
│   │   └── ...
│   ├── Requests/            # Form Request Validation
│   │   ├── StorePersonRequest.php
│   │   ├── UpdatePersonRequest.php
│   │   └── StoreProjectRequest.php
│   └── Resources/           # API Resources (قريباً)
│
├── Models/                  # Eloquent Models
│   ├── Person.php
│   ├── Project.php
│   └── ...
│
├── Repositories/            # Repository Pattern
│   ├── Contracts/           # Interfaces
│   │   ├── RepositoryInterface.php
│   │   ├── PersonRepositoryInterface.php
│   │   └── ProjectRepositoryInterface.php
│   └── Eloquent/            # Implementations
│       ├── BaseRepository.php
│       ├── PersonRepository.php
│       └── ProjectRepository.php
│
├── Services/                # Business Logic Layer
│   ├── CivilRegistryService.php    # التعامل مع السجل المدني
│   ├── PersonService.php           # منطق المستفيدين
│   └── ProjectService.php          # منطق المشاريع
│
├── Rules/                   # Custom Validation Rules
│   └── CivilRegistryExists.php
│
└── Providers/
    └── RepositoryServiceProvider.php  # Service Container Bindings
```

---

## 🔄 تدفق الطلب (Request Flow)

```
HTTP Request
    ↓
Route (web.php)
    ↓
Controller
    ↓
Form Request (Validation)
    ↓
Service Layer (Business Logic)
    ↓
Repository (Data Access)
    ↓
Model → Database
    ↓
Response
```

### مثال: إضافة مستفيد جديد

```php
// 1. Route → Controller
Route::post('/people/store', [PersonController::class, 'store']);

// 2. Controller receives request
public function store(StorePersonRequest $request)
{
    // 3. Service handles business logic
    $person = $this->personService->create($request->all(), Auth::id());
    
    return Redirect::back()->with('success', 'تم الإضافة');
}

// 4. Service validates & coordinates
public function create(array $data, int $userId): ?Person
{
    // Check civil registry
    $civilData = $this->civilRegistry->extractPersonData($data['id_number']);
    
    // Check duplicates
    if ($this->personRepo->idNumberExists($data['id_number'])) {
        return null;
    }
    
    // Create in transaction
    return DB::transaction(fn() => $this->personRepo->create([...']));
}

// 5. Repository handles data access
public function create(array $data): Model
{
    return $this->model->create($data);
}
```

---

## 📦 المكونات الرئيسية

### 1. Repository Pattern

**الفائدة:** فصل منطق الوصول للبيانات عن Business Logic

```php
// Contract
interface PersonRepositoryInterface extends RepositoryInterface
{
    public function getByArea(int $areaId): Collection;
    public function isRegisteredAsWife(string $idNumber): bool;
    // ...
}

// Implementation
class PersonRepository extends BaseRepository implements PersonRepositoryInterface
{
    public function getByArea(int $areaId): Collection
    {
        return $this->model->where('area_id', $areaId)->get();
    }
    
    public function isRegisteredAsWife(string $idNumber): bool
    {
        return $this->model->where(function ($q) use ($idNumber) {
            $q->where('wife_id_number', $idNumber)
              ->orWhere('wife_id_number2', $idNumber);
        })->exists();
    }
}
```

### 2. Service Layer

**الفائدة:** تركيز Business Logic في مكان واحد قابل للاختبار

```php
class PersonService
{
    public function __construct(
        private PersonRepositoryInterface $personRepo,
        private CivilRegistryService $civilRegistry
    ) {}

    public function create(array $data, int $userId): ?Person
    {
        // Validation logic
        // Civil registry checks
        // Transaction management
    }
}
```

### 3. Civil Registry Service

**الفائدة:** عزل التكامل مع قاعدة البيانات الخارجية

```php
class CivilRegistryService
{
    public function lookup(string $idNumber): ?object
    {
        // Centralized sgaza lookup with logging
    }

    public function getAddress(int $govId, ?string $live): string
    {
        // Centralized gov table access
    }
}
```

### 4. Form Request Validation

**الفائدة:** فصل الـ Validation عن Controller

```php
class StorePersonRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id_number' => 'required|numeric|unique:people,id_number',
            'social_status' => 'required|in:married,unmarried,divorced,widow',
            // ...
        ];
    }

    public function messages(): array
    {
        return [
            'id_number.required' => 'رقم الهوية مطلوب',
            // ...
        ];
    }
}
```

---

## 🔧 Dependency Injection

يتم تسجيل جميع الـ Services و Repositories في `RepositoryServiceProvider`:

```php
// Service Container Bindings
$this->app->bind(
    PersonRepositoryInterface::class,
    PersonRepository::class
);

$this->app->singleton(PersonService::class, fn($app) => 
    new PersonService(
        $app->make(PersonRepositoryInterface::class),
        $app->make(CivilRegistryService::class)
    )
);
```

---

## 📊 مقارنة: قبل وبعد

| الجانب | قبل | بعد |
|--------|-----|-----|
| **Validation** | في Controller | Form Request |
| **Business Logic** | في Controller | Service Layer |
| **Data Access** | مباشر في Controller | Repository |
| **External APIs** | موزعة في الكود | CivilRegistryService |
| **Code Duplication** | عالي (3 أماكن) | منخفض (مكان واحد) |
| **Testability** | صعب | سهل |
| **Controller Size** | 400+ سطر | ~200 سطر |

---

## 🧪 الاختبار (Testing)

### Unit Test Example

```php
class PersonServiceTest extends TestCase
{
    public function test_create_person_fails_if_id_exists()
    {
        // Arrange
        $this->personRepo->shouldReceive('idNumberExists')
            ->once()->andReturn(true);
        
        // Act
        $result = $this->service->create(['id_number' => '12345'], 1);
        
        // Assert
        $this->assertNull($result);
    }
}
```

---

## 🚀 الخطوات القادمة

### المرحلة 1: ✅ مكتملة
- [x] Repository Contracts
- [x] Repository Implementations
- [x] Service Layer
- [x] Form Requests
- [x] تحديث PersonController

### المرحلة 2: قيد التنفيذ
- [ ] تحديث ProjectController
- [ ] تحديث AreaController
- [ ] إضافة Database Indexes

### المرحلة 3: قادم
- [ ] Unit Tests
- [ ] API Resources
- [ ] Caching Layer
- [ ] Event/Listener System

---

## 📝 ملاحظات للمطورين

### عند إضافة feature جديد:

1. **أنشئ Repository Method** (إذا لزم الأمر)
   ```php
   // PersonRepositoryInterface.php
   public function getActiveByArea(int $areaId): Collection;
   
   // PersonRepository.php
   public function getActiveByArea(int $areaId): Collection { ... }
   ```

2. **أنشئ Service Method**
   ```php
   // PersonService.php
   public function getActiveByArea(int $areaId): Collection {
       return $this->personRepo->getActiveByArea($areaId);
   }
   ```

3. **استخدم في Controller**
   ```php
   $people = $this->personService->getActiveByArea($areaId);
   ```

4. **لا تضع Business Logic في Controller!**

---

## 🔗 مراجع

- [Laravel Repository Pattern](https://laravel.com/docs/repositories)
- [Service Layer Pattern](https://martinfowler.com/eaaCatalog/serviceLayer.html)
- [SOLID Principles in PHP](https://phptherightway.com/pages/the-good-parts.html#solid)
