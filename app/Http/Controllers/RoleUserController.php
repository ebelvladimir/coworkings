<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\Coworking;
use App\Models\Partner;
use App\Models\Role;
use App\Models\User;
use App\Notifications\RoleAdded;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class RoleUserController extends Controller
{
    /**
     * Возвращает пользователей, которые имеют хоть какие-то права для заданного объекта
     * @param Request $request
     * @return ResponseFactory|Application|Response
     */
    public function getUsersWithRoles(Request $request): Application|Response|ResponseFactory
    {
        $request->validate([
            'partnerId' => 'exists:partners,id',
            'coworkingId' => 'exists:coworkings,id'
        ]);

        $partner = $request->has('partnerId') ? Partner::find($request->input('partnerId')) : null;
        $coworking = $request->has('coworkingId') ? Coworking::find($request->input('coworkingId')) : null;

        if(!$coworking && !$partner){
            if ($request->user()->cannot('viewAny', Partner::class)) {
                abort(403);
            }
            return \response(User::whereHas('roles', function (Builder $query){
                $query->where('key', 'admin')->whereNull('partner_id')->whereNull('coworking_id');
            })->with(['roles' => function (\Illuminate\Contracts\Database\Eloquent\Builder $query) {
                $query->where('key', 'admin')->whereNull('partner_id')->whereNull('coworking_id');
            }])->get());
        }elseif (!$coworking && $partner){
            if ($request->user()->cannot('update', $partner)) {
                abort(403);
            }
            return \response(User::whereHas('roles', function (Builder $query) use ($partner){
                $query->where('key', 'admin')->where('partner_id', $partner->id)->whereNull('coworking_id');
            })->with(['roles' => function (\Illuminate\Contracts\Database\Eloquent\Builder $query) use ($partner) {
                $query->where('key', 'admin')->where('partner_id', $partner->id)->whereNull('coworking_id');
            }])->get());
        }elseif ($coworking){
            if ($request->user()->cannot('update', $coworking)) {
                abort(403);
            }
            return \response(User::whereHas('roles', function (Builder $query) use ($partner, $coworking){
                $query->where('key', 'admin')->where('coworking_id', $coworking->id);
            })->with(['roles' => function (\Illuminate\Contracts\Database\Eloquent\Builder $query) use ($coworking) {
                $query->where('key', 'admin')->where('coworking_id', $coworking->id);
            }])->get());
        }

        return response();
    }

    /**
     * Возвращает пользователя по email
     * @param Request $request
     * @return User
     */
    public function getUserByEmail(Request $request): User
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        return User::where('email', $request->input('email'))->first();
    }

    /**
     * Добавляет роль для пользователя
     * @param Request $request
     * @return void
     */
    public function addRoleToUser(Request $request): void
    {
        $request->validate([
            'userId' => 'required|exists:users,id',
            'roleKey' => 'required|exists:roles,key',
            'partnerId' => 'exists:partners,id',
            'coworkingId' => 'exists:coworkings,id'
        ]);

        /** @var User $user */
        $user = User::find($request->input('userId'));
        $role_key = $request->input('roleKey');
        $role = Role::where('key', $role_key)->first();
        $partner_id = $request->input('partnerId');
        $coworking_id = $request->input('coworkingId');
        if($coworking_id){
            $partner_id = Coworking::find($coworking_id)->partner_id;
        }

        if(!$partner_id && !$coworking_id){
            if ($request->user()->cannot('viewAny', Partner::class)) {
                abort(403);
            }
        }elseif (!$coworking_id){
            if ($request->user()->cannot('update', Partner::find($partner_id))) {
                abort(403);
            }
        }else{
            if ($request->user()->cannot('update', Coworking::find($partner_id))) {
                abort(403);
            }
        }


        $params = [];
        if(
            $user->roles()
            ->where('key', $role_key)
            ->when($partner_id, function (Builder $query, $partner_id) use (&$params){
                $params['partner_id'] = $partner_id;
                $query->where('partner_id', $partner_id);
            })
            ->when($coworking_id, function (Builder $query, $coworking_id) use (&$params){
                $params['coworking_id'] = $coworking_id;
                $query->where('coworking_id', $coworking_id);
            })->doesntExist()
        ){
            $user->roles()->attach($role->id, $params);
            $user->notify(new RoleAdded($role, $params));
        }
    }

    /**
     * Удаляет роль пользователя
     * @param Request $request
     * @return void
     */
    public function detachRoleForUser(Request $request): void
    {
        $request->validate([
            'userId' => 'required|exists:users,id',
            'roleKey' => 'required|exists:roles,key',
            'partnerId' => 'exists:partners,id',
            'coworkingId' => 'exists:coworkings,id'
        ]);

        /** @var User $user */
        $user = User::find($request->input('userId'));
        $role_key = $request->input('roleKey');
        $partner_id = $request->input('partnerId');
        $coworking_id = $request->input('coworkingId');
        if($coworking_id){
            $partner_id = Coworking::find($coworking_id)->partner_id;
        }

        if(!$partner_id && !$coworking_id){
            if ($request->user()->cannot('viewAny', Partner::class)) {
                abort(403);
            }
        }elseif (!$coworking_id){
            if ($request->user()->cannot('update', Partner::find($partner_id))) {
                abort(403);
            }
        }else{
            if ($request->user()->cannot('update', Coworking::find($partner_id))) {
                abort(403);
            }
        }

        if(
            $user->roles()
                ->where('key', $role_key)
                ->when($partner_id, function (Builder $query, $partner_id){
                    $query->where('partner_id', $partner_id);
                })
                ->when($coworking_id, function (Builder $query, $coworking_id){
                    $query->where('coworking_id', $coworking_id);
                })->doesntExist()
        ){
            abort(404, 'Роли с указанными параметрами не существует');
        }


        $role = Role::where('key', $role_key)->first();

        DB::table('role_user')
        ->where('user_id', $user->id)
            ->where('role_id', $role->id)
            ->when($partner_id, function ($query) use ($partner_id) {
                $query->where('partner_id', $partner_id);
            })
            ->when($coworking_id, function ($query) use ($coworking_id) {
                $query->where('coworking_id', $coworking_id);
            })
            ->delete();
    }

}
