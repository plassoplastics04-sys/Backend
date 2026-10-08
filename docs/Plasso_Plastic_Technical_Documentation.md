# Plasso Plastic – Technical Documentation

## Contents

1. Backend & API
2. Database
3. Data Migration & Data Continuity
4. Uploaded Images, Documents & File Storage
5. Notifications
6. Third-Party Integrations

Appendix A – Data Dictionary

Attachment: `Plasso_Plastic_API.postman_collection.json` (Postman collection with all API endpoints)

---

## 1. Backend & API

### 1.1 Backend Technology / Framework

| Item | Details |
|---|---|
| Language | PHP 7.2.5+ |
| Framework | Laravel 7.29 |
| Database | MySQL |
| API Authentication | Laravel Passport 9 (OAuth2 Bearer tokens) |
| API Documentation | L5-Swagger 8.4 (OpenAPI 3) |
| Other key packages | Intervention Image (image processing), Maatwebsite Excel (exports), Laravel Telescope (request monitoring), Laravel CORS |
| Admin Panel | Laravel Blade (server-rendered), session-based login |
| Hosting | AWS EC2 (Mumbai region) |

### 1.2 API Base URL(s)

| Environment | Base URL |
|---|---|
| Production (current, V2) | `http://3.108.36.161/plasso-plastic/api/v2` |
| Production (legacy, V1) | `http://3.108.36.161/plasso-plastic/api` |
| Admin Panel | `http://3.108.36.161/plasso-plastic/admin` |

> The mobile apps should use **V2**. V1 is kept only for older app versions.

### 1.3 API Documentation

- **Postman collection:** `Plasso_Plastic_API.postman_collection.json` (attached). It covers every V1 and V2 endpoint, lists the request fields and validation rules, and saves the login token automatically.
- **Swagger / OpenAPI:** `http://3.108.36.161/plasso-plastic/api/documentation`. This currently covers most V2 endpoints. The Postman collection is the complete reference.

### 1.4 Complete API Endpoint List (V2)

All paths are relative to `/api/v2`.

#### 1.4.1 Public (no token required)

| Method | Endpoint | Purpose |
|---|---|---|
| POST | `/login` | Login for Seller or Buyer using a mobile number |
| POST | `/signup` | Register a Seller or Buyer |
| POST | `/mobile-no` | Check whether a mobile number is registered |
| POST | `/delete-account` | Delete an account |
| GET | `/scrap-type` | List of scrap types |
| GET | `/scrap-type-color` | List of scrap colours |
| GET | `/scrap-form` | List of scrap forms |
| GET | `/quantity-unit` | List of quantity units |
| GET | `/application` | List of applications |
| POST | `/cms` | CMS content (terms, privacy, about) |
| POST | `/faq` | FAQ list |
| GET | `/help-support` | Help and support details |
| GET | `/app-version/{app_type}` | Latest app version (for force update) |

OTP endpoints (V1 only, `/api`): `POST /send-otp`, `GET /verify-otp`.

#### 1.4.2 Seller APIs (`/seller/...`, Seller token required)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/check-status` | Account verification status |
| GET | `/try-again` | Reset a rejected registration |
| POST | `/home` | Home screen data |
| POST | `/view-all-item` | All buyer requests (paginated) |
| POST | `/item-details` | Request details |
| POST | `/request-details` | Product request details |
| POST | `/request-now` | Respond to a buyer request |
| POST | `/request-list` | Seller's requests (ongoing or history) |
| POST | `/add-product` | Add a scrap product |
| POST | `/custom-product` | Add a custom product |
| POST | `/product/status` | Product or order status list |
| POST | `/product/status-details` | Product or order status details |
| POST | `/rating-review` | Submit a rating and review |
| POST | `/contact-us` | Contact or callback request |
| POST | `/chat/send-message` | Send a chat message |
| POST | `/chat/details` | Chat messages for a request |
| GET | `/get-profile` | Get profile |
| POST | `/edit-profile` | Update profile |
| POST | `/device-token` | Update FCM push token |
| GET | `/notification` | Notification list |
| GET | `/delete-account` | Delete own account |

#### 1.4.3 Buyer APIs (`/user/...`, Buyer token required)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/check-status` | Account verification status |
| GET | `/try-again` | Reset a rejected registration |
| POST | `/home` | Home screen data |
| POST | `/view-all-product` | All products |
| POST | `/product-details` | Product details |
| POST | `/request-now` | Request a product |
| POST | `/order-request` | Place an order request |
| POST | `/custom-order-request` | Custom order request |
| POST | `/custom-add-request` | Add a custom requirement |
| POST | `/order-status` | Order list by status |
| POST | `/order-details` | Order details |
| POST | `/order-history` | Order history (filter by type and date) |
| POST | `/rating-review` | Submit a rating and review |
| POST | `/contact-us` | Contact or callback request |
| POST | `/chat/send-message` | Send a chat message |
| POST | `/chat/details` | Chat messages for a request |
| GET | `/get-profile` | Get profile |
| POST | `/edit-profile` | Update profile |
| POST | `/device-token` | Update FCM push token |
| GET | `/notification` | Notification list |
| GET | `/delete-account` | Delete own account |

### 1.5 Request & Response Format

**Request**
- POST requests use `multipart/form-data`, which is needed for image uploads. Multiple images are sent as `images[]`.
- GET requests use query-string parameters.
- Headers: `Accept: application/json`, and `Authorization: Bearer <token>` for protected APIs.
- Images: JPEG or PNG, up to 2 MB for profile images and up to 4 MB for product images.
- Pagination: `page` parameter, 10 items per page.

**Response (standard envelope)**
```json
{
  "status": 200,
  "message": "Success",
  "data": { }
}
```
> Most business errors are returned with **HTTP 200** and an error code in the `status` field. Clients must always check `status` in the response body.

### 1.6 Authentication Mechanism

- Login is by **mobile number**. The OTP is verified through MSG91 (see section 6).
- `POST /login` with `user_type` (1 = Seller, 2 = Buyer) and `mobile_no`. The response includes `access_token`, `token_type` ("Bearer") and `expire_at`.
- Tokens are Laravel Passport OAuth2 personal access tokens.
- Sellers and Buyers have separate token guards. A Seller token cannot call Buyer APIs, and a Buyer token cannot call Seller APIs.
- An expired or invalid token returns HTTP 401 with this body:
  `{"statusCode": 401, "message": "Your token has been expired. Please login again."}`
- An inactive account returns `{"status": 401, "message": "Your Account is inactive"}`.

### 1.7 Authorization & Role Permissions

**Mobile app roles**

| Role | user_type | Access |
|---|---|---|
| Seller | 1 | `/seller/*` APIs |
| Buyer | 2 | `/user/*` APIs |

New accounts must be approved by an admin. `check-status` returns the verification state.

**Admin panel roles**
- **Super Admin:** full access.
- **Sub-admin roles:** created by the Super Admin under Role Management. Each role is given **View / Create / Edit / Delete** permissions per module.
- **Modules:** Dashboard, User Management, Account Requests, Product Management, Order Management, Payment Management, Master Data, CMS, FAQ, Banner Management, Advertisement Management, Notification Management, Sub-admin Management, Role Management.

### 1.8 API Credentials / Secrets

Credentials are **not included in this document**. Once access is approved, they will be shared separately through a secure channel. They cover:
- Server (SSH) and database access
- Application `.env` configuration
- MSG91 auth key
- Firebase (FCM) server key
- SMTP email account
- Admin panel login

### 1.9 Third-Party Integrations

See **section 6 – Third-Party Integrations**. In short: MSG91 (SMS OTP), Firebase Cloud Messaging (push notifications), GoDaddy SMTP (email), Google Maps (admin panel) and AWS EC2 (hosting).

### 1.10 Webhook Configurations

**Not applicable.** The system does not expose or consume any webhooks.

### 1.11 API Error Codes & Handling Rules

| `status` code | Meaning | Client action |
|---|---|---|
| 200 | Success | Use `data` |
| 400 | Failed or invalid request (including "Your Account is deleted") | Show `message` |
| 401 | Token expired or invalid, or account inactive | Log the user out and send them back to login |
| 402 | Record does not exist | Show `message` |
| 403 | Already exists or access denied | Show `message` |
| 405 | Incorrect parameter | Fix the request |
| 406 | Invalid or blocked (for example, wrong image type) | Show `message` |
| 418 | Required parameter missing | Fix the request |
| 422 | Validation error (HTTP 422, with an `errors` object per field) | Show the field errors |
| 500 | Server error | Show a generic error and retry |

---

## 2. Database

### 2.1 Overview

| Item | Details |
|---|---|
| Database technology | MySQL (relational) |
| Database engine / charset | InnoDB, utf8mb4 (`utf8mb4_unicode_ci`) |
| Access layer | Laravel Eloquent ORM and Laravel migrations |
| Host / server | Same AWS EC2 server as the application (`127.0.0.1:3306`, not exposed publicly) |
| Database name | `plasso-plastic` |
| Number of tables | 106 application tables, plus framework tables for Passport, Telescope and migrations |
| Schema source | `database/migrations` (112 migration files) in the source code |

### 2.2 Access

- The database only accepts connections from the application server; it is not open to the internet.
- Access is given according to company security policy:
  - **Read-only** user for reporting and analysis.
  - **Read/write** user for development, given only after approval.
  - Access is through an SSH tunnel to the server.
- Database credentials are **not included in this document**. They will be shared separately through a secure channel after approval.

### 2.3 Schema & Documentation

- The complete table-by-table schema is in **Appendix A – Data Dictionary** below.
- A structure-only SQL export (`schema.sql`) will be generated from the live database and shared with the data backup.

> **Note:** a few columns were added directly on the live database and do not exist in the migration files. For example, the code uses `users.is_deleted` and `sellers.is_deleted`, but no migration creates them. The live `schema.sql` export is the final reference wherever it differs from this document.

### Tables by Module

| Module | Tables |
|---|---|
| Users & Accounts | `users`, `sellers`, `offline_users`, `offline_sellers`, `buyer_edit_profiles`, `seller_edit_profiles`, `buyer_account_logs`, `seller_account_logs`, `offline_buyer_account_logs`, `offline_seller_account_logs`, `password_resets`, `credits` |
| Admin & Access Control | `admins`, `admin_roles`, `modules`, `accesses`, `module_accesses`, `admin_notifications`, `admin_notices` |
| Master Data | `scrap_types`, `scrap_type_colors`, `scrap_type_images`, `scrap_forms`, `quantity_units`, `applications`, `scrap_rates`, `plasso_states`, `plasso_cities`, `app_versions` |
| Products & Inventory | `products`, `product_images`, `seller_products`, `seller_product_images`, `product_logs`, `seller_product_logs`, `inventory_logs`, `product_buyer_responses` |
| Requests, Orders & Responses | `requests`, `request_details`, `request_images`, `request_logs`, `selected_users`, `response_details`, `response_detail_images`, `response_logs`, `orders`, `order_images`, `order_seller_responses`, `order_seller_response_logs`, `order_seller_response_images`, `seller_request_logs`, `buyer_request_logs`, `request_picking_statuses`, `admin_buyer_responses`, `admin_seller_responses`, `seller_payment_negotiations`, `seller_delivery_terms` |
| Payments, Pickup, Delivery & Purchase Orders | `seller_admin_payments`, `seller_admin_payment_statuses`, `seller_admin_pickups`, `seller_admin_deliveries`, `seller_admin_pos`, `admin_buyer_payments`, `buyer_admin_payment_statuses`, `admin_buyer_deliveries`, `admin_buyer_pos`, `buyer_dispatch_steps`, `buyer_dispatch_details`, `view_buyer_delivery_steps`, `view_buyer_delivery_details`, `view_buyer_payments`, `seller_payment_histories`, `buyer_payment_histories`, `profits` |
| Chat, Ratings & Notifications | `chat_sellers`, `chat_buyers`, `seller_chats`, `buyer_chats`, `rating_and_review_sellers`, `rating_and_review_buyers`, `seller_rating_and_reviews`, `buyer_rating_and_reviews`, `admin_seller_ratings`, `admin_buyer_ratings`, `seller_notifications`, `buyer_notifications`, `seller_badges`, `buyer_badges`, `seller_alloted_badges`, `buyer_alloted_badges` |
| Content & Support | `cms`, `faqs`, `banners`, `banner_logs`, `advertisements`, `help_supports`, `buyer_queries`, `seller_queries`, `buyer_query_responses`, `seller_query_responses` |
| Audit Logs (Master Data) | `scrap_type_logs`, `application_logs`, `quantity_unit_logs`, `scrap_rate_logs`, `scrap_form_logs` |
| System | `failed_jobs` |

These tables are created automatically by the packages the system uses: `oauth_access_tokens`, `oauth_refresh_tokens`, `oauth_clients`, `oauth_personal_access_clients` and `oauth_auth_codes` (Laravel Passport, login tokens), plus `telescope_entries`, `telescope_entries_tags` and `telescope_monitoring` (Laravel Telescope, request logs that are cleared daily) and `migrations`.


### 2.4 Main Relationships

| Entity | Relationship |
|---|---|
| Seller (`sellers`) | Has many products (`seller_products`, `products`), requests, chats, ratings, notifications, payments and pickups |
| Buyer (`users`) | Has many orders, requests, chats, ratings, notifications, payments and deliveries |
| Request (`requests`) | Main trading record for seller listings, buyer requirements and responses. `requests.request_id` links a response to its parent request. `requests.user_id` combined with `user_type` (1 = seller, 2 = buyer, 3 = admin) identifies the owner. |
| Request children | `request_details`, `request_images`, `request_logs`, `response_details`, `selected_users` |
| Product (`products`) | Belongs to a seller and a scrap type, with images and logs |
| Order (`orders`) | Belongs to a buyer and a product, with images, seller responses, payments and delivery steps |
| Admin (`admins`) | Belongs to a role (`admin_roles`). Role permissions are stored in `module_accesses` (role × module × access). |
| Master data | `scrap_types`, `scrap_forms`, `scrap_type_colors`, `quantity_units` and `applications` are referenced by products, requests and orders |

### Relationships (Foreign Keys)

| Table | Column | References | On Delete |
|---|---|---|---|
| `plasso_cities` | `plasso_state_id` | `plasso_states.id` | CASCADE |
| `admins` | `role_id` | `admin_roles.id` | RESTRICT |
| `seller_products` | `seller_id` | `sellers.id` | CASCADE |
| `seller_products` | `scrap_type_id` | `scrap_types.id` | CASCADE |
| `seller_products` | `quantity_unit_id` | `quantity_units.id` | RESTRICT |
| `seller_product_images` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `products` | `seller_id` | `sellers.id` | CASCADE |
| `products` | `scrap_type_id` | `scrap_types.id` | CASCADE |
| `products` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `products` | `added_by` | `admins.id` | RESTRICT |
| `products` | `quantity_unit_id` | `quantity_units.id` | RESTRICT |
| `product_images` | `product_id` | `products.id` | RESTRICT |
| `orders` | `product_id` | `products.id` | RESTRICT |
| `orders` | `scrap_type_id` | `scrap_types.id` | RESTRICT |
| `orders` | `user_id` | `users.id` | RESTRICT |
| `orders` | `quantity_unit_id` | `quantity_units.id` | RESTRICT |
| `seller_rating_and_reviews` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_rating_and_reviews` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `buyer_rating_and_reviews` | `user_id` | `users.id` | RESTRICT |
| `buyer_rating_and_reviews` | `order_id` | `orders.id` | RESTRICT |
| `buyer_queries` | `user_id` | `users.id` | RESTRICT |
| `buyer_queries` | `responed_by` | `admins.id` | RESTRICT |
| `seller_queries` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_queries` | `responed_by` | `admins.id` | RESTRICT |
| `seller_chats` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `seller_chats` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_chats` | `admin_id` | `admins.id` | RESTRICT |
| `buyer_chats` | `order_id` | `orders.id` | RESTRICT |
| `buyer_chats` | `user_id` | `users.id` | RESTRICT |
| `buyer_chats` | `admin_id` | `admins.id` | RESTRICT |
| `seller_edit_profiles` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_edit_profiles` | `action_taken_by` | `admins.id` | RESTRICT |
| `buyer_edit_profiles` | `user_id` | `users.id` | RESTRICT |
| `buyer_edit_profiles` | `action_taken_by` | `admins.id` | RESTRICT |
| `module_accesses` | `admin_role_id` | `admin_roles.id` | RESTRICT |
| `module_accesses` | `module_id` | `modules.id` | RESTRICT |
| `module_accesses` | `access_id` | `accesses.id` | RESTRICT |
| `admin_seller_ratings` | `seller_id` | `sellers.id` | RESTRICT |
| `admin_seller_ratings` | `request_id` | `requests.id` | RESTRICT |
| `admin_seller_ratings` | `rated_by` | `admins.id` | RESTRICT |
| `admin_buyer_ratings` | `user_id` | `users.id` | RESTRICT |
| `admin_buyer_ratings` | `request_id` | `requests.id` | RESTRICT |
| `admin_buyer_ratings` | `rated_by` | `admins.id` | RESTRICT |
| `seller_notifications` | `seller_id` | `sellers.id` | RESTRICT |
| `buyer_notifications` | `user_id` | `users.id` | RESTRICT |
| `scrap_type_images` | `scrap_type_id` | `scrap_types.id` | RESTRICT |
| `seller_query_responses` | `seller_query_id` | `seller_queries.id` | RESTRICT |
| `seller_query_responses` | `responed_by` | `admins.id` | RESTRICT |
| `buyer_query_responses` | `buyer_query_id` | `buyer_queries.id` | RESTRICT |
| `buyer_query_responses` | `responed_by` | `admins.id` | RESTRICT |
| `scrap_rates` | `scrap_type_id` | `scrap_types.id` | RESTRICT |
| `scrap_rates` | `unit` | `quantity_units.id` | RESTRICT |
| `seller_payment_histories` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `seller_payment_histories` | `accepted_by` | `admins.id` | RESTRICT |
| `buyer_payment_histories` | `order_id` | `orders.id` | RESTRICT |
| `buyer_payment_histories` | `accepted_by` | `admins.id` | RESTRICT |
| `admin_buyer_responses` | `order_id` | `orders.id` | RESTRICT |
| `admin_buyer_responses` | `responed_by` | `admins.id` | RESTRICT |
| `admin_seller_responses` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `admin_seller_responses` | `responed_by` | `admins.id` | RESTRICT |
| `seller_account_logs` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_account_logs` | `admin_id` | `admins.id` | RESTRICT |
| `buyer_account_logs` | `user_id` | `users.id` | RESTRICT |
| `buyer_account_logs` | `admin_id` | `admins.id` | RESTRICT |
| `seller_request_logs` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `seller_request_logs` | `admin_id` | `admins.id` | RESTRICT |
| `buyer_request_logs` | `order_id` | `orders.id` | RESTRICT |
| `buyer_request_logs` | `admin_id` | `admins.id` | RESTRICT |
| `product_logs` | `product_id` | `products.id` | RESTRICT |
| `product_logs` | `admin_id` | `admins.id` | RESTRICT |
| `banner_logs` | `banner_id` | `banners.id` | RESTRICT |
| `banner_logs` | `admin_id` | `admins.id` | RESTRICT |
| `seller_badges` | `added_by` | `admins.id` | RESTRICT |
| `buyer_badges` | `added_by` | `admins.id` | RESTRICT |
| `buyer_alloted_badges` | `buyer_badge_id` | `buyer_badges.id` | RESTRICT |
| `buyer_alloted_badges` | `user_id` | `users.id` | RESTRICT |
| `buyer_alloted_badges` | `alloted_by` | `admins.id` | RESTRICT |
| `seller_alloted_badges` | `seller_badge_id` | `seller_badges.id` | RESTRICT |
| `seller_alloted_badges` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_alloted_badges` | `alloted_by` | `admins.id` | RESTRICT |
| `admin_notices` | `assigned_to` | `admins.id` | RESTRICT |
| `admin_notices` | `assigned_by` | `admins.id` | RESTRICT |
| `order_images` | `order_id` | `orders.id` | RESTRICT |
| `scrap_type_logs` | `scrap_type_id` | `scrap_types.id` | RESTRICT |
| `scrap_type_logs` | `admin_id` | `admins.id` | RESTRICT |
| `application_logs` | `application_id` | `applications.id` | RESTRICT |
| `application_logs` | `admin_id` | `admins.id` | RESTRICT |
| `quantity_unit_logs` | `quantity_unit_id` | `quantity_units.id` | RESTRICT |
| `quantity_unit_logs` | `admin_id` | `admins.id` | RESTRICT |
| `scrap_rate_logs` | `scrap_rate_id` | `scrap_rates.id` | RESTRICT |
| `scrap_rate_logs` | `old_scrap_type_id` | `scrap_types.id` | RESTRICT |
| `scrap_rate_logs` | `admin_id` | `admins.id` | RESTRICT |
| `offline_seller_account_logs` | `seller_id` | `offline_sellers.id` | RESTRICT |
| `offline_seller_account_logs` | `admin_id` | `admins.id` | RESTRICT |
| `offline_buyer_account_logs` | `user_id` | `offline_users.id` | RESTRICT |
| `offline_buyer_account_logs` | `admin_id` | `admins.id` | RESTRICT |
| `scrap_form_logs` | `scrap_form_id` | `scrap_forms.id` | RESTRICT |
| `scrap_form_logs` | `admin_id` | `admins.id` | RESTRICT |
| `order_seller_response_logs` | `order_seller_response_id` | `order_seller_responses.id` | RESTRICT |
| `order_seller_response_logs` | `admin_id` | `admins.id` | RESTRICT |
| `order_seller_response_logs` | `seller_id` | `sellers.id` | RESTRICT |
| `seller_payment_negotiations` | `order_seller_response_id` | `order_seller_responses.id` | RESTRICT |
| `seller_payment_negotiations` | `admin_id` | `admins.id` | RESTRICT |
| `seller_delivery_terms` | `order_seller_response_id` | `order_seller_responses.id` | RESTRICT |
| `seller_delivery_terms` | `admin_id` | `admins.id` | RESTRICT |
| `order_seller_response_images` | `order_seller_response_id` | `order_seller_responses.id` | RESTRICT |
| `request_picking_statuses` | `order_seller_response_id` | `order_seller_responses.id` | RESTRICT |
| `request_picking_statuses` | `admin_id` | `admins.id` | RESTRICT |
| `seller_product_logs` | `seller_product_id` | `seller_products.id` | RESTRICT |
| `inventory_logs` | `request_id` | `requests.id` | RESTRICT |
| `inventory_logs` | `admin_id` | `admins.id` | RESTRICT |
| `selected_users` | `request_id` | `requests.id` | RESTRICT |
| `request_details` | `request_id` | `requests.id` | RESTRICT |
| `request_images` | `request_id` | `requests.id` | RESTRICT |
| `request_logs` | `request_id` | `requests.id` | RESTRICT |
| `seller_admin_payments` | `request_id` | `requests.id` | RESTRICT |
| `seller_admin_payments` | `admin_id` | `admins.id` | RESTRICT |
| `seller_admin_deliveries` | `request_id` | `requests.id` | RESTRICT |
| `seller_admin_deliveries` | `admin_id` | `admins.id` | RESTRICT |
| `seller_admin_pickups` | `request_id` | `requests.id` | RESTRICT |
| `seller_admin_pickups` | `admin_id` | `admins.id` | RESTRICT |
| `seller_admin_payment_statuses` | `request_id` | `requests.id` | RESTRICT |
| `chat_sellers` | `request_id` | `requests.id` | RESTRICT |
| `chat_sellers` | `seller_id` | `sellers.id` | RESTRICT |
| `chat_sellers` | `admin_id` | `admins.id` | RESTRICT |
| `rating_and_review_sellers` | `seller_id` | `sellers.id` | RESTRICT |
| `rating_and_review_sellers` | `request_id` | `requests.id` | RESTRICT |
| `seller_admin_pos` | `request_id` | `requests.id` | RESTRICT |
| `chat_buyers` | `request_id` | `requests.id` | RESTRICT |
| `chat_buyers` | `user_id` | `users.id` | RESTRICT |
| `chat_buyers` | `admin_id` | `admins.id` | RESTRICT |
| `rating_and_review_buyers` | `user_id` | `users.id` | RESTRICT |
| `rating_and_review_buyers` | `request_id` | `requests.id` | RESTRICT |
| `response_details` | `request_id` | `requests.id` | RESTRICT |
| `response_detail_images` | `response_detail_id` | `response_details.id` | RESTRICT |
| `response_logs` | `request_id` | `requests.id` | RESTRICT |
| `buyer_dispatch_steps` | `request_id` | `requests.id` | RESTRICT |
| `buyer_dispatch_details` | `buyer_dispatch_step_id` | `buyer_dispatch_steps.id` | RESTRICT |
| `buyer_admin_payment_statuses` | `request_id` | `requests.id` | RESTRICT |
| `admin_buyer_payments` | `request_id` | `requests.id` | RESTRICT |
| `admin_buyer_payments` | `admin_id` | `admins.id` | RESTRICT |
| `admin_buyer_deliveries` | `request_id` | `requests.id` | RESTRICT |
| `admin_buyer_deliveries` | `admin_id` | `admins.id` | RESTRICT |
| `admin_buyer_pos` | `request_id` | `requests.id` | RESTRICT |
| `view_buyer_delivery_steps` | `request_id` | `requests.id` | RESTRICT |
| `view_buyer_delivery_details` | `view_buyer_delivery_step_id` | `view_buyer_delivery_steps.id` | RESTRICT |
| `view_buyer_payments` | `request_id` | `requests.id` | RESTRICT |

### 2.5 Primary Keys, Foreign Keys & Indexes

- **Primary keys:** every table has an auto-increment `id` (BIGINT UNSIGNED) primary key.
- **Foreign keys:** 147 foreign-key constraints, listed in section 2.4. MySQL also indexes every foreign-key column automatically.
- **Unique indexes:**

| Table | Column | Type |
|---|---|---|
| `users` | `mobile_no` | UNIQUE |
| `sellers` | `mobile_no` | UNIQUE |
| `offline_users` | `mobile_no` | UNIQUE |
| `offline_sellers` | `mobile_no` | UNIQUE |
| `admins` | `email` | UNIQUE |
| `password_resets` | `email` | INDEX |

### 2.6 Views, Functions, Triggers & Stored Procedures

- **None.** The application does not use database views, stored procedures, functions or triggers. All business logic is in the Laravel application code.
- Tables whose names start with `view_` (`view_buyer_payments`, `view_buyer_delivery_steps`, `view_buyer_delivery_details`) are **normal tables**, not database views.

### 2.7 Common Status Values

| Table.Column | Values |
|---|---|
| `users.status`, `sellers.status`, `products.status`, `seller_products.status` | 0 = Inactive / Pending, 1 = Active / Approved, 2 = Rejected |
| `users.account_type`, `sellers.account_type` | 1 = New, 0 = Existing |
| `users.is_deleted`, `sellers.is_deleted` | 0 = Active, 1 = Deleted by user |
| `admins.status` | 0 = Inactive, 1 = Active |
| `requests.user_type` | 1 = Seller, 2 = Buyer, 3 = Admin |
| `requests.request_type` | 1 = Request, 2 = Response |
| `requests.product_type` | 0 = Marketplace, 1 = Custom request |
| `requests.post_status` | 0 = Hidden from marketplace, 1 = Shown on marketplace |
| `orders.order_type` | 1 = Product, 2 = Custom |
| `payment_status` (requests, products, orders) | 0 = Not paid, 1 = Paid, 2 = Partially paid |
| `wash_type` | 0 = Unwashed, 1 = Washed |
| API `user_type` | 1 = Seller, 2 = Buyer |

All timestamps (`created_at`, `updated_at`, `accepted_at` and so on) are stored in the server time zone, **Asia/Kolkata (IST)**. Dates use the format `YYYY-MM-DD HH:MM:SS`.

### 2.8 Backup / Export

- A **full SQL dump** (structure and data) and a **structure-only dump** will be taken from the live server and shared through a secure channel. The command used:
  - `mysqldump --single-transaction --routines --triggers plasso-plastic > plasso_full_<date>.sql`
  - `mysqldump --no-data plasso-plastic > plasso_schema_<date>.sql`

### 2.9 Data Dictionary

See **Appendix A** at the end of this document.

---

## 3. Data Migration & Data Continuity

### 3.1 Backup Before Any Change

- A full database dump and a full copy of uploaded files (section 4) will be taken **before** any migration or development change.
- Backups will be checked by restoring them on a separate server and comparing record counts.

### 3.2 Data Export

- Data can be exported as a full SQL dump, or as CSV/Excel files per table if needed.
- The admin panel also has Excel exports for products and other listings.

### 3.3 Schema, Field Definitions & Record Structure

- Defined in section 2 and in Appendix A.
- Every record keeps its original **`id`**, foreign-key IDs, **`created_at`/`updated_at` timestamps** and **status values** (section 2.7).

### 3.4 User / Account Mapping

| Account type | Table | Login identifier | Notes |
|---|---|---|---|
| Seller (app) | `sellers` | `mobile_no` (unique) | OTP login, token issued by Passport |
| Buyer (app) | `users` | `mobile_no` (unique) | OTP login, token issued by Passport |
| Offline Seller | `offline_sellers` | `mobile_no` (unique) | Created by admin, no app login |
| Offline Buyer | `offline_users` | `mobile_no` (unique) | Created by admin, no app login |
| Admin / Sub-admin | `admins` | `email` (unique) | Password (bcrypt hash), role in `role_id` |

- Sellers and buyers are separate tables, so a seller and a buyer can have the same `id` value. Always use **`id` together with `user_type`** to identify an account. The `requests` table follows this same pattern.
- Passwords are stored as bcrypt hashes and can be migrated as they are.
- Existing login tokens (`oauth_*` tables) do not need to be migrated. Users can simply log in again.

### 3.5 Historical Records

- Full history is kept in log tables: `*_logs`, `*_account_logs`, `request_logs`, `response_logs`, `inventory_logs`, payment and status tables.
- All historical orders, requests, payments, chats, ratings and notifications stay in the database. Nothing is archived or purged, except Telescope debug entries, which are cleared daily.

### 3.6 Migration / Mapping Rules

1. Keep all primary-key `id` values exactly as they are, so relationships and file paths stay valid.
2. Keep every foreign-key value and the `user_type` discriminator columns.
3. Keep timestamps as they are (IST) and do not convert them.
4. Keep status codes as they are (section 2.7), or map them one-to-one through a documented mapping table.
5. Keep file path values (for example `/storage/product/23/…jpg`) or rewrite them with a single prefix replacement (see section 4.8).
6. Migrate in dependency order: master data → admins/roles → sellers/users → products/requests → orders/responses → payments/deliveries → chats/ratings/notifications → logs.

### 3.7 Data Validation After Migration

- **Row count** for every table: source and target must match.
- **Foreign-key check:** zero orphan records.
- **Checksums** on key tables (`users`, `sellers`, `requests`, `orders`, payment tables).
- **Sample checks:** 20 random sellers, buyers and orders compared field by field, including images.
- **App test:** login, viewing history, placing a request or order, and the admin panel reports.

### 3.8 Rollback Plan

1. The original database and files stay untouched and read-only until the migration is approved.
2. If validation fails, point the application back to the original database and storage. This only needs an `.env` change, so the expected downtime is a few minutes.
3. Fix the issue, then repeat the migration from the backup.
4. A final cut-over is done only after written sign-off.

### 3.9 Data Safety Confirmation

No existing business data will be deleted or changed by the migration:
- A verified full backup is taken first.
- The source system is kept read-only.
- Every record, ID, timestamp, status value and file is validated before cut-over.

---

## 4. Uploaded Images, Documents & File Storage

### 4.1 Storage Provider

| Item | Details |
|---|---|
| Storage | Local disk on the AWS EC2 application server (Laravel `public` disk) |
| Physical path | `storage/app/public/` |
| Public URL path | `/storage/...`, served through the `public/storage` link |
| Full URL example | `http://3.108.36.161/plasso-plastic/storage/product/23/1663406834image.jpg` |
| Cloud bucket (S3) | **Not used.** All files are on the server. |

### 4.2 Folders

| Folder | Contents | Files | Size |
|---|---|---|---|
| `product/{id}/` | Seller and buyer product, request and response images, in one subfolder per seller, buyer or order ID | ~8,340 | ~1.8 GB |
| `banner/` | App banners (images and videos) | ~37 | ~28 MB |
| `advertisement/` | Advertisement images and videos (MP4) | ~21 | ~36 MB |
| `scrap_type/` | Scrap type images | ~17 | ~2 MB |
| `profile/` | Seller, buyer and admin profile pictures | ~10 | ~4 MB |
| `customOrderImage/{id}/` | Custom order request images | ~9 | <1 MB |
| `seller_badge/`, `buyer_badge/`, `scrap_form/` | Badge and scrap form icons | few | <1 MB |
| (root) | Admin and sub-admin profile images | ~18 | small |
| **Total** | | **~8,450 files** | **~1.8 GB** |

*The counts are approximate and will be confirmed when the files are backed up.*

### 4.3 Existing Files by Type

| Type | Approx. count |
|---|---|
| Images (JPG/JPEG) | ~8,400 |
| Images (PNG/WEBP) | ~40 |
| Videos (MP4) | ~11 (banners and advertisements) |
| PDF / documents | ~1 |

The system does not store uploaded PDFs as part of its normal workflow. Purchase orders are sent as HTML emails.

### 4.4 File URLs, Paths & Record Associations

The **relative URL** of each file is stored in the database (for example `/storage/product/23/1663406834photo.jpg`). The API turns it into a full URL when it responds.

| Table.Column | Folder |
|---|---|
| `users.image`, `sellers.image`, `admins.image` | `profile/` or root |
| `seller_product_images.image`, `product_images.image` | `product/{seller_id}/` |
| `request_images.image` | `product/{seller_id or user_id}/` |
| `response_detail_images.image`, `order_seller_response_images.image` | `product/{id}/` |
| `order_images.image` | `product/{order_id}/` |
| `scrap_type_images.image`, `scrap_types.image` | `scrap_type/` |
| `banners.file` (`file_type` = image/video) | `banner/` |
| `advertisements.file` (`file_type` = image/video) | `advertisement/` |
| `seller_badges.logo`, `buyer_badges.logo` | `seller_badge/`, `buyer_badge/` |

### 4.5 File Naming Convention

`{unix_timestamp}{original_file_name}`. For example, `1663406834IMG_2041.jpg` is the upload time in seconds followed by the name of the file the user uploaded.

### 4.6 Upload / Download APIs

- **Upload:** files are sent as `multipart/form-data` inside the related API call. There is no separate upload endpoint.
  - App: `/signup`, `/seller/edit-profile`, `/user/edit-profile` (`image`); `/seller/add-product`, `/seller/custom-product`, `/seller/request-now`, `/user/request-now`, `/user/custom-order-request`, `/user/custom-add-request` (`images[]`).
  - Admin panel: product, banner, advertisement, scrap type, badge and profile forms.
- **Download:** a direct GET on the public file URL. There is no separate download API.

### 4.7 Access, Size Limits & Formats

| Item | Rule |
|---|---|
| Access permission | Files are **publicly readable** by URL, with no token needed. Uploading requires a logged-in user or admin. |
| Profile image | JPEG / JPG / PNG, max **2 MB** |
| Product / request / order images | JPEG / JPG / PNG, max **4 MB** each, multiple allowed |
| Banner / advertisement | PNG / JPG / JPEG / GIF / MP4 / FLV / 3GP, max **15 MB** |
| Scrap type / badge icons | JPEG / JPG / PNG / SVG |

### 4.8 Backup & Migration of Existing Files

- **Backup:** a compressed archive of `storage/app/public/` (~1.8 GB) is taken together with the database dump, plus a file list with checksums.
- **Migration plan:**
  1. Copy the full folder structure to the new storage (server disk or S3), keeping folder and file names as they are.
  2. If the base URL changes, the database paths stay valid because they are relative. If the files move to S3 or a CDN, update the image columns with one prefix replacement (`/storage/` → new base URL).
  3. Validate by comparing file counts and checksums, and by checking that every image path in the database points to an existing file.
  4. Keep the original files on the old server until sign-off. Rolling back only needs the original path.

---

## 5. Notifications

### 5.1 Overview

| Channel | Used | Provider | Recipients |
|---|---|---|---|
| Push notifications | Yes | Firebase Cloud Messaging (FCM) | Sellers and Buyers (mobile apps) |
| In-app notifications | Yes | Plasso database | Sellers and Buyers (Notification screen in the app) |
| Email | Yes | SMTP via GoDaddy mailbox on the `plasso.in` domain | Sellers, Buyers and the Plasso purchase team |
| SMS | Yes, OTP only | MSG91 | Sellers and Buyers |
| WhatsApp / other messaging | **No** | – | – |

### 5.2 Push Notifications

- **Provider:** Firebase Cloud Messaging (FCM).
- **Method:** the backend sends an HTTPS POST to FCM using the server key, and FCM delivers the message to the user's device.
- **Device token:** the app registers its FCM token with `POST /seller/device-token` or `POST /user/device-token` (also sent during signup). The token is stored in `sellers.device_token` or `users.device_token`.
- **Format:** title "Plasso Plastic" with the message text as the body, and the default sound.
- **Link to in-app notifications:** every push message to a single user is also saved as an in-app notification (section 5.3).

> **Important:** the backend uses the FCM **legacy HTTP API** (`fcm.googleapis.com/fcm/send`), which Google shut down in 2024. Push delivery must be moved to the **FCM HTTP v1 API** (service-account based) to work reliably. In-app notifications are not affected.

### 5.3 In-App Notifications

- Stored in the database and shown in the app's Notification screen:
  - `GET /seller/notification` reads from `seller_notifications`.
  - `GET /user/notification` reads from `buyer_notifications`.
- Fields: recipient ID, title, message, created date.
- Notifications sent by admins are also recorded in `admin_notifications` (title, message, target user type, date).

### 5.4 Email Notifications

| Email | Sent to | Trigger | Template |
|---|---|---|---|
| Welcome email ("Welcome to the world of Plasso !!!") | Seller or Buyer | Admin adds a seller or buyer from the admin panel | `welcome-mail` |
| Query response ("Admin Response") | Seller or Buyer | Admin replies to a Contact Us query | `response-mail` |
| Purchase Order – Seller (sale request) | Plasso purchase team (`purchase.plant@plasso.in`) | Admin generates a PO for a seller sale request | `admin/email_template/po_seller`, `seller-request-po` |
| Purchase Order – Buyer (purchase request) | Plasso purchase team (`purchase.plant@plasso.in`) | Admin generates a PO for a buyer purchase request | `admin/email_template/po-buyer`, `buyer-request-po` |

- Sender addresses: `sales@plasso.in` and `contact@plasso.in`.
- PO emails are HTML. They contain the order details, the payment schedule and the delivery schedule.

### 5.5 SMS

- **Provider:** MSG91 (OTP API v5).
- **Use:** one-time password (OTP) for mobile number verification at login and signup. The OTP is 4 digits.
- **Endpoints:** `POST /api/send-otp` sends the OTP, and `GET /api/verify-otp` verifies it.
- **Template:** the OTP SMS template configured in the MSG91 account.
- SMS is **not** used for order or status updates.

### 5.6 WhatsApp / Other Messaging

Not integrated. Chat between users and Plasso happens inside the app (`chat/send-message`, `chat/details`) and is stored in the `chat_sellers` and `chat_buyers` tables.

### 5.7 Notification Templates & Trigger Conditions

**Push and in-app notifications**

| # | Trigger | Recipient | Message |
|---|---|---|---|
| 1 | Seller adds a product (`/seller/add-product`, `/seller/custom-product`) | Seller | "Successfully product added." |
| 2 | Seller or Buyer responds to a request (`request-now`) | Seller / Buyer | "We have received your request. !!" |
| 3 | Buyer places an order request (`/user/order-request`) | Buyer | "Order request placed successfully !" |
| 4 | Buyer adds a custom requirement (`/user/custom-add-request`) | Buyer | "Request Added Successfully" |
| 5 | Seller or Buyer submits a profile edit (`edit-profile`) | Seller / Buyer | "Edit request submitted successfully !" |
| 6 | Admin approves a profile edit request | Seller / Buyer | "Profile updated successfully !" |
| 7 | Admin rejects a profile edit request | Seller / Buyer | "Edit Profile request rejected !" |
| 8 | Admin accepts an order or request | Seller / Buyer | "Order accepted successfully !" |
| 9 | Admin rejects an order or request | Seller / Buyer | "Order rejected !" |
| 10 | Admin starts a sample process | Seller / Buyer | "Initiate Sample success !" |
| 11 | Admin updates sample status | Seller / Buyer | "Sample Status Updated !" |
| 12 | Admin updates purchase order (PO) status | Seller / Buyer | "PO Status Updated !" |
| 13 | Admin finds a matching item for a buyer request (negotiation) | Buyer | "Requested Item Located Price: {price} Date: {date}" |
| 14 | Admin adds a product or updates inventory against a buyer's request | Buyer | Request-added message |
| 15 | Admin broadcast (Admin panel → Notification Management) | All Sellers or all Buyers | Custom title and message written by the admin |
| 16 | Scheduled reminder: account more than 15 days old with no PAN and GST number | Seller / Buyer | "Your trial period is over, please update your PAN No & GST No" (push only) |

**Email templates:** see section 5.4. They are Blade/HTML templates stored in `resources/views`.

### 5.8 Notification History / Logs

| Record | Where |
|---|---|
| Notifications per seller | `seller_notifications` table |
| Notifications per buyer | `buyer_notifications` table |
| Admin broadcasts | `admin_notifications` table |
| Emails | Not logged in the database. Sent mail is in the `sales@plasso.in` mailbox. |
| SMS / OTP | MSG91 dashboard (delivery reports) |
| Push delivery | Firebase console (FCM reports) |

### 5.9 Provider / Account Ownership

| Provider | Account owner | Login email | Notes |
|---|---|---|---|
| Firebase (FCM) | *To be confirmed* | *To be confirmed* | Firebase project for both apps |
| MSG91 | *To be confirmed* | *To be confirmed* | Includes sender ID and OTP template |
| Email (`plasso.in` mailboxes) | *To be confirmed* | *To be confirmed* | `sales@`, `contact@`, `purchase.plant@` |

---

## 6. Third-Party Integrations

### 6.1 List of External Services

| # | Service | Provider | Purpose | Integration method | Used by |
|---|---|---|---|---|---|
| 1 | Cloud hosting | Amazon Web Services (EC2, Mumbai) | Hosts the API, admin panel, database and uploaded files | Server (SSH) | Whole system |
| 2 | Push notifications | Google Firebase Cloud Messaging | Push messages to the mobile apps | REST API (HTTPS POST with server key) | Backend and mobile apps |
| 3 | SMS OTP | MSG91 | OTP for mobile login and signup | REST API v5 (auth key in header) | Backend |
| 4 | Email | GoDaddy SMTP – `smtpout.secureserver.net` | Welcome, query-response and purchase order emails | SMTP, SSL, port 465 | Backend |
| 5 | Maps | Google Maps JavaScript API | Shows product and inventory location on a map in the admin panel | JavaScript SDK (browser API key) | Admin panel |
| 6 | Analytics | Google Tag Manager / Analytics | Website analytics on the public Terms and Privacy pages | JavaScript tag | Public web pages |
| 7 | Front-end libraries | Bootstrap, jQuery, Font Awesome, Google Fonts (public CDNs) | Admin panel UI | CDN script and style links | Admin panel |

No payment gateway, WhatsApp, cloud file storage (S3) or webhook integrations are used.

### 6.2 Company Account & Billing Ownership

| Service | Account owner | Billing / subscription | Plan | Renewal |
|---|---|---|---|---|
| AWS | *To be confirmed* | *To be confirmed* | Pay-as-you-go | Monthly |
| Firebase | *To be confirmed* | *To be confirmed* | Free (Spark) / Blaze | – |
| MSG91 | *To be confirmed* | *To be confirmed* | Prepaid SMS credits | On top-up |
| GoDaddy (domain and email) | *To be confirmed* | *To be confirmed* | *To be confirmed* | *To be confirmed* |
| Google Maps (Google Cloud) | *To be confirmed* | *To be confirmed* | Pay-as-you-go | Monthly |

> All accounts should be registered to a **company-owned email address**, with billing in the company's name. Any account currently registered to an individual should be transferred to the company.

### 6.3 Development vs Production Configuration

- All settings are kept in the server's `.env` file (database, SMTP, FCM URL, app URL, environment), one per environment.
- **Production:** `APP_ENV=production`, live database and live provider accounts.
- **Development / staging:** a separate `.env` with a separate database. Recommended:
  - A separate Firebase project
  - MSG91 test mode or a test template
  - A test mailbox

**Planned improvement:** the MSG91 auth key, Firebase server key and Google Maps key are currently written in the source code. They will be moved into `.env` and **rotated** (new keys issued), so that each environment has its own keys and the old keys stop working.

### 6.4 Credential / Access Process

1. The client approves who needs access and at what level.
2. Each person gets **their own login** (AWS IAM user, Firebase member, MSG91 sub-user). Passwords are not shared between people.
3. Keys and passwords are shared only through a secure channel (password manager or encrypted file), never by email or chat.
4. Least privilege: read-only by default, and write or admin access only when required.
5. Access is removed when a person leaves the project, and keys are rotated after any suspected exposure.

### 6.5 Dependencies & Failure Handling

| Service | If it fails | Current behaviour | Recommended |
|---|---|---|---|
| AWS EC2 | Whole system is down | Single server, no automatic failover | Daily database and file backups, uptime monitoring, documented restore steps |
| MSG91 (OTP) | Users cannot log in or sign up | API error is returned to the app | Show "try again" in the app, add a resend timer, monitor SMS credit balance |
| Firebase (push) | Push not delivered | Error ignored, so the action still completes. **The in-app notification is still saved.** | Migrate to FCM HTTP v1 and log failed sends |
| SMTP email | Email not sent | May show an error to the admin when generating a PO | Queue emails with retry, and log failures |
| Google Maps | Map not shown in admin | Rest of the page works | No action needed |

Business transactions (orders, requests, payments) are saved in the database **before** notifications are sent. A notification failure does not cause any data loss.

---

## Appendix A – Data Dictionary

Every column below comes from the application's database migrations. PK = primary key, FK = foreign key.

### Users & Accounts

#### `users`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| company_name | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - | UNIQUE |  |
| business_type | TINYINT | YES | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| password | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=inactive,1=active,2=rejected |
| account_type | TINYINT(1) | NO | 1 |  | 1=new,0=existing |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| chat_id | VARCHAR(255) | YES | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| user_type | TINYINT | NO | - |  |  |
| credit_option | TINYINT(1) | NO | 0 |  | 0=inactive,1=active |
| pincode | BIGINT | YES | - |  |  |
| notification_status | TINYINT(1) | NO | 0 |  | 0=not-seen,1=seen |
| device_token | VARCHAR(255) | YES | - |  |  |
| email_verified_at | TIMESTAMP | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | TEXT | YES | - |  |  |
| remember_token | VARCHAR(100) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `sellers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| company_name | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - | UNIQUE |  |
| business_type | TINYINT | YES | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| password | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=inactive,1=active,2=rejected |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| chat_id | VARCHAR(255) | YES | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| pincode | BIGINT | YES | - |  |  |
| user_type | TINYINT | NO | - |  |  |
| account_type | TINYINT(1) | NO | 1 |  | 1=new,0=existing |
| credit_option | TINYINT(1) | NO | 0 |  | 0=inactive,1=active |
| notification_status | TINYINT(1) | NO | 0 |  | 0=not-seen,1=seen |
| device_token | VARCHAR(255) | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | TEXT | YES | - |  |  |
| email_verified_at | TIMESTAMP | YES | - |  |  |
| remember_token | VARCHAR(100) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `offline_users`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| company_name | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - | UNIQUE |  |
| business_type | TINYINT | YES | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| password | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=inactive,1=active,2=rejected |
| account_type | TINYINT(1) | NO | 1 |  | 1=new,0=existing |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| chat_id | VARCHAR(255) | YES | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| user_type | TINYINT | NO | - |  |  |
| credit_option | TINYINT(1) | NO | 0 |  | 0=inactive,1=active |
| pincode | BIGINT | YES | - |  |  |
| notification_status | TINYINT(1) | NO | 0 |  | 0=not-seen,1=seen |
| device_token | VARCHAR(255) | YES | - |  |  |
| email_verified_at | TIMESTAMP | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | TEXT | YES | - |  |  |
| remember_token | VARCHAR(100) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `offline_sellers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| company_name | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - | UNIQUE |  |
| business_type | TINYINT | YES | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| password | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=inactive,1=active,2=rejected |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| chat_id | VARCHAR(255) | YES | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| pincode | BIGINT | YES | - |  |  |
| user_type | TINYINT | NO | - |  |  |
| account_type | TINYINT(1) | NO | 1 |  | 1=new,0=existing |
| credit_option | TINYINT(1) | NO | 0 |  | 0=inactive,1=active |
| notification_status | TINYINT(1) | NO | 0 |  | 0=not-seen,1=seen |
| device_token | VARCHAR(255) | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | TEXT | YES | - |  |  |
| email_verified_at | TIMESTAMP | YES | - |  |  |
| remember_token | VARCHAR(100) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_edit_profiles`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| image | VARCHAR(255) | YES | - |  |  |
| name | VARCHAR(255) | YES | - |  |  |
| email | VARCHAR(255) | YES | - |  |  |
| company_name | VARCHAR(255) | YES | - |  |  |
| mobile_no | BIGINT | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| status | TINYINT | NO | 0 |  | 0=pending,1=approved,2=rejected |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| reason | MEDIUMTEXT | YES | - |  |  |
| action_taken_by | BIGINT UNSIGNED | YES | - | FK → admins.id | admin id |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_edit_profiles`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| image | VARCHAR(255) | YES | - |  |  |
| name | VARCHAR(255) | YES | - |  |  |
| email | VARCHAR(255) | YES | - |  |  |
| company_name | VARCHAR(255) | YES | - |  |  |
| mobile_no | BIGINT | YES | - |  |  |
| pan_no | VARCHAR(255) | YES | - |  |  |
| gst_no | VARCHAR(255) | YES | - |  |  |
| status | TINYINT | NO | 0 |  | 0=pending,1=approved,2=rejected |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| reason | MEDIUMTEXT | YES | - |  |  |
| action_taken_by | BIGINT UNSIGNED | YES | - | FK → admins.id | admin id |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_account_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,2=reject,3=add |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_account_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,2=reject,3=add |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `offline_buyer_account_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → offline_users.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,2=reject,3=add |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `offline_seller_account_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → offline_sellers.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,2=reject,3=add |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `password_resets`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| email | VARCHAR(255) | NO | - |  |  |
| token | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |

#### `credits`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| credit_amount | DECIMAL(8,1) | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Admin & Access Control

#### `admins`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - | UNIQUE |  |
| email_verified_at | TIMESTAMP | YES | - |  |  |
| password | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | YES | - |  |  |
| role_id | BIGINT UNSIGNED | NO | - | FK → admin_roles.id |  |
| image | VARCHAR(255) | YES | - |  |  |
| chat_id | VARCHAR(255) | YES | - |  |  |
| login_at | DATETIME | YES | - |  |  |
| status | TINYINT | NO | 1 |  | 0=inactive,1=active |
| remember_token | VARCHAR(100) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_roles`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| role_name | VARCHAR(255) | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  | 0=inactive,1=active |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `modules`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `accesses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| name | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `module_accesses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| admin_role_id | BIGINT UNSIGNED | NO | - | FK → admin_roles.id |  |
| module_id | BIGINT UNSIGNED | NO | - | FK → modules.id |  |
| access_id | BIGINT UNSIGNED | NO | - | FK → accesses.id |  |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_notifications`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| title | VARCHAR(255) | NO | - |  |  |
| message | VARCHAR(255) | NO | - |  |  |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_notices`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| notice | MEDIUMTEXT | NO | - |  |  |
| assigned_to | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| assigned_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| assigned_type | TINYINT(1) | NO | 0 |  | 0=particular,1=all |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Master Data

#### `scrap_types`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_type_name | VARCHAR(255) | NO | - |  |  |
| application | VARCHAR(255) | YES | - |  |  |
| description | LONGTEXT | NO | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 1 |  | 0=inactive,1=active |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_type_colors`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| color_name | VARCHAR(255) | NO | - |  |  |
| color_code | VARCHAR(255) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_type_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_type_id | BIGINT UNSIGNED | YES | - | FK → scrap_types.id |  |
| image | VARCHAR(255) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_forms`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_form_name | VARCHAR(255) | NO | - |  |  |
| application | VARCHAR(255) | YES | - |  |  |
| description | LONGTEXT | NO | - |  |  |
| image | VARCHAR(255) | YES | - |  |  |
| status | TINYINT(1) | NO | 1 |  | 0=inactive,1=active |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `quantity_units`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| unit_name | VARCHAR(255) | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `applications`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| application_name | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_rates`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - | FK → scrap_types.id |  |
| unit | BIGINT UNSIGNED | NO | - | FK → quantity_units.id |  |
| application | VARCHAR(255) | NO | - |  |  |
| plasso_rate | DECIMAL(9,2) | NO | - |  |  |
| international_rate | DECIMAL(9,2) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `plasso_states`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| state_id | BIGINT | NO | - |  |  |
| state_name | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `plasso_cities`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| plasso_state_id | BIGINT UNSIGNED | NO | - | FK → plasso_states.id |  |
| city_name | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `app_versions`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| app_version | VARCHAR(255) | NO | - |  |  |
| app_type | VARCHAR(255) | NO | - |  |  |
| force_update | TINYINT(1) | NO | 0 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Products & Inventory

#### `products`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| product_custom_id | VARCHAR(255) | YES | - |  |  |
| seller_id | BIGINT UNSIGNED | YES | - | FK → sellers.id |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - | FK → scrap_types.id |  |
| scrap_color | TEXT | NO | - |  |  |
| condition_of_scrap | TEXT | NO | - |  |  |
| supply_type | TEXT | NO | - |  |  |
| seller_product_id | BIGINT UNSIGNED | YES | - | FK → seller_products.id |  |
| application | VARCHAR(255) | YES | - |  |  |
| quantity | DECIMAL(6,1) | YES | - |  |  |
| quantity_unit_id | BIGINT UNSIGNED | NO | - | FK → quantity_units.id |  |
| available_quantity | DECIMAL(6,1) | YES | - |  |  |
| sold_quantity | DECIMAL(6,1) | YES | - |  |  |
| wash_type | TINYINT(1) | NO | - |  | 1=washed,0=unwashed |
| moisture | DECIMAL(5,2) | YES | - |  | moisture  % in case of wash |
| shortage | DECIMAL(5,2) | YES | - |  | shortage  % in case of unwash |
| price | DECIMAL(9,2) | NO | - |  |  |
| expected_price | DECIMAL(9,2) | YES | - |  |  |
| paid_amount | DECIMAL(9,2) | YES | - |  |  |
| remaining_amount | DECIMAL(9,2) | YES | - |  |  |
| per_unit_price | DECIMAL(9,2) | NO | - |  |  |
| additional_information | VARCHAR(255) | YES | - |  |  |
| status | TINYINT | NO | 0 |  | 0=inactive,1=active,2=rejected |
| product_status | TINYINT | NO | 1 |  |  |
| sale_status | TINYINT(1) | NO | 0 |  |  |
| product_type | TINYINT | NO | 1 |  | 1=seller,2=admin |
| payment_status | TINYINT | NO | 0 |  | 0=not paid,1=paid,2=partial paid |
| validity | DATETIME | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| dispatched_on | DATETIME | YES | - |  |  |
| completed_on | DATETIME | YES | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| added_by | BIGINT UNSIGNED | YES | - | FK → admins.id | when admin add product |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - |  |  |

#### `product_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| product_id | BIGINT UNSIGNED | NO | - | FK → products.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_products`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - | FK → scrap_types.id |  |
| scrap_color | TEXT | NO | - |  |  |
| condition_of_scrap | TEXT | NO | - |  |  |
| supply_type | TEXT | NO | - |  |  |
| application | VARCHAR(255) | YES | - |  |  |
| quantity | DECIMAL(6,1) | YES | - |  |  |
| quantity_unit_id | BIGINT UNSIGNED | NO | - | FK → quantity_units.id |  |
| edited_quantity | DECIMAL(6,1) | YES | - |  |  |
| wash_type | TINYINT(1) | NO | - |  | 1=washed,0=unwashed |
| moisture | DECIMAL(5,2) | YES | - |  | moisture  % in case of wash |
| shortage | DECIMAL(5,2) | YES | - |  | shortage  % in case of unwash |
| price | DECIMAL(9,2) | NO | - |  |  |
| expected_price | DECIMAL(9,2) | YES | - |  |  |
| paid_amount | DECIMAL(9,2) | YES | - |  |  |
| remaining_amount | DECIMAL(9,2) | YES | - |  |  |
| additional_information | VARCHAR(255) | YES | - |  |  |
| status | TINYINT | NO | 0 |  | 0=inactive,1=active,2=rejected |
| product_status | TINYINT | NO | 1 |  |  |
| payment_status | TINYINT | NO | 0 |  | 0=not paid,1=paid,2=partial paid |
| validity | DATETIME | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| picked_on | DATETIME | YES | - |  |  |
| completed_on | DATETIME | YES | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - |  |  |
| in_processing | DATETIME | YES | - |  | under plasso |
| delivery_completed | DATETIME | YES | - |  |  |

#### `seller_product_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `product_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| product_id | BIGINT UNSIGNED | NO | - | FK → products.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,3=add,4=validity |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_product_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| action_type | TINYINT | NO | - |  | 0=initiate sample,1=sample status,2=negotiation status, 3=create po,4=po status,5=pick up status,6=payment status,7=view |
| reason | VARCHAR(255) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `inventory_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=accept,3=add,4=edit,5=validity |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `product_buyer_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| product_id | BIGINT UNSIGNED | NO | - |  |  |
| user_id | BIGINT UNSIGNED | NO | - |  |  |
| seller_type | TINYINT | NO | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| address | TEXT | NO | - |  |  |
| quantity | INT | NO | - |  |  |
| price | DECIMAL(10,2) | NO | - |  |  |
| response_status | INT | NO | 0 |  | 0->request recieved, 1->request accepted, 2->request in process, 3->request under plasso, 4->delivery in process, 5->delivery initiated, 6->delivery completed, 7->request completed |
| negotiated_price | DECIMAL(10,2) | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| request_in_process | DATETIME | YES | - |  |  |
| in_processing | DATETIME | YES | - |  | under plasso |
| delivery_in_process | DATETIME | YES | - |  |  |
| delivery_initiated | DATETIME | YES | - |  |  |
| delivery_completed | DATETIME | YES | - |  |  |
| request_completed | DATETIME | YES | - |  |  |
| is_seller_assigned | TINYINT(1) | NO | 0 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Requests, Orders & Responses

#### `requests`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| product_code | VARCHAR(255) | YES | - |  | when admin add product |
| user_id | BIGINT UNSIGNED | YES | - |  | user_id,seller_id,admin_id |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer,3=admin |
| request_type | TINYINT | NO | - |  | 1=request,2=response |
| requested_to | TINYINT | YES | - |  | 1=seller,2=buyer |
| request_id | BIGINT UNSIGNED | YES | - |  | when someone response on request |
| quantity | DECIMAL(6,1) | NO | - |  |  |
| remaining_quantity | DECIMAL(6,1) | YES | - |  |  |
| quantity_unit_id | BIGINT UNSIGNED | NO | - |  |  |
| credit_option | TINYINT(1) | NO | 0 |  | 0=not selected,1=selected |
| price | DECIMAL(9,2) | YES | - |  |  |
| plasso_price | DECIMAL(9,2) | YES | - |  |  |
| expected_price | DECIMAL(9,2) | YES | - |  |  |
| final_price_seller | DECIMAL(9,2) | YES | - |  |  |
| final_price_buyer | DECIMAL(9,2) | YES | - |  |  |
| paid_amount | DECIMAL(9,2) | YES | - |  |  |
| remaining_amount | DECIMAL(9,2) | YES | - |  |  |
| status | TINYINT | NO | 0 |  |  |
| post_status | TINYINT(1) | NO | 0 |  | 0=not show on market place,1=show on market place |
| request_status | TINYINT | NO | 1 |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| in_process | DATETIME | YES | - |  |  |
| under_plasso | DATETIME | YES | - |  |  |
| delivery_initiated | DATETIME | YES | - |  |  |
| completed_on | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | VARCHAR(255) | YES | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| is_sold | TINYINT(1) | NO | 0 |  |  |
| product_type | TINYINT(1) | NO | 1 |  | 0=market place ,1=custom request |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| payment_status | TINYINT | NO | 0 |  | 0=not paid,1=paid,2=partial paid |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| validity | DATETIME | YES | - |  |  |

#### `request_details`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| scrap_color | TEXT | NO | - |  |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - |  |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - |  |  |
| supply_type | TEXT | NO | - |  |  |
| wash_type | TINYINT(1) | YES | - |  | 0=unwashed,1=washed |
| moisture | DECIMAL(5,2) | YES | - |  | moisture % in case of wash |
| shortage | DECIMAL(5,2) | YES | - |  | shortage % in case of unwash |
| application | LONGTEXT | YES | - |  |  |
| additional_information | VARCHAR(255) | YES | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| pincode | BIGINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `request_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `request_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| action_type | TINYINT | NO | - |  | 1=validity change,2=accept,3=initiate sample,4=sample status,5=negotiation,6=create po,7=po status,8=pickup status,9=payment status |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| is_accepted | TINYINT(1) | NO | 1 |  | 1=accepted,0=rejected |

#### `selected_users`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| user_id | BIGINT UNSIGNED | NO | - |  |  |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `response_details`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| scrap_color | TEXT | NO | - |  |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - |  |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - |  |  |
| supply_type | TEXT | NO | - |  |  |
| wash_type | TINYINT(1) | YES | - |  | 0=unwashed,1=washed |
| moisture | DECIMAL(5,2) | YES | - |  | moisture % in case of wash |
| shortage | DECIMAL(5,2) | YES | - |  | shortage % in case of unwash |
| application | LONGTEXT | YES | - |  |  |
| additional_information | VARCHAR(255) | YES | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| pincode | BIGINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `response_detail_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| response_detail_id | BIGINT UNSIGNED | NO | - | FK → response_details.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `response_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| action_type | TINYINT | NO | - |  | 1=accept,2=initiate sample,3=sample status,4=negotiation,5=create po,6=po status,7=pickup status,8=payment status |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| is_accepted | TINYINT(1) | NO | 1 |  | 1=accepted,0=rejected |

#### `orders`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id | user_id=buyer_id |
| product_id | BIGINT UNSIGNED | YES | - | FK → products.id |  |
| quantity | DECIMAL(6,1) | NO | - |  |  |
| quantity_unit_id | BIGINT UNSIGNED | NO | - | FK → quantity_units.id |  |
| credit_option | TINYINT(1) | NO | 0 |  | 0=not selected,1=selected |
| price | DECIMAL(9,2) | YES | - |  |  |
| expected_price | DECIMAL(9,2) | YES | - |  |  |
| paid_amount | DECIMAL(9,2) | YES | - |  |  |
| remaining_amount | DECIMAL(9,2) | YES | - |  |  |
| status | TINYINT | NO | 0 |  |  |
| order_status | TINYINT | NO | 1 |  |  |
| order_type | TINYINT | NO | - |  | product=1,custom=2 |
| scrap_type_id | BIGINT UNSIGNED | YES | - | FK → scrap_types.id |  |
| scrap_color | TEXT | NO | - |  |  |
| condition_of_scrap | TEXT | NO | - |  |  |
| supply_type | TEXT | NO | - |  |  |
| wash_type | TINYINT(1) | YES | - |  | 0=unwashed,1=washed |
| moisture | DECIMAL(5,2) | YES | - |  | moisture  % in case of wash |
| shortage | DECIMAL(5,2) | YES | - |  | shortage  % in case of unwash |
| application | VARCHAR(255) | YES | - |  |  |
| additional_information | VARCHAR(255) | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| dispatched_on | DATETIME | YES | - |  |  |
| completed_on | DATETIME | YES | - |  |  |
| rejected_at | DATETIME | YES | - |  |  |
| rejection_reason | VARCHAR(255) | YES | - |  |  |
| payment_status | TINYINT | NO | 0 |  | 0=not paid,1=paid,2=partial paid |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| state | VARCHAR(255) | YES | - |  |  |
| city | VARCHAR(255) | YES | - |  |  |
| address | VARCHAR(255) | YES | - |  |  |
| pincode | BIGINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - |  |  |

#### `order_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `order_seller_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_id | BIGINT UNSIGNED | NO | - |  |  |
| seller_id | BIGINT UNSIGNED | NO | - |  |  |
| seller_type | TINYINT | NO | - |  |  |
| latitude | DECIMAL(10,7) | NO | - |  |  |
| longitude | DECIMAL(10,8) | NO | - |  |  |
| address | TEXT | NO | - |  |  |
| quantity | INT | NO | - |  |  |
| price | DECIMAL(10,2) | NO | - |  |  |
| response_status | INT | NO | 0 |  | 0->request recieved, 1->request accepted, 2->request in process, 3->request under plasso, 4->delivery in process, 5->delivery initiated, 6->delivery completed, 7->request completed |
| negotiated_price | DECIMAL(10,2) | YES | - |  |  |
| accepted_at | DATETIME | YES | - |  |  |
| request_in_process | DATETIME | YES | - |  |  |
| in_processing | DATETIME | YES | - |  | under plasso |
| delivery_in_process | DATETIME | YES | - |  |  |
| delivery_initiated | DATETIME | YES | - |  |  |
| delivery_completed | DATETIME | YES | - |  |  |
| request_completed | DATETIME | YES | - |  |  |
| is_seller_assigned | TINYINT(1) | NO | 0 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `order_seller_response_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_seller_response_id | BIGINT UNSIGNED | NO | - | FK → order_seller_responses.id |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 1=accept,2=reject |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `order_seller_response_images`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_seller_response_id | BIGINT UNSIGNED | NO | - | FK → order_seller_responses.id |  |
| image | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_request_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 1=validity change,2=accept,3=pick,4=complete,5=reject |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |
| is_accepted | TINYINT | YES | - |  | 0=reject,1=accept |

#### `buyer_request_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 1=add price,2=accept,3=dispatch,4=complete,5=reject |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `request_picking_statuses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_seller_response_id | BIGINT UNSIGNED | NO | - | FK → order_seller_responses.id |  |
| date | DATETIME | NO | - |  |  |
| time | DATETIME | NO | - |  |  |
| order_picked_by_details | TEXT | NO | - |  |  |
| location_of_scrap | VARCHAR(255) | NO | - |  |  |
| latitude_of_scrap | DECIMAL(10,7) | NO | - |  |  |
| longitude_of_scrap | DECIMAL(10,8) | NO | - |  |  |
| location_of_delivery | VARCHAR(255) | NO | - |  |  |
| latitude_of_delivery | DECIMAL(10,7) | NO | - |  |  |
| longitude_of_delivery | DECIMAL(10,8) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| vechicle_type | VARCHAR(255) | NO | - |  |  |
| vechicle_number | VARCHAR(255) | NO | - |  |  |
| driver_name | VARCHAR(255) | NO | - |  |  |
| driver_mobile_no | BIGINT | NO | - |  |  |
| reason | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_buyer_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| response | MEDIUMTEXT | NO | - |  |  |
| responed_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_seller_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| response | MEDIUMTEXT | NO | - |  |  |
| responed_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_payment_negotiations`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_seller_response_id | BIGINT UNSIGNED | NO | - | FK → order_seller_responses.id |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_delivery_terms`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_seller_response_id | BIGINT UNSIGNED | NO | - | FK → order_seller_responses.id |  |
| delivery_step | VARCHAR(255) | NO | - |  |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Payments, Pickup, Delivery & Purchase Orders

#### `seller_admin_payments`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| negotiated_price | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_admin_payment_statuses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| date | DATETIME | NO | - |  |  |
| time | VARCHAR(255) | NO | - |  |  |
| order_picked_by_details | TEXT | NO | - |  |  |
| due_date | DATETIME | YES | - |  |  |
| due_amount | DECIMAL(10,2) | YES | - |  |  |
| payment_date | DATETIME | YES | - |  |  |
| payment_mode | TEXT | YES | - |  |  |
| paid_amount | DECIMAL(10,2) | YES | - |  |  |
| bank_name | TEXT | YES | - |  |  |
| reference_number | VARCHAR(255) | YES | - |  |  |
| remarks | TEXT | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_admin_pickups`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| date | DATETIME | NO | - |  |  |
| time | VARCHAR(255) | NO | - |  |  |
| order_picked_by_details | TEXT | NO | - |  |  |
| location_of_scrap | VARCHAR(255) | NO | - |  |  |
| latitude_of_scrap | DECIMAL(10,7) | NO | - |  |  |
| longitude_of_scrap | DECIMAL(10,8) | NO | - |  |  |
| location_of_delivery | VARCHAR(255) | NO | - |  |  |
| latitude_of_delivery | DECIMAL(10,7) | NO | - |  |  |
| longitude_of_delivery | DECIMAL(10,8) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| vechicle_type | VARCHAR(255) | NO | - |  |  |
| vechicle_number | VARCHAR(255) | NO | - |  |  |
| driver_name | VARCHAR(255) | NO | - |  |  |
| driver_mobile_no | BIGINT | NO | - |  |  |
| reason | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_admin_deliveries`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| delivery_step | VARCHAR(255) | NO | - |  |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_admin_pos`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| po_date | DATETIME | NO | - |  |  |
| po_number | VARCHAR(255) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| is_accepted | TINYINT(1) | NO | 1 |  | 1=accepted,0=rejected |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_buyer_payments`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| negotiated_price | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_admin_payment_statuses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| date | DATETIME | NO | - |  |  |
| time | VARCHAR(255) | NO | - |  |  |
| order_picked_by_details | TEXT | NO | - |  |  |
| due_date | DATETIME | NO | - |  |  |
| due_amount | DECIMAL(10,2) | NO | - |  |  |
| payment_date | DATETIME | YES | - |  |  |
| payment_mode | TEXT | YES | - |  |  |
| paid_amount | DECIMAL(10,2) | YES | - |  |  |
| bank_name | TEXT | YES | - |  |  |
| reference_number | TEXT | YES | - |  |  |
| remarks | TEXT | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_buyer_deliveries`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| delivery_step | VARCHAR(255) | NO | - |  |  |
| scheduled_date | DATETIME | NO | - |  |  |
| scheduled_amount | DECIMAL(10,2) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| remarks | TEXT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_buyer_pos`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| po_date | DATETIME | NO | - |  |  |
| po_number | VARCHAR(255) | NO | - |  |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| is_accepted | TINYINT(1) | NO | 1 |  | 1=accepted,0=rejected |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_dispatch_steps`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| step | TINYINT | NO | - |  | 1=vehicle reaching at warehouse status,2=vehilcle loading status,3=vehicle left status,4=vehicle reaching status,5=vehicle unloading status |
| type | TINYINT | NO | - |  | 1=plasso,2=other |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_dispatch_details`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| buyer_dispatch_step_id | BIGINT UNSIGNED | NO | - | FK → buyer_dispatch_steps.id |  |
| step | TINYINT | NO | - |  | 1=vehicle reaching at warehouse status,2=vehilcle loading status,3=vehicle left status,4=vehicle reaching status,5=vehicle unloading status |
| vehicle_type | VARCHAR(255) | YES | - |  |  |
| vehicle_no | VARCHAR(255) | YES | - |  |  |
| driver_name | VARCHAR(255) | YES | - |  |  |
| driver_mobile_no | VARCHAR(255) | YES | - |  |  |
| vehicle_location | TEXT | YES | - |  |  |
| date | DATETIME | YES | - |  |  |
| time | VARCHAR(255) | YES | - |  |  |
| exp_complete_date | DATETIME | YES | - |  | Expected and Complete Date |
| exp_complete_time | VARCHAR(255) | YES | - |  | Expected and Complete Time |
| reason | TEXT | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `view_buyer_delivery_steps`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| step | TINYINT | NO | - |  | 1=vehicle reaching at warehouse status,2=vehilcle loading status,3=vehicle left status,4=vehicle reaching status,5=vehicle unloading status |
| type | TINYINT | NO | - |  | 1=plasso,2=other |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `view_buyer_delivery_details`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| view_buyer_delivery_step_id | BIGINT UNSIGNED | NO | - | FK → view_buyer_delivery_steps.id |  |
| step | TINYINT | NO | - |  | 1=vehicle reaching at warehouse status,2=vehilcle loading status,3=vehicle left status,4=vehicle reaching status,5=vehicle unloading status |
| vehicle_type | VARCHAR(255) | YES | - |  |  |
| vehicle_no | VARCHAR(255) | YES | - |  |  |
| driver_name | VARCHAR(255) | YES | - |  |  |
| driver_mobile_no | VARCHAR(255) | YES | - |  |  |
| vehicle_location | TEXT | YES | - |  |  |
| date | DATETIME | YES | - |  |  |
| time | VARCHAR(255) | YES | - |  |  |
| exp_complete_date | DATETIME | YES | - |  | Expected and Complete Date |
| exp_complete_time | TIME | YES | - |  | Expected and Complete Time |
| reason | TEXT | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `view_buyer_payments`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| admin_id | BIGINT UNSIGNED | NO | - |  | action taken by |
| date | DATETIME | NO | - |  |  |
| time | VARCHAR(255) | NO | - |  |  |
| order_picked_by_details | TEXT | NO | - |  |  |
| due_date | DATETIME | YES | - |  |  |
| due_amount | DECIMAL(10,2) | YES | - |  |  |
| payment_date | DATETIME | YES | - |  |  |
| payment_mode | TEXT | YES | - |  |  |
| paid_amount | DECIMAL(10,2) | YES | - |  |  |
| bank_name | TEXT | YES | - |  |  |
| reference_number | VARCHAR(255) | YES | - |  |  |
| remarks | TEXT | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_payment_histories`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| payment_date | DATE | NO | - |  |  |
| sold_by | VARCHAR(255) | NO | - |  |  |
| receiver_bank_name | VARCHAR(255) | YES | - |  |  |
| receiver_account_holder_name | VARCHAR(255) | YES | - |  |  |
| receiver_account_number | VARCHAR(255) | YES | - |  |  |
| receiver_bank_ifsc | VARCHAR(255) | YES | - |  |  |
| payer_bank_name | VARCHAR(255) | YES | - |  |  |
| payer_account_holder_name | VARCHAR(255) | YES | - |  |  |
| payer_account_number | VARCHAR(255) | YES | - |  |  |
| payer_bank_ifsc | VARCHAR(255) | YES | - |  |  |
| billing_address | VARCHAR(255) | YES | - |  |  |
| shipping_address | VARCHAR(255) | YES | - |  |  |
| amount | DECIMAL(9,2) | NO | - |  |  |
| payment_method | VARCHAR(255) | NO | - |  |  |
| transaction_id | TEXT | YES | - |  |  |
| accepted_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_payment_histories`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| paid_to | VARCHAR(255) | NO | - |  |  |
| receiver_bank_name | VARCHAR(255) | YES | - |  |  |
| receiver_account_holder_name | VARCHAR(255) | YES | - |  |  |
| receiver_account_number | VARCHAR(255) | YES | - |  |  |
| receiver_bank_ifsc | VARCHAR(255) | YES | - |  |  |
| payer_bank_name | VARCHAR(255) | YES | - |  |  |
| payer_account_holder_name | VARCHAR(255) | YES | - |  |  |
| payer_account_number | VARCHAR(255) | YES | - |  |  |
| payer_bank_ifsc | VARCHAR(255) | YES | - |  |  |
| payment_date | DATE | NO | - |  |  |
| amount | DECIMAL(9,2) | NO | - |  |  |
| payment_method | VARCHAR(255) | NO | - |  |  |
| transaction_id | TEXT | YES | - |  |  |
| accepted_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `profits`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| profit_amount | DECIMAL(8,1) | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Chat, Ratings & Notifications

#### `chat_sellers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| room_id | BIGINT | YES | - |  |  |
| sender_id | BIGINT UNSIGNED | YES | - |  |  |
| receiver_id | BIGINT UNSIGNED | YES | - |  |  |
| seller_id | BIGINT UNSIGNED | YES | - | FK → sellers.id |  |
| admin_id | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| message | TEXT | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=not seen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `chat_buyers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| room_id | BIGINT | YES | - |  |  |
| sender_id | BIGINT UNSIGNED | YES | - |  |  |
| receiver_id | BIGINT UNSIGNED | YES | - |  |  |
| user_id | BIGINT UNSIGNED | YES | - | FK → users.id |  |
| admin_id | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| message | TEXT | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=not seen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_chats`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| room_id | BIGINT | YES | - |  |  |
| sender_id | BIGINT UNSIGNED | YES | - |  |  |
| receiver_id | BIGINT UNSIGNED | YES | - |  |  |
| seller_id | BIGINT UNSIGNED | YES | - | FK → sellers.id |  |
| admin_id | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| message | TEXT | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=not seen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_chats`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| room_id | BIGINT | YES | - |  |  |
| sender_id | BIGINT UNSIGNED | YES | - |  |  |
| receiver_id | BIGINT UNSIGNED | YES | - |  |  |
| user_id | BIGINT UNSIGNED | YES | - | FK → users.id |  |
| admin_id | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| message | TEXT | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=not seen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `rating_and_review_sellers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| transaction | DECIMAL(2,1) | YES | - |  |  |
| quality_of_order | DECIMAL(2,1) | YES | - |  |  |
| delivery | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `rating_and_review_buyers`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| transaction | DECIMAL(2,1) | YES | - |  |  |
| quality_of_order | DECIMAL(2,1) | YES | - |  |  |
| delivery | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_rating_and_reviews`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| seller_product_id | BIGINT UNSIGNED | NO | - | FK → seller_products.id |  |
| transaction | DECIMAL(2,1) | YES | - |  |  |
| quality_of_order | DECIMAL(2,1) | YES | - |  |  |
| delivery | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_rating_and_reviews`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| order_id | BIGINT UNSIGNED | NO | - | FK → orders.id |  |
| transaction | DECIMAL(2,1) | YES | - |  |  |
| quality_of_order | DECIMAL(2,1) | YES | - |  |  |
| delivery | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_seller_ratings`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| good_price | DECIMAL(2,1) | YES | - |  |  |
| payment | DECIMAL(2,1) | YES | - |  |  |
| attitude | DECIMAL(2,1) | YES | - |  |  |
| professionalism | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| rated_by | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `admin_buyer_ratings`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| request_id | BIGINT UNSIGNED | NO | - | FK → requests.id |  |
| good_price | DECIMAL(2,1) | YES | - |  |  |
| payment | DECIMAL(2,1) | YES | - |  |  |
| attitude | DECIMAL(2,1) | YES | - |  |  |
| professionalism | DECIMAL(2,1) | YES | - |  |  |
| others | DECIMAL(2,1) | YES | - |  |  |
| review | VARCHAR(255) | YES | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| rated_by | BIGINT UNSIGNED | YES | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_notifications`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| title | VARCHAR(255) | YES | - |  |  |
| message | VARCHAR(255) | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=unseen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_notifications`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| title | VARCHAR(255) | YES | - |  |  |
| message | VARCHAR(255) | NO | - |  |  |
| status | TINYINT(1) | NO | 0 |  | 0=not seen,1=seen |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_badges`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| badge_name | VARCHAR(255) | NO | - |  |  |
| description | VARCHAR(255) | NO | - |  |  |
| logo | VARCHAR(255) | NO | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| added_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_badges`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| badge_name | VARCHAR(255) | NO | - |  |  |
| description | VARCHAR(255) | NO | - |  |  |
| logo | VARCHAR(255) | NO | - |  |  |
| rating | DECIMAL(2,1) | NO | - |  |  |
| added_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_alloted_badges`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_badge_id | BIGINT UNSIGNED | NO | - | FK → seller_badges.id |  |
| seller_id | BIGINT UNSIGNED | NO | - | FK → sellers.id |  |
| alloted_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_alloted_badges`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| buyer_badge_id | BIGINT UNSIGNED | NO | - | FK → buyer_badges.id |  |
| user_id | BIGINT UNSIGNED | NO | - | FK → users.id |  |
| alloted_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Content & Support

#### `cms`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer |
| content | LONGTEXT | NO | - |  |  |
| type | TINYINT | NO | - |  | 1=about-us,2=privacy,3=terms & condition |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `faqs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| question | TEXT | NO | - |  |  |
| answer | LONGTEXT | NO | - |  |  |
| user_type | TINYINT | NO | - |  | seller=1,buyer=2 |
| status | TINYINT(1) | NO | 1 |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `banners`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| title | VARCHAR(255) | NO | - |  |  |
| description | VARCHAR(255) | NO | - |  |  |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer |
| badge_type | TINYINT | YES | - |  |  |
| file | VARCHAR(255) | NO | - |  | image/video |
| file_type | TINYINT | YES | - |  | 1=image,2=video |
| start_date | DATE | NO | - |  |  |
| end_date | DATE | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  | 0=inactive,1=active |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `banner_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| banner_id | BIGINT UNSIGNED | NO | - | FK → banners.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id | action taken by |
| action_type | TINYINT | NO | - |  | 0=disable,1=enable,3=add |
| reason | VARCHAR(255) | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `advertisements`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| title | VARCHAR(255) | NO | - |  |  |
| description | VARCHAR(255) | NO | - |  |  |
| user_type | TINYINT | NO | - |  | 1=seller,2=buyer |
| file | VARCHAR(255) | NO | - |  | image/video |
| file_type | TINYINT | YES | - |  | 1=image,2=video |
| start_date | DATE | NO | - |  |  |
| end_date | DATE | NO | - |  |  |
| status | TINYINT(1) | NO | 1 |  | 0=inactive,1=active |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `help_supports`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| mobile_no | BIGINT | NO | - |  |  |
| email | VARCHAR(255) | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_queries`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| user_id | BIGINT UNSIGNED | YES | - | FK → users.id |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - |  |  |
| query | LONGTEXT | NO | - |  |  |
| response | LONGTEXT | YES | - |  |  |
| responed_by | BIGINT UNSIGNED | YES | - | FK → admins.id | admin/subadmin id |
| call_opted | TINYINT(1) | NO | 0 |  | 0=no,1=yes |
| call_opted_time | DATETIME | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_queries`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_id | BIGINT UNSIGNED | YES | - | FK → sellers.id |  |
| name | VARCHAR(255) | NO | - |  |  |
| email | VARCHAR(255) | NO | - |  |  |
| mobile_no | BIGINT | NO | - |  |  |
| query | LONGTEXT | NO | - |  |  |
| response | LONGTEXT | YES | - |  |  |
| responed_by | BIGINT UNSIGNED | YES | - | FK → admins.id | admin/subadmin id |
| call_opted | TINYINT(1) | NO | 0 |  | 0=no,1=yes |
| call_opted_time | DATETIME | YES | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `buyer_query_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| buyer_query_id | BIGINT UNSIGNED | NO | - | FK → buyer_queries.id |  |
| response | MEDIUMTEXT | NO | - |  |  |
| responed_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `seller_query_responses`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| seller_query_id | BIGINT UNSIGNED | NO | - | FK → seller_queries.id |  |
| response | MEDIUMTEXT | NO | - |  |  |
| responed_by | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### Audit Logs (Master Data)

#### `scrap_type_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_type_id | BIGINT UNSIGNED | NO | - | FK → scrap_types.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| old_scrap_type_name | VARCHAR(255) | NO | - |  |  |
| old_description | VARCHAR(255) | NO | - |  |  |
| old_image | VARCHAR(255) | YES | - |  |  |
| action_type | TINYINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `application_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| application_id | BIGINT UNSIGNED | NO | - | FK → applications.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| old_application_name | VARCHAR(255) | NO | - |  |  |
| action_type | TINYINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `quantity_unit_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| quantity_unit_id | BIGINT UNSIGNED | NO | - | FK → quantity_units.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| old_unit_name | VARCHAR(255) | NO | - |  |  |
| action_type | TINYINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_rate_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_rate_id | BIGINT UNSIGNED | NO | - | FK → scrap_rates.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| old_unit_id | BIGINT UNSIGNED | NO | - |  |  |
| old_scrap_type_id | BIGINT UNSIGNED | NO | - | FK → scrap_types.id |  |
| old_application | VARCHAR(255) | YES | - |  |  |
| old_plasso_rate | DECIMAL(9,2) | NO | - |  |  |
| old_international_rate | DECIMAL(9,2) | NO | - |  |  |
| action_type | TINYINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

#### `scrap_form_logs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| scrap_form_id | BIGINT UNSIGNED | NO | - | FK → scrap_forms.id |  |
| admin_id | BIGINT UNSIGNED | NO | - | FK → admins.id |  |
| old_scrap_form_name | VARCHAR(255) | NO | - |  |  |
| old_description | VARCHAR(255) | NO | - |  |  |
| old_image | VARCHAR(255) | YES | - |  |  |
| action_type | TINYINT | NO | - |  |  |
| created_at | TIMESTAMP | YES | - |  |  |
| updated_at | TIMESTAMP | YES | - |  |  |

### System

#### `failed_jobs`

| Column | Type | Null | Default | Key | Description / Values |
|---|---|---|---|---|---|
| id | BIGINT UNSIGNED (auto-increment) | NO | - | PK |  |
| connection | TEXT | NO | - |  |  |
| queue | TEXT | NO | - |  |  |
| payload | LONGTEXT | NO | - |  |  |
| exception | LONGTEXT | NO | - |  |  |
| failed_at | TIMESTAMP | NO | - |  |  |