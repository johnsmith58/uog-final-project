<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Services\Admin\StoreAttachmentService;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class AdminRepository extends BaseWebRepository implements AdminRepositoryInterface
{
    use Search;

    protected $search = [
        'staff_id',
        'name',
        'email',
        'roles.name',
    ];

    protected $filterByActive = ['is_active'];

    public function model(): string
    {
        return User::class;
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

        return $model;
    }

    public function updateLoginUser(Model $model, array $data): Model
    {
        $model->name = $data['name'];

        $model->save();

        return $model;
    }
}
