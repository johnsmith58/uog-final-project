<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;

trait SessionFlashTrait
{
    public function createFlash()
    {
        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => class_basename($this->model)]));
    }

    public function updateFlash()
    {
        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => class_basename($this->model)]));
    }

    public function destroyFlash()
    {
        Session::flash('alert-success', __('dashboard.destroy_success', ['attribute' => class_basename($this->model)]));
    }

    public function activateFlash()
    {
        Session::flash('alert-success', __('dashboard.activate_success', ['attribute' => class_basename($this->model)]));
    }

    public function unactivateFlash()
    {
        Session::flash('alert-success', __('dashboard.unactivate_success', ['attribute' => class_basename($this->model)]));
    }
}
