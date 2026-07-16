<?php

namespace App\Http\Services\Admin;

use App\Http\Interfaces\Repositories\Admin\UserRepositoryInterface;
use App\Http\Interfaces\Services\Admin\UserServiceInterface;
use App\Http\Interfaces\Services\Plato\PlatoServiceInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService implements UserServiceInterface
{
    protected $repository, $storeAttachmentService, $platoService;

    public function __construct(UserRepositoryInterface $repository, StoreAttachmentService $storeAttachmentService, PlatoServiceInterface $platoService)
    {
        $this->repository = $repository;
        $this->storeAttachmentService = $storeAttachmentService;
        $this->platoService = $platoService;
    }

    public function store(array $data): Model
    {
        try {
            $data['password'] = Hash::make($data['password']);
            $data['dob'] = Carbon::parse($data['dob'])->format('Y-m-d H:i:s');

            if (isset($data['profile_img_src'])) {
                $data['profile_img_src'] = $this->storeAttachmentService->storeImage($data['profile_img_src'], 'profiles-imgs/');
            }

            $platoServiceResponse = $this->platoService->createPatient($data);

            if (!isset($platoServiceResponse['_id'])) {
                throw new Exception("Missing plato response id!");
            }

            $data["plato_id"] = $platoServiceResponse["_id"];
            $data["email_verified_at"] = Carbon::now();

            return $this->repository->store($data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function update(Model $model, array $data): Model
    {
        try {
            $data = $this->isUpdateEmailAndPhoneNumber($model, $data);

            if (!empty($data['avatar_remove'])) {
                $data['profile_img_src'] = null;
            } elseif (isset($data['profile_img_src']) && $data['profile_img_src'] instanceof UploadedFile) {
                $data['profile_img_src'] = $this->storeAttachmentService->storeImage($data['profile_img_src'], 'profiles-imgs/');
            } elseif (!isset($data['profile_img_src']) && isset($data['profile_img_src_current'])) {
                $data['profile_img_src'] = $data['profile_img_src_current'];
            }

            unset($data['profile_img_src_current'], $data['avatar_remove']);

            // $this->platoService->updatePatient($model->plato_id, $data);

            return $this->repository->update($model, $data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    protected function isUpdateEmailAndPhoneNumber(Model $model, array $data): array
    {
        $isEmailUpdate = $model->email != $data['email'];
        if ($isEmailUpdate) {
            $data['email_verified_at'] = null;
        }

        $isPhoneNumberUpdate = $model->phone_number != $data['phone_number'];
        if ($isPhoneNumberUpdate) {
            $data['phone_number_verified_at'] = null;
        }
        return $data;
    }

    public function destroy(Model $model): bool
    {
        try {
            return $this->repository->destroy($model);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
