<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Enums\ModelStatusEnum;
use App\Enums\BookingStatusEnum;
use App\Enums\ServiceStatusEnum;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Jobs\FCM\BookingNotificationJob;
use App\Http\Services\Plato\PlatoService;
use App\Jobs\FCM\BookingFollowUpNotification;
use App\Jobs\FCM\BookingPrescriptionNotification;
use App\Jobs\FCM\BookingReminderNotificationJob;
use Exception;

class CommonController extends Controller
{
    public function switchActive(string $modelName, string $modelId, string $colName)
    {
        $modelClass = 'App\\Models\\' . $modelName;
        $modelClass = new $modelClass;

        $model = $modelClass->find($modelId);

        $response = [
            'status' => true
        ];

        //is_active, model_status
        if ($colName == 'model_status') {
            // $model_status = $model->model_status != ModelStatusEnum::Publish ? ($model->model_status == ModelStatusEnum::UnPublish ? ModelStatusEnum::Publish : ModelStatusEnum::UnPublish) : ModelStatusEnum::UnPublish;
            $model_status = match ($model->model_status) {
                ModelStatusEnum::Publish => ModelStatusEnum::UnPublish,
                ModelStatusEnum::UnPublish => ModelStatusEnum::Publish,
                // ModelStatusEnum::Pending => ModelStatusEnum::Publish,
            };

            $model->update(['model_status' => $model_status]);
            $response['model_status'] = $model->model_status->value;
        } else if ($colName == 'status') {
            $status = match ($model->status) {
                ServiceStatusEnum::ACTIVE => ServiceStatusEnum::INACTIVE,
                ServiceStatusEnum::INACTIVE => ServiceStatusEnum::ACTIVE,
            };

            $model->update(['status' => $status]);
            $response['active_status'] = $model->status->value;
        } else if ($colName == 'is_active') {
            $model->update(['is_active' => !$model->is_active]);
            $response['is_active'] = $model->is_active;
        } else {
            return response()->json([
                'status' => false
            ]);
        }
        return response()->json($response);
    }

    public function getIds(string $modelName)
    {
        $modelClass = 'App\\Models\\' . $modelName;
        $model = new $modelClass;

        $ids = $model->select('id')->get();

        return response()->json([
            'status' => true,
            'data' => $ids
        ]);
    }

    public function bulkActions(Request $request)
    {
        $modelName = $request->model_name;

        $modelClass = 'App\\Models\\' . $modelName;
        $model = new $modelClass;

        $ids = $request->id;

        //check relation
        $query = $model->query();

        if ($request->relations) {
            foreach ($request->relations as $relation) {
                $query->whereDoesntHave($relation);
            }
        }

        $query->whereIn('id', $ids);
        $hasNotRelation = $query->pluck('id')->toArray();
        $failIds = array_diff($ids, $hasNotRelation);

        if ($request->type == 'delete_all') {
            $query->whereIn('id', $ids)->delete();
        }

        //return message
        if (count($hasNotRelation)) {
            Session::flash('alert-success', __('dashboard.record_detete_success', ['record' => count($hasNotRelation)]));
        }

        if (count($failIds)) {
            Session::flash('alert-danger', __('dashboard.record_detete_fail', ['record' => count($failIds), 'relation' => implode(', ', $request->relations)]));
        }

        return redirect()->back();
    }

    public function testAPI()
    {
        //need to change in env, if have plato dashboard appointment setting change
        $env_appt_position = env('PLATO_APPT_TYPE_POSITION');
        $env_followup_position = env('PLATO_FOLLOW_UP_APPT_POSITION');

        //prescription
        $env_prescription_position = env('PLATO_PRESCRIPTION_APPT_POSITION');
        $prescritption_ready_to_collect_id = env('PLATO_PRESCRIPTION_APPT_READY_TO_COLLECT_ID');
        $prescritption_collected_id = env('PLATO_PRESCRIPTION_APPT_COLLECTED_ID');

        $setting = Setting::where('key', 'plato_appointment_codes')->first();
        $config_types = $setting ? $setting->value : [];

        $bookingEnums = BookingStatusEnum::cases();
        $bookingEnumTitles = [];

        foreach ($bookingEnums as $v) {
            array_push($bookingEnumTitles, [
                'label' => $v->getLabel(),
                'name' => $v->name,
                'value' => $v->value,
                'noti_title' => $v->getNotiTitle()
            ]);
        }

        $now = Carbon::now()->subDays(7);
        $tbBookings = Booking::with(['user'])->where(function ($query) use ($now) {
            $query->where(function ($q) use ($now) {
                $q->where('appt_date', '>', $now->toDateString())
                    ->orWhere(function ($subQuery) use ($now) {
                        $subQuery->where('appt_date', $now->toDateString())
                            ->where('start_time', '>', $now->toTimeString());
                    });
            });
        })->whereNotNull('plato_appt_id')->get();


        if (count($tbBookings)) {
            foreach ($tbBookings as $booking) {
                $platoService = new PlatoService();

                $res = $platoService->getAppointmentDetail($booking->plato_appt_id);

                if (count($res)) {
                    $res = $res[0];

                    Log::info('response: call plato appt detail', [$res, 'booking_id' => $booking->id]);

                    //pending -> confimed
                    //pending -> cacnelled
                    //pending -> running late
                    $appointment_type_value = $res["code_$env_appt_position"];

                    //null -> following booking
                    $follow_up_type_value = $res["code_$env_followup_position"];

                    //null -> ready to collect prescription, already collected
                    $prescription_type_value = $res["code_$env_prescription_position"];

                    if ($appointment_type_value != "" || $follow_up_type_value != "") {

                        $updateDataArr = [
                            'code_Top' => $res['code_Top'],
                            'code_Bottom' => $res['code_Bottom'],
                            'code_Left' => $res['code_Left'],
                            'code_Right' => $res['code_Right'],
                            'code_Background' => $res['code_Background']
                        ];

                        if (
                            $booking["code_$env_appt_position"] == null ||
                            $booking["code_$env_appt_position"] != $appointment_type_value
                        ) {
                            //booking status notification
                            $search_appt_id = array_search($appointment_type_value, array_column($config_types[$env_appt_position]['codes'], 'id'));

                            if ($search_appt_id !== false) {

                                $appt_status = $config_types[$env_appt_position]['codes'][$search_appt_id];

                                $booking_status = array_filter($bookingEnumTitles, function ($item) use ($appt_status) {
                                    return $item['label'] === $appt_status['name'];
                                });

                                $updateDataArr['status'] = count($booking_status) ? array_values($booking_status)[0]['value'] : null;

                                //send fcm noti
                                BookingNotificationJob::dispatch(array_values($booking_status)[0], $booking);
                            }
                        } else if (
                            $booking["code_$env_followup_position"] == null ||
                            $booking["code_$env_followup_position"] != $follow_up_type_value ||
                            $booking->is_follow_up != true
                        ) {
                            //follow up notification
                            $search_appt_id = array_search($follow_up_type_value, array_column($config_types[$env_followup_position]['codes'], 'id'));

                            if ($search_appt_id !== false) {

                                $appt_status = $config_types[$env_followup_position]['codes'][$search_appt_id];

                                $updateDataArr['is_follow_up'] = true;

                                //send fcm noti
                                BookingFollowUpNotification::dispatch($booking);
                            }
                        } else if (
                            $booking["code_$env_prescription_position"] == null ||
                            $booking["code_$env_prescription_position"] != $prescription_type_value ||
                            $booking->is_ready_prescription != true ||
                            $booking->is_collected_prescription != true
                        ) {
                            //collect prescription notification
                            $search_appt_id = array_search($prescription_type_value, array_column($config_types[$env_prescription_position]['codes'], 'id'));

                            if ($search_appt_id !== false) {

                                $appt_status = $config_types[$env_prescription_position]['codes'][$search_appt_id];

                                if ($appt_status) {
                                    if ($appt_status['id'] == $prescritption_ready_to_collect_id && $booking->is_ready_prescription != true) {

                                        $updateDataArr['is_ready_prescription'] = true;

                                        //send fcm noti
                                        BookingPrescriptionNotification::dispatch($booking, [
                                            "title" => $booking->user->lang == "en" ? "Collect Your Prescription" : "領取您的處方箋",
                                            "content" => $booking->user->lang == "en" ? ("Please collect your prescription for your booking #" . $booking->booking_sequence . ".") : ("請領取您預約編號為 #" . $booking->booking_sequence .  " 的處方箋"),
                                            "body" => $booking->user->lang == "en" ?
                                                ("<p>Your prescription for <strong>Booking ID #" . $booking->booking_sequence . " on " . $booking->appt_date->format('Y-m-d') . ", " . $booking->start_time->format('H:i') . "</strong> is ready to be collected.<br /><br />Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br /><strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br /><strong>Operating Hours:</strong><br />Monday - Friday: 9:00am - 6:00 PM<br />Saturday: 6:00am - 5:00 PM<br />Sunday: Closed</p>")
                                            :
                                                ("<p>您在". $booking->appt_date->format('Y-m-d, ') . $booking->start_time->format('H:i') ." 的預約 <strong>（編號 #". $booking->booking_sequence ."）</strong>之處方箋已可領取。 <br /><br />
                                                Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br />
                                                <strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br />
                                                <strong>Operating Hours:</strong><br />
                                                Monday - Friday: 9:00am - 6:00 PM<br />
                                                Saturday: 6:00am - 5:00 PM<br />
                                                Sunday: Closed</p>")
                                        ]);
                                    } else if ($appt_status['id'] == $prescritption_collected_id && $booking->is_collected_prescription != true) {

                                        $updateDataArr['is_collected_prescription'] = true;

                                        //send fcm noti
                                        BookingPrescriptionNotification::dispatch($booking, [
                                            "title" => $booking->user->lang == "en" ? "Your Prescription has been collected for Booking #" . $booking->booking_sequence : "您編號為 #" . $booking->booking_sequence . " 的處方箋已被領取。",
                                            "content" => $booking->user->lang == "en" ? "This is a friendly reminder to inform that your prescription has been collected." : "溫馨提醒：您的處方已成功領取。",
                                            "body" => $booking->user->lang == "en" ?
                                                ("<p>Your prescription for <strong>Booking ID #" . $booking->booking_sequence . " on " . $booking->appt_date->format('Y-m-d') . ", " . $booking->start_time->format('H:i') . "</strong> is ready to be collected.<br /><br />Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br /><strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br /><strong>Operating Hours:</strong><br />Monday - Friday: 9:00am - 6:00 PM<br />Saturday: 6:00am - 5:00 PM<br />Sunday: Closed</p>")
                                            :
                                                ("<p>您在". $booking->appt_date->format('Y-m-d, ') . $booking->start_time->format('H:i') ." 的預約 <strong>（編號 #". $booking->booking_sequence ."）</strong>之處方箋已可領取。 <br /><br />
                                                Address: Unit 1101-3, 11th Floor, Asia Standard Tower, 59-65 Queen&rsquo;s Road Central, Central, Hong Kong.<br /><br />
                                                <strong>Phone:</strong> &nbsp;+852 2365 3138&nbsp;<br /><br />
                                                <strong>Operating Hours:</strong><br />
                                                Monday - Friday: 9:00am - 6:00 PM<br />
                                                Saturday: 6:00am - 5:00 PM<br />
                                                Sunday: Closed</p>")
                                        ]);
                                    }
                                }
                            }
                        }

                        $booking->update($updateDataArr);
                    }
                } else {
                    Log::info('response: call plato appt detail, not found booking', [$res, 'booking_id' => $booking->id]);
                }
            }
        }
    }



    public function importExcel(Request $request, string $modelName)
    {
        $request->validate([
            'file' => 'required|file|mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv|max:5120',
        ]);

        try {
            if ($modelName == 'ApplyForm') {

                $path = $request->file('file')->store('tmp_import', 'public');

                // Excel::import(new ApplyFormImport(), storage_path('app/public/' . $path));

                // return response()->json([
                //     'status' => true,
                //     'message' => "Your Excel file has been successfully imported.",
                // ]);
            }
        } catch (Exception $e) {
            sleep(2);
            throw new Exception($e->getMessage());
        }
    }

    public function updateLocale(Request $request)
    {
        $request->validate([
            'lang' => 'required|in:en,mm,jp',
        ]);

        $lang = $request->input('lang');

        // Set the locale in the session
        $request->session()->put('locale', $lang);

        // Optionally, you can also set the locale for the current request
        app()->setLocale($lang);

        return redirect()->back();
    }
}
