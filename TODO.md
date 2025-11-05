# TODO: Implement Role-Based Access Control

- [x] Fix RoleMiddleware.php: Correct Auth import and add missing closing brace
- [x] Update bootstrap/app.php: Add 'role' => RoleMiddleware::class to middleware aliases
- [x] Update routes/web.php: Add routes for /dashboard/admin and /dashboard/karyawan
- [x] Update DashboardController.php: Add admin() and karyawan() methods
- [x] Create resources/views/dashboard/admin.blade.php
- [x] Create resources/views/dashboard/karyawan.blade.php
- [ ] Test the new routes
