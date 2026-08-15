<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NotificationStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNotificationRequest;
use App\Http\Services\Admin\NotificationService;
use App\Models\Notification;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $query = $this->visibleNotifications()
            ->selectRaw('batch_id, MIN(title) as title, MIN(body) as body, MIN(priority) as priority, MIN(channel) as channel, MIN(status) as status, MIN(recipient_label) as recipient_label, MIN(send_at) as send_at, MIN(created_at) as created_at, MIN(senderable_id) as senderable_id, COUNT(*) as recipient_count, SUM(CASE WHEN read_at IS NOT NULL THEN 1 ELSE 0 END) as read_count')
            ->whereNotNull('batch_id')
            ->groupBy('batch_id');

        if ($search = request('search')) {
            $query->where(fn ($builder) => $builder->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%"));
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if ($propertyId = request('property_id')) {
            $query->where('property_id', $propertyId);
        }

        $notifications = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        $counts = $this->visibleNotifications()->whereNotNull('batch_id')->selectRaw('status, COUNT(DISTINCT batch_id) as total')->groupBy('status')->pluck('total', 'status');
        $sentRecipients = $this->visibleNotifications()->where('status', NotificationStatusEnum::SENT)->count();
        $reads = $this->visibleNotifications()->where('status', NotificationStatusEnum::SENT)->whereNotNull('read_at')->count();
        $stats = [
            'sent' => (int) ($counts[NotificationStatusEnum::SENT->value] ?? 0),
            'scheduled' => (int) ($counts[NotificationStatusEnum::SCHEDULED->value] ?? 0),
            'draft' => (int) ($counts[NotificationStatusEnum::DRAFT->value] ?? 0),
            'recipients' => $sentRecipients,
            'reads' => $reads,
            'readRate' => $sentRecipients ? (int) round(($reads / $sentRecipients) * 100) : 0,
        ];

        $properties = Property::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('admin.notifications.index', compact('notifications', 'stats', 'properties'));
    }

    public function create(): View
    {
        $user = auth()->user();
        $propertyIds = $user->assignedProperties()->pluck('properties.id');
        $restricted = $user->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]);
        $owners = User::role(Role::$propertyOwner)->where('is_active', true)->when($restricted, fn ($query) => $query->forProperties($propertyIds))->orderBy('name')->get(['id', 'name', 'email']);
        $tenants = User::role(Role::$tenant)->where('is_active', true)->when($restricted, fn ($query) => $query->forProperties($propertyIds))->orderBy('name')->get(['id', 'name']);
        $properties = $user->hasRole(Role::$systemAdmin)
            ? Property::query()->orderBy('name')->get(['id', 'name'])
            : Property::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('admin.notifications.create', compact('owners', 'tenants', 'properties'));
    }

    public function store(StoreNotificationRequest $request, NotificationService $service): RedirectResponse
    {
        $service->create($request->validated(), $request->user());
        $message = $request->string('action')->toString() === 'draft' ? 'Notification saved as draft.' : 'Notification created successfully.';

        return redirect()->route('admin.notifications.index')->with('alert-success', $message);
    }

    private function visibleNotifications(): Builder
    {
        $query = Notification::query()
            ->when(request()->filled('property_id'), fn (Builder $builder) => $builder->where('property_id', request('property_id')));
        $user = auth()->user();

        if ($user?->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            $propertyIds = $user->assignedProperties()->pluck('properties.id');
            $query->where(function (Builder $notificationQuery) use ($user, $propertyIds) {
                $notificationQuery->where('senderable_id', $user->id)
                    ->orWhereHasMorph('receiverable', [User::class], fn (Builder $recipientQuery) => $recipientQuery->forProperties($propertyIds));
            });
        }

        return $query;
    }
}
