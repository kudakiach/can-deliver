<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'dashboard.view',

            // Users
            'users.view',
            'users.view_details',
            'users.create',
            'users.update',
            'users.delete',
            'users.suspend',
            'users.activate',
            'users.verify',
            'users.change_role',

            // Categories
            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',
            'categories.restore',
            'categories.manage_attributes',

            // Products
            'products.view',
            'products.view_own',
            'products.view_details',
            'products.create',
            'products.update',
            'products.update_own',
            'products.delete',
            'products.delete_own',
            'products.publish',
            'products.unpublish',
            'products.approve',
            'products.reject',
            'products.feature',
            'products.mark_sold',
            'products.archive',
            'products.report',

            // Product images
            'product_images.view',
            'product_images.upload',
            'product_images.update',
            'product_images.delete',
            'product_images.reorder',
            'product_images.set_primary',

            // Attributes
            'attributes.view',
            'attributes.create',
            'attributes.update',
            'attributes.delete',
            'attributes.manage_options',
            'attributes.manage_validation',
            'attributes.manage_filters',

            // Messaging
            'messages.view',
            'messages.view_own',
            'messages.send',
            'messages.delete_own',
            'messages.report',
            'messages.moderate',

            // Reviews
            'reviews.view',
            'reviews.create',
            'reviews.update_own',
            'reviews.delete_own',
            'reviews.delete',
            'reviews.moderate',

            // Reports and moderation
            'reports.view',
            'reports.create',
            'reports.assign',
            'reports.resolve',
            'reports.dismiss',
            'moderation.view',
            'moderation.approve',
            'moderation.reject',
            'moderation.manage',

            // Promotions
            'promotions.view',
            'promotions.create',
            'promotions.update',
            'promotions.delete',
            'promotions.purchase',
            'promotions.manage',
            'promotions.approve',
            'promotions.cancel',

            // Payments
            'payments.view',
            'payments.view_own',
            'payments.create',
            'payments.verify',
            'payments.refund',

            // Orders (if checkout is enabled)
            'orders.view',
            'orders.view_own',
            'orders.create',
            'orders.update',
            'orders.cancel',
            'orders.cancel_own',
            'orders.process',
            'orders.complete',

            // Support
            'support.view',
            'support.create',
            'support.assign',
            'support.reply',
            'support.close',
            'support.reopen',

            // Analytics
            'analytics.view',
            'analytics.users',
            'analytics.products',
            'analytics.sales',
            'analytics.revenue',
            'analytics.payments',
            'analytics.export',

            // Locations
            'locations.view',
            'locations.create',
            'locations.update',
            'locations.delete',

            // Notifications
            'notifications.view',
            'notifications.send',
            'notifications.send_bulk',
            'notifications.manage_templates',

            // Settings and administration
            'settings.view',
            'settings.update',
            'settings.manage_roles',
            'settings.manage_permissions',
            'settings.manage_integrations',
            'settings.manage_payment_methods',
            'settings.view_audit_logs',
        ];

        // Create or update permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Retrieve all permissions
        $allPermissions = Permission::where('guard_name', 'web')
            ->get();

        // Create roles
        $superAdmin = Role::firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $moderator = Role::firstOrCreate([
            'name' => 'moderator',
            'guard_name' => 'web',
        ]);

        $seller = Role::firstOrCreate([
            'name' => 'seller',
            'guard_name' => 'web',
        ]);

        $customer = Role::firstOrCreate([
    'name' => 'customer',
    'guard_name' => 'web',
]);

        $support = Role::firstOrCreate([
            'name' => 'support-agent',
            'guard_name' => 'web',
        ]);

        // Super Admin: all permissions
        $superAdmin->syncPermissions($allPermissions);

        // Admin
        $admin->syncPermissions(
            $allPermissions->reject(fn ($permission) =>
                in_array($permission->name, [
                    'settings.manage_roles',
                    'settings.manage_permissions',
                ])
            )
        );

        // Moderator
        $moderator->syncPermissions([
            'dashboard.view',

            'products.view',
            'products.approve',
            'products.reject',
            'products.unpublish',
            'products.report',

            'product_images.view',

            'categories.view',
            'attributes.view',

            'users.view',
            'users.view_details',

            'reports.view',
            'reports.assign',
            'reports.resolve',
            'reports.dismiss',

            'moderation.view',
            'moderation.approve',
            'moderation.reject',
            'moderation.manage',

            'messages.view',
            'messages.moderate',

            'reviews.view',
            'reviews.moderate',

            'promotions.view',
            'promotions.approve',

            'analytics.view',
            'analytics.products',
        ]);

        // Seller
        $seller->syncPermissions([
            'dashboard.view',

            'products.view',
            'products.view_own',
            'products.create',
            'products.update_own',
            'products.delete_own',
            'products.publish',
            'products.mark_sold',
            'products.archive',

            'product_images.view',
            'product_images.upload',
            'product_images.update',
            'product_images.delete',
            'product_images.reorder',
            'product_images.set_primary',

            'categories.view',
            'attributes.view',

            'messages.view_own',
            'messages.send',
            'messages.delete_own',
            'messages.report',

            'reviews.view',
            'reviews.create',
            'reviews.update_own',
            'reviews.delete_own',

            'reports.create',

            'promotions.view',
            'promotions.purchase',

            'payments.view_own',
            'payments.create',

            'orders.view_own',
            'orders.cancel_own',

            'analytics.view',
            'analytics.products',
        ]);

        // Buyer
        $customer->syncPermissions([
            'dashboard.view',

            'products.view',
            'categories.view',
            'attributes.view',
            'product_images.view',

            'messages.view_own',
            'messages.send',
            'messages.report',

            'reviews.view',
            'reviews.create',
            'reviews.update_own',
            'reviews.delete_own',

            'reports.create',

            'promotions.view',
            'promotions.purchase',

            'payments.view_own',
            'payments.create',

            'orders.view_own',
            'orders.create',
            'orders.cancel_own',
        ]);

        // Support Agent
        $support->syncPermissions([
            'dashboard.view',

            'users.view',
            'users.view_details',

            'products.view',
            'products.view_details',

            'categories.view',

            'orders.view',
            'orders.view_own',

            'payments.view',
            'payments.view_own',

            'messages.view',
            'messages.view_own',

            'reports.view',
            'reports.assign',
            'reports.resolve',

            'support.view',
            'support.create',
            'support.assign',
            'support.reply',
            'support.close',
            'support.reopen',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
