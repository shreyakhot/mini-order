# Mini Order & Catalogue Management System

## Features
- Users: Admin / Vendor / Customer (RBAC)
- Products: CRUD, S3 image upload, signed URLs
- Orders: Create, inventory decrement, async notifications (queue)
- Caching: Redis for /products/popular with invalidation
- Logging & Rate-Limiting
- Tests & Postman collection

## Setup
1. Clone repo
2. composer install
3. cp .env.example .env (set DB, S3)
4. php artisan key:generate
5. php artisan migrate
6. php artisan storage:link (if using local)
7. queue worker: php artisan queue:work
8. run tests: vendor/bin/phpunit

## AWS Notes
- Create an S3 bucket, set permissions.
- Set AWS_* in .env.
- Use IAM user with `s3:GetObject`, `s3:PutObject`, `s3:ListBucket`.

## Queue
- Default uses database driver. For production use Redis + horizon or AWS SQS.

## Cache
- Redis recommended. Popular products cached under tag `products` with `popular` key.
- Invalidate on product create/update/destroy and stock changes.

## Postman / Swagger
- Postman collection in /docs/postman_collection.json
- To create Swagger: use `darkaonline/l5-swagger` package and annotate controllers.
