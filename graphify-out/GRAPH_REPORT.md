# Graph Report - ilaanju  (2026-11-28)

## Corpus Check
- Corpus is ~45,163 words - fits in a single context window. You may not need a graph.

## Summary
- 1078 nodes · 1963 edges · 152 communities (35 shown, 117 thin omitted)
- Extraction: 95% EXTRACTED · 5% INFERRED · 0% AMBIGUOUS · INFERRED: 102 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Store Settings & Blackout Dates
- Admin Analytics & Reporting
- Admin Dashboard UI Scripts
- PHP Composer Dependencies
- User Roles & Seeding
- Driver Fleet & Dispatch
- Frontend Vite Tooling
- Order Mail Notifications
- Order Lifecycle & Purge Jobs
- Auth Verification & Reset
- Menu & Category Management
- Order Action FormRequests
- Order Workflow & Tracker
- Order Models & Test Fixtures
- Module 14
- Module 15
- Customer Cart Management
- Admin Blade Partials
- Customer Portal JS
- Session Authentication
- Role Access Middleware
- Shared Account Profile
- Cart Persistence & Status Enums
- Module 23
- Module 24
- Module 25
- Module 26
- Module 27
- Module 28
- Module 29
- Module 30
- Module 31
- Module 32
- Module 33
- Module 34
- Module 35
- Module 36
- Module 37
- Module 38
- Module 39
- Module 40
- Module 41
- Module 42
- Module 43
- Module 44
- Module 46
- Module 47
- Module 48
- Module 49
- Module 50
- Module 51
- Module 52
- Module 55
- Module 56
- Module 57
- Module 58
- Module 59
- Module 60
- Module 63
- Module 64
- Module 65
- Module 66
- Module 67
- Module 68
- Module 69
- Module 70

## God Nodes (most connected - your core abstractions)
1. `Order` - 85 edges
2. `User` - 44 edges
3. `Controller` - 41 edges
4. `Driver` - 24 edges
5. `TestCase` - 24 edges
6. `MenuItem` - 23 edges
7. `OrderWorkflowService` - 23 edges
8. `OrderStatus` - 22 edges
9. `UserRole` - 16 edges
10. `CartItem` - 15 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --references--> `User`  [EXTRACTED]
  app/Http/Controllers/Auth/NewPasswordController.php → app/Models/User.php
- `{closure#2}()` --references--> `Order`  [EXTRACTED]
  app/Services/OrderWorkflowService.php → app/Models/Order.php
- `{closure#8}()` --references--> `Order`  [EXTRACTED]
  app/Services/OrderWorkflowService.php → app/Models/Order.php
- `{closure#9}()` --references--> `Order`  [EXTRACTED]
  app/Services/OrderWorkflowService.php → app/Models/Order.php
- `AdminDashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminDashboardController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (152 total, 117 thin omitted)

### Community 0 - "Store Settings & Blackout Dates"
Cohesion: 0.06
Nodes (8): SettingsController, BlackoutDate, Cart, DeliveryArea, OrderItem, Payment, Setting, SettingsService

### Community 1 - "Admin Analytics & Reporting"
Cohesion: 0.07
Nodes (21): OrderType, Regular, Reservation, AdminDashboardController, AdminAnalyticsService, {closure#1}(), {closure#13}(), {closure#14}() (+13 more)

### Community 2 - "Admin Dashboard UI Scripts"
Cohesion: 0.06
Nodes (25): addManualOrderItemToList(), applyMenuFilters(), calculateManualGrandTotalSum(), closeDriverModal(), closeOrderDetailsModal(), createOrderItemRow(), createSvgIcon(), filterMenu() (+17 more)

### Community 3 - "PHP Composer Dependencies"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 4 - "User Roles & Seeding"
Cohesion: 0.06
Nodes (10): UserRole, Admin, Customer, Driver, User, {closure#1}(), UserFactory, AdminSeeder (+2 more)

### Community 5 - "Driver Fleet & Dispatch"
Cohesion: 0.09
Nodes (9): DriverController, DriverDashboardController, StoreDriverRequest, ToggleDriverStatusRequest, UpdateDriverRequest, Driver, DriverPortalService, {closure#1}() (+1 more)

### Community 6 - "Frontend Vite Tooling"
Cohesion: 0.09
Nodes (27): devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.2, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, postcss@^8.4.31, tailwindcss@^3.1.0 (+19 more)

### Community 7 - "Order Mail Notifications"
Cohesion: 0.14
Nodes (7): CustomerOrderCompleted, CustomerOrderRefunded, CustomerOrderRejected, CustomerOrderRejectedFull, DeliveryCompletionNotificationAlert, NewOrderNotificationAlert, OrderCancellationNotificationAlert

### Community 8 - "Order Lifecycle & Purge Jobs"
Cohesion: 0.07
Nodes (15): PurgeOldCateringImages, ResetDriverDailyDeliveries, OrderStatus, Cancelled, Completed, Delivery, New, Preparing (+7 more)

### Community 9 - "Auth Verification & Reset"
Cohesion: 0.09
Nodes (8): ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, PasswordController, PasswordResetLinkController, RegisteredUserController, VerifyEmailController, Controller

### Community 10 - "Menu & Category Management"
Cohesion: 0.12
Nodes (6): MenuController, StoreCategoryRequest, StoreMenuItemRequest, UpdateMenuItemRequest, MenuItem, MenuService

### Community 11 - "Order Action FormRequests"
Cohesion: 0.11
Nodes (5): AssignDriverRequest, ProcessRefundRequest, RejectOrderRequest, StoreManualOrderRequest, CompleteDeliveryRequest

### Community 12 - "Order Workflow & Tracker"
Cohesion: 0.14
Nodes (4): TrackerController, Order, {closure#1}(), OrderWorkflowService

### Community 13 - "Order Models & Test Fixtures"
Cohesion: 0.13
Nodes (8): DeliveryType, Delivery, Pickup, DriverStatus, Available, Inactive, OnDelivery, Category

### Community 14 - "Module 14"
Cohesion: 0.16
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}() (+6 more)

### Community 15 - "Module 15"
Cohesion: 0.16
Nodes (4): {closure#1}(), NewPasswordController, AppLayout, GuestLayout

### Community 16 - "Customer Cart Management"
Cohesion: 0.22
Nodes (3): CartController, CartItem, CartService

### Community 17 - "Admin Blade Partials"
Cohesion: 0.12
Nodes (16): admin.modals.assign-driver, admin.modals.driver-edit, admin.modals.manual-order, admin.modals.media-lightboxes, admin.modals.menu-modals, admin.modals.order-details, admin.modals.settings-modals, admin.partials.bottom-nav (+8 more)

### Community 18 - "Customer Portal JS"
Cohesion: 0.16
Nodes (8): applyCustomerMenuFilters(), checkDateCapacity(), filterCustomerMenu(), getPortalConfig(), handleOrderTypeChange(), renderNotice(), searchCustomerMenu(), updateDeliveryFee()

### Community 20 - "Role Access Middleware"
Cohesion: 0.36
Nodes (4): AdminMiddleware, CustomerMiddleware, DriverMiddleware, EnsureUserHasRole

### Community 21 - "Shared Account Profile"
Cohesion: 0.19
Nodes (4): AccountProfileController, UpdateProfileIdentityRequest, UpdateProfilePasswordRequest, ProfileService

### Community 22 - "Cart Persistence & Status Enums"
Cohesion: 0.15
Nodes (4): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 23 - "Module 23"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 24 - "Module 24"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 25 - "Module 25"
Cohesion: 0.21
Nodes (3): PlaceOrderController, PlaceOrderRequest, CheckoutService

### Community 27 - "Module 27"
Cohesion: 0.22
Nodes (6): {closure#2}(), {closure#4}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}()

### Community 28 - "Module 28"
Cohesion: 0.18
Nodes (10): customer.modals.cart, customer.modals.menu-detail, customer.modals.receipt-lightbox, customer.partials.bottom-nav, customer.partials.cart-bar, customer.partials.header, customer.sections.checkout, customer.sections.menu (+2 more)

### Community 32 - "Module 32"
Cohesion: 0.27
Nodes (3): PasswordUpdateTest, ExampleTest, TestCase

### Community 33 - "Module 33"
Cohesion: 0.22
Nodes (8): OrderPaymentStatus, FraudDenied, Paid, Pending, Refunded, RefundPending, Rejected, Verified

### Community 37 - "Module 37"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 42 - "Module 42"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 43 - "Module 43"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "Module 44"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 46 - "Module 46"
Cohesion: 0.53
Nodes (4): initAll(), initFlashAutoDismiss(), initFormLoadingGuards(), initModalEscapeClose()

### Community 67 - "Module 67"
Cohesion: 0.50
Nodes (3): driver.partials.header, driver.sections.jobs, driver.sections.profile

## Knowledge Gaps
- **59 isolated node(s):** `Pickup`, `Delivery`, `Available`, `OnDelivery`, `Inactive` (+54 more)
  These have ≤1 connection - possible missing edges. (Counts symbols only; 430 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **117 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Order` connect `Order Workflow & Tracker` to `Store Settings & Blackout Dates`, `Admin Analytics & Reporting`, `User Roles & Seeding`, `Driver Fleet & Dispatch`, `Order Mail Notifications`, `Order Lifecycle & Purge Jobs`, `Order Action FormRequests`, `Order Models & Test Fixtures`, `Module 48`, `Module 25`, `Module 26`, `Module 27`, `Module 29`?**
  _High betweenness centrality (0.142) - this node is a cross-community bridge._
- **What connects `Pickup`, `Delivery`, `Available` to the rest of the system?**
  _59 weakly-connected nodes found - possible missing edges._
- **Should `Store Settings & Blackout Dates` be split into smaller, more focused modules?**
  _Cohesion score 0.05819209039548023 - nodes in this community are weakly interconnected._
- **Why does `User` connect `User Roles & Seeding` to `Store Settings & Blackout Dates`, `Admin Analytics & Reporting`, `Module 32`, `Module 35`, `Driver Fleet & Dispatch`, `Module 38`, `Module 39`, `Module 40`, `Auth Verification & Reset`, `Order Workflow & Tracker`, `Order Models & Test Fixtures`, `Module 15`, `Module 48`, `Module 49`, `Shared Account Profile`, `Module 27`, `Module 30`, `Module 31`?**
  _High betweenness centrality (0.084) - this node is a cross-community bridge._
- **Should `Admin Analytics & Reporting` be split into smaller, more focused modules?**
  _Cohesion score 0.0746606334841629 - nodes in this community are weakly interconnected._
- **Why does `MenuItem` connect `Menu & Category Management` to `Store Settings & Blackout Dates`, `Admin Analytics & Reporting`, `Order Models & Test Fixtures`, `Module 47`, `Customer Cart Management`, `Cart Persistence & Status Enums`?**
  _High betweenness centrality (0.039) - this node is a cross-community bridge._
- **Should `Admin Dashboard UI Scripts` be split into smaller, more focused modules?**
  _Cohesion score 0.05803921568627451 - nodes in this community are weakly interconnected._