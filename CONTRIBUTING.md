# Contributing to OasisFlow SaaS

## Code Standards

### PHP Code Style
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Keep methods focused and single-responsibility
- Add type hints to all function parameters and returns

### Naming Conventions
- Classes: `PascalCase` (e.g., `CustomerService`)
- Functions/Methods: `camelCase` (e.g., `createOrder()`)
- Constants: `SCREAMING_SNAKE_CASE` (e.g., `MAX_RETRIES`)
- Database columns: `snake_case` (e.g., `created_at`)

### Database Migrations
- Always include both `up()` and `down()` methods
- Use appropriate data types
- Add indexes for frequently queried columns
- Use foreign keys for relational integrity
- Add timestamps to tables

### Models
- Use type hints in relationships
- Implement proper casting
- Use mutators/accessors sparingly
- Include model documentation

### Controllers
- Keep business logic in Services
- Validate input thoroughly
- Return appropriate HTTP status codes
- Use resource classes for API responses

### API Responses
```php
// Success
return response()->json([
    'success' => true,
    'data' => $data,
    'message' => 'Operation successful'
]);

// Error
return response()->json([
    'success' => false,
    'error' => 'Error message',
    'code' => 'ERROR_CODE'
], 400);
```

## Git Workflow

### Branching Strategy

```
main (production)
├── develop (staging)
│   ├── feature/customer-portal
│   ├── feature/driver-app
│   ├── bugfix/payment-issue
│   └── hotfix/critical-bug
```

### Commit Messages

```
Type: Subject line (max 50 chars)

Optional detailed explanation

Closes #123
```

Types:
- `feat:` - New feature
- `fix:` - Bug fix
- `refactor:` - Code refactoring
- `docs:` - Documentation
- `test:` - Tests
- `chore:` - Maintenance

Example:
```
feat: Add wallet top-up functionality

Implement wallet credit feature with PayTabs integration.
Users can now add funds to their digital wallet using
multiple payment methods.

Closes #456
```

## Testing

### Unit Tests
```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Customer;

class CustomerTest extends TestCase
{
    public function test_customer_creation()
    {
        $customer = Customer::factory()->create();

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
        ]);
    }
}
```

### Feature Tests
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class OrderTest extends TestCase
{
    public function test_customer_can_create_order()
    {
        $response = $this->post('/customer/orders', [
            'address_id' => 1,
            'items' => [...],
        ]);

        $response->assertCreated();
    }
}
```

Run tests:
```bash
php artisan test
```

## Pull Request Process

1. **Create feature branch**
```bash
git checkout -b feature/your-feature
```

2. **Make changes** with meaningful commits

3. **Push to remote**
```bash
git push origin feature/your-feature
```

4. **Create Pull Request** with:
   - Clear title and description
   - Reference to related issues
   - Screenshots/videos for UI changes
   - Testing instructions

5. **Address review comments**

6. **Merge after approval**

## Documentation

### Code Documentation
```php
/**
 * Process water order for customer
 *
 * @param Customer $customer
 * @param Address $address
 * @param array $items Order items
 * @param array $options Additional options
 *
 * @return Order
 *
 * @throws OrderException
 */
public function createOrder(...)
{
    //
}
```

### API Documentation
```
POST /api/customer/orders
Accept: application/json
Authorization: Bearer {token}

Request:
{
    "address_id": 1,
    "items": [
        {"product_id": 1, "quantity": 2}
    ],
    "delivery_date": "2026-06-20",
    "payment_method": "cash"
}

Response: 201 Created
{
    "id": 1,
    "order_number": "ORD-20260620-ABC123",
    "status": "pending",
    "total": 50.50,
    "created_at": "2026-06-15T10:30:00Z"
}
```

## Security Guidelines

### Password Security
- Never log passwords
- Use bcrypt/argon2 for hashing
- Implement rate limiting on login
- Enforce strong password policies

### Data Privacy
- Implement row-level security
- Encrypt sensitive data in transit and at rest
- Follow GDPR/privacy regulations
- Regular security audits

### API Security
- Use HTTPS only
- Implement CORS properly
- Validate and sanitize all inputs
- Use prepared statements (Eloquent does this)

## Performance Guidelines

### Database
- Use eager loading (with, load)
- Add appropriate indexes
- Avoid N+1 queries
- Use pagination for large datasets
- Cache frequently accessed data

### Frontend
- Lazy load images
- Minify CSS/JS
- Use CDN for static assets
- Implement pagination
- Avoid blocking operations

## Release Process

1. **Prepare Release**
   - Update version in `config/app.php`
   - Update `CHANGELOG.md`
   - Tag commit: `git tag v1.0.0`

2. **Deploy to Staging**
   - Run migrations
   - Run tests
   - Verify functionality

3. **Deploy to Production**
   - Backup database
   - Deploy code
   - Run migrations
   - Monitor logs

## Community

- Issues: [GitHub Issues](https://github.com/alihajavaid/Water-Delivery-System/issues)
- Discussions: [GitHub Discussions](https://github.com/alihajavaid/Water-Delivery-System/discussions)
- Email: support@oasisflow.com

## Code of Conduct

We are committed to providing a welcoming and inclusive environment. All contributors must:

- Be respectful and professional
- Accept constructive criticism
- Focus on what is best for the community
- Report inappropriate behavior to maintainers

---

Thank you for contributing to OasisFlow SaaS! 🚀
