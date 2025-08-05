<?php

// namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Notifications\Notifiable;
// use Spatie\Permission\Models\Permission;

// use Spatie\Permission\Traits\HasRoles;

// class User extends Authenticatable
// {
//     use HasFactory, Notifiable, HasRoles;

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var array
//      */
//     protected $fillable = [
//         'name',
//         'email',
//         'password',
//         'role',
//         'status',
//     ];
//     /**
//      * The attributes that should be hidden for arrays.
//      *
//      * @var array
//      */
//     protected $hidden = [
//         'password',
//         'remember_token',
//     ];

//     /**
//      * The attributes that should be cast to native types.
//      *
//      * @var array
//      */
//     protected $casts = [
//         'email_verified_at' => 'datetime',
//     ];


//     public function plant()
//     {
//         return $this->belongsTo('App\Models\Plant');
//     }




//     //Permissions for all users




//     public static function AdminPermissions()
//     {
//         return [
//             //all masters
//             // 'view-dashboard',
//             // 'view-master',
//             // 'view-inward',
//             // 'view-dispatch',
//             // 'view-plan',
//             // 'view-scrap',
//             'plant-create',
//             'plant-edit',
//             'plant-update',
//             'plant-store',
//             'plant-index',
//             'plant-destroy',
//             'line-create',
//             'line-edit',
//             'line-update',
//             'line-store',
//             'line-index',
//             'line-destroy',
//             'clientType-create',
//             'clientType-edit',
//             'clientType-update',
//             'clientType-store',
//             'clientType-index',
//             'clientType-destroy',
//             'client-create',
//             'client-edit',
//             'client-update',
//             'client-store',
//             'client-index',
//             'client-destroy',
//             'manufacturerType-create',
//             'manufacturerType-edit',
//             'manufacturerType-update',
//             'manufacturerType-store',
//             'manufacturerType-index',
//             'manufacturerType-destroy',
//             'logistics-create',
//             'logistics-edit',
//             'logistics-update',
//             'logistics-store',
//             'logistics-index',
//             'logistics-destroy',
//             'inward-create',
//             'inward-edit',
//             'inward-update',
//             'inward-store',
//             'inward-index',
//             'inward-destroy',
//             'plan-create',
//             'plan-edit',
//             'plan-store',
//             'plan-index',
//             'plan-destroy',
//             'dispatch-create',
//             'dispatch-edit',
//             'dispatch-store',
//             'dispatch-index',
//             'dispatch-destroy',
//             //inward
//             'add-inward',
//             'show-inward',
//             'edit-inward',
//             'update-inward',
//             'delete-inward',
//             //plam
//             'add-plan',
//             'show-plan',
//             'edit-plan',
//             'update-plan',
//             'delete-plan'
//         ];
//     }

//     public function initializePermissions()
//     {
//         $permissions = self::Inwprod();

//         foreach ($permissions as $permission) {
//             Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
//         }

//         return response()->json(['message' => 'Permissions initialized successfully.']);
//     }

//     public static function Inwprod()
//     {
//         return [
//             'add-inward',
//             'show-inward',
//             'edit-inward',
//             'update-inward',
//             'delete-inward',
//             'add-plan',
//             'show-plan',
//             'edit-plan',
//             'update-plan',
//             'delete-plan'
//         ];
//     }

// }




namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relationship with Plant model (if used)
     */
    public function plant()
    {
        return $this->belongsTo('App\Models\Plant');
    }
}
