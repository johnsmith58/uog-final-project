<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Services\Admin\StoreAttachmentService;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class AdminRepository extends BaseWebRepository implements AdminRepositoryInterface
{
    use Search;

    protected $search = [
        'staff_id',
        'name',
        'email',
        'roles.name',
        'assignedProperties.name',
    ];

    protected $filterByActive = ['is_active'];

    public function model(): string
    {
        return User::class;
    }

    public function queryByRequest(Request $request): Builder
    {
        $query = parent::queryByRequest($request);

        if ($request->filled('property_id')) {
            if ($request->routeIs('admin.admins.*') || $request->query('source_route') === 'admin.admins') {
                $query->whereHas('assignedProperties', fn (Builder $propertyQuery) => $propertyQuery->whereKey($request->property_id));
            } else {
                $query->where('assigned_property_id', $request->property_id);
            }
        }

        return $query;
    }

    public function store(array $data): Model
    {
        if (isset($data['profile_img_src'])) {
            $storeAttachmentService = new StoreAttachmentService;
            $profileImage = $storeAttachmentService->storeFile($data['profile_img_src'], 'profiles-imgs');
            $data['profile_img_src'] = $profileImage;
        }

        $roleCanLogin = Role::query()
            ->whereKey($data['role_id'])
            ->whereIn('name', Role::loginRoles())
            ->exists();

        if (! isset($data['is_active']) || ! $roleCanLogin) {
            $data['is_active'] = 0;
        } else {
            $data['is_active'] = 1;
        }

        $newStaffID = $this->model->generateNextId();
        $this->model->fill([...$data, 'staff_id' => $newStaffID])->save();

        $this->model->assignRole($data['role_id']);
        $this->model->assignedProperties()->sync($data['property_ids'] ?? []);

        return $this->model;
    }

    public function update(Model $model, array $data): Model
    {
        $storeAttachmentService = new StoreAttachmentService;

        $roleCanLogin = Role::query()
            ->whereKey($data['role_id'])
            ->whereIn('name', Role::loginRoles())
            ->exists();

        if (! isset($data['is_active']) || ! $roleCanLogin) {
            $data['is_active'] = 0;
        } else {
            $data['is_active'] = 1;
        }

        if (! isset($data['profile_img_src']) && isset($data['profile_img_src_current']) && $data['profile_img_src_current'] == '1') {
            $data['profile_img_src'] = null;
        } elseif (isset($data['profile_img_src']) && $data['profile_img_src'] instanceof UploadedFile) {
            $data['profile_img_src'] = $storeAttachmentService->storeFile($data['profile_img_src'], 'profiles-imgs');
        } elseif (! isset($data['profile_img_src']) && isset($data['profile_img_src_current'])) {
            $data['profile_img_src'] = $data['profile_img_src_current'];
        }

        unset($data['profile_img_src_current'], $data['avatar_remove']);

        if (! $roleCanLogin) {
            $data['username'] = null;
            $data['password'] = null;
        }

        $model->update($data);

        $model->syncRoles($data['role_id']);
        $model->assignedProperties()->sync($data['property_ids'] ?? []);

        return $model;
    }

    public function updateLoginUser(Model $model, array $data): Model
    {
        $storeAttachmentService = new StoreAttachmentService;

        if (($data['avatar_remove'] ?? false) === true || ($data['avatar_remove'] ?? null) === '1') {
            $data['profile_img_src'] = null;
        } elseif (isset($data['profile_img_src']) && $data['profile_img_src'] instanceof UploadedFile) {
            $data['profile_img_src'] = $storeAttachmentService->storeFile($data['profile_img_src'], 'profiles-imgs');
        } elseif (! isset($data['profile_img_src']) && isset($data['profile_img_src_current'])) {
            $data['profile_img_src'] = $data['profile_img_src_current'];
        }

        unset($data['profile_img_src_current'], $data['avatar_remove']);

        $model->fill($data)->save();

        return $model;
    }
}
